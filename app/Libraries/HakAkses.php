<?php

namespace App\Libraries;

use App\Models\HistoryReportModel;
use Config\HakAkses as HakAksesConfig;

/**
 * Cek hak akses user yang sedang login.
 *
 * Sumber data:
 *  - m_role         : daftar role (is_admin = 1 -> bisa semua halaman)
 *  - m_role_akses   : halaman yang boleh dibuka per role
 *  - m_user_akses   : halaman khusus per akun (dipakai bila login.akses_khusus = 1)
 *  - login.role_id  : role tiap akun
 *
 * Kalau SQL database/m_role_hak_akses.sql belum dijalankan, semua halaman tetap terbuka
 * seperti sebelumnya supaya aplikasi tidak terkunci.
 *
 * Pakai: \App\Libraries\HakAkses::instance()->bisa('Alfamidi')
 */
class HakAkses
{
    private static ?self $instance = null;

    private HakAksesConfig $config;
    private bool $tersedia = false;
    private bool $admin = false;
    private ?array $role = null;

    /** @var array<string, true> kunci halaman (huruf kecil) yang boleh */
    private array $boleh = [];

    /** @var array<string, string> huruf kecil => kunci asli */
    private array $petaKunci = [];

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /** Reset cache (dipakai setelah login / setelah admin mengubah akses). */
    public static function reset(): void
    {
        self::$instance = null;
    }

    private function __construct()
    {
        $this->config = config(HakAksesConfig::class);

        foreach (array_keys($this->config->semuaHalaman()) as $kunci) {
            $this->petaKunci[strtolower($kunci)] = $kunci;
        }

        $userId = session()->get('user_id');
        if (!$userId) {
            return;
        }

        $db = \Config\Database::connect();

        try {
            if (!$db->tableExists('m_role') || !$db->fieldExists('role_id', 'login')) {
                return; // SQL belum dijalankan -> mode lama (semua terbuka)
            }

            $this->tersedia = true;

            $user = $db->table('login')->select('id, role_id, akses_khusus')
                ->where('id', $userId)->get()->getRowArray();
            if (!$user) {
                return;
            }

            if ($user['role_id']) {
                $this->role = $db->table('m_role')->where('id', $user['role_id'])->get()->getRowArray();
            }

            if ($this->role && (int) $this->role['is_admin'] === 1) {
                $this->admin = true;

                return;
            }

            if ((int) ($user['akses_khusus'] ?? 0) === 1) {
                $rows = $db->table('m_user_akses')->select('halaman')
                    ->where('user_id', $user['id'])->get()->getResultArray();
            } elseif ($this->role) {
                $rows = $db->table('m_role_akses')->select('halaman')
                    ->where('role_id', $this->role['id'])->get()->getResultArray();
            } else {
                $rows = [];
            }

            foreach ($rows as $r) {
                $this->boleh[strtolower($r['halaman'])] = true;
            }

            // menu yang sudah dihilangkan dari sidebar: hanya Administrator
            foreach ($this->config->menuNonaktif as $k) {
                unset($this->boleh[strtolower($k)]);
            }

            // kunci lama 'HistoryReport' (sebelum Daily Report dipisah per kategori) = semua halaman Daily Report
            if (isset($this->boleh['historyreport'])) {
                foreach (array_keys(HistoryReportModel::HALAMAN) as $slug) {
                    $this->boleh['historyreport/' . $slug] = true;
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'HakAkses: ' . $e->getMessage());
            $this->tersedia = false;
        }
    }

    /** true bila tabel hak akses sudah ada di database */
    public function tersedia(): bool
    {
        return $this->tersedia;
    }

    /** Administrator (atau mode lama sebelum SQL dijalankan) */
    public function isAdmin(): bool
    {
        return $this->admin || !$this->tersedia;
    }

    public function namaRole(): string
    {
        return $this->role['nama'] ?? ($this->tersedia ? 'Tanpa Role' : 'Administrator');
    }

    /**
     * Boleh membuka path ini? $path = uri tanpa base, contoh "Alfamidi/edit/3".
     */
    public function bolehPath(string $path): bool
    {
        $path = trim($path, '/');
        $lower = strtolower($path);
        $segmen = strtolower(explode('/', $path)[0] ?? '');

        if ($segmen === '') {
            return true;
        }

        // khusus admin (cek dulu supaya settings/delete tidak lolos lewat "settings")
        foreach ($this->config->khususAdmin as $k) {
            $k = strtolower($k);
            if ($lower === $k || str_starts_with($lower, $k . '/')) {
                return $this->isAdmin();
            }
        }

        if ($this->isAdmin()) {
            return true;
        }

        foreach ($this->config->selaluBoleh as $k) {
            if ($segmen === strtolower($k)) {
                return true;
            }
        }

        if ($segmen === 'historyreport') {
            // halaman per kategori (HistoryReport/alfa-grup, ...): harus punya kunci halaman itu
            if (isset($this->petaKunci[$lower])) {
                return isset($this->boleh[$lower]);
            }

            // HistoryReport, simpan/hapus & Shift Handover: cukup punya salah satu halaman Daily Report;
            // kategori report-nya dicek AuthFilter lewat bolehDailyReport()
            return $this->slugDailyBoleh() !== [];
        }

        return isset($this->boleh[$segmen]);
    }

    /** Slug halaman Daily Report yang boleh dibuka (urut sesuai HistoryReportModel::HALAMAN). */
    public function slugDailyBoleh(): array
    {
        return array_values(array_filter(
            array_keys(HistoryReportModel::HALAMAN),
            fn ($slug) => $this->isAdmin() || isset($this->boleh['historyreport/' . $slug])
        ));
    }

    /** Boleh membuka / mengubah Daily Report dengan kategori ini? (kategori kosong / lama = tidak dibatasi) */
    public function bolehKategoriDaily(?string $kategori): bool
    {
        if ($kategori === null || $kategori === '' || $this->isAdmin()) {
            return true;
        }

        $slug = array_search($kategori, HistoryReportModel::HALAMAN, true);

        return $slug === false || isset($this->boleh['historyreport/' . $slug]);
    }

    /**
     * Aksi bersama Daily Report (HistoryReport/save, update, delete, Shift Handover gangguan/follow up/...):
     * kategori report yang disentuh harus termasuk halaman Daily Report yang boleh dibuka akun ini.
     * Data yang tidak ditemukan dibiarkan lolos (controller yang menampilkan pesan "tidak ditemukan").
     */
    public function bolehDailyReport(string $path, $request): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $p    = explode('/', strtolower(trim($path, '/')));
        $aksi = $p[1] ?? '';
        $db   = \Config\Database::connect();

        $kategoriReport = static function ($id) use ($db): ?string {
            $row = $db->table('d_report')->select('kategori')->where('id', (int) $id)->get()->getRowArray();

            return $row['kategori'] ?? null;
        };
        // tabel Shift Handover per segmen URL (HistoryReport/<segmen>/save|update|delete)
        $anak = [
            'gangguan'    => 'd_gangguan',
            'followup'    => 'd_follow_up',
            'pengiriman'  => 'd_pengiriman',
            'maintenance' => 'd_maintenance',
            'catatan'     => 'd_catatan',
            'aktivasi'    => 'd_aktivasi',
        ];
        $reportDariAnak = static function (string $tabel, $id) use ($db) {
            $row = $db->table($tabel)->select('report_id')->where('id', (int) $id)->get()->getRowArray();

            return $row['report_id'] ?? 0;
        };

        $kategori = [];
        if ($aksi === 'save') {
            $kategori[] = $request->getPost('kategori');
            if ($request->getPost('duplikat_dari')) {
                $kategori[] = $kategoriReport($request->getPost('duplikat_dari'));
            }
        } elseif ($aksi === 'update') {
            $kategori[] = $request->getPost('kategori');
            $kategori[] = $kategoriReport($request->getPost('id'));
        } elseif ($aksi === 'delete') {
            $kategori[] = $kategoriReport($p[2] ?? 0);
        } elseif (isset($anak[$aksi])) {
            $sub = $p[2] ?? '';
            if ($sub === 'save' || $sub === 'hapus-terpilih') {
                $reportId = $request->getPost('report_id');
            } elseif ($sub === 'update') {
                $reportId = $reportDariAnak($anak[$aksi], $request->getPost('id'));
            } elseif ($sub === 'delete') {
                $reportId = $reportDariAnak($anak[$aksi], $p[3] ?? 0);
            } else {
                $reportId = $sub; // HistoryReport/gangguan/(id) = halaman Shift Handover report tsb
            }
            $kategori[] = $kategoriReport($reportId);
        }

        foreach ($kategori as $k) {
            if (! $this->bolehKategoriDaily(is_string($k) ? $k : null)) {
                return false;
            }
        }

        return true;
    }

    /** Boleh membuka halaman dengan kunci ini? */
    public function bisa(string $kunci): bool
    {
        return $this->bolehPath($kunci);
    }

    /**
     * Kunci halaman (huruf sesuai config) yang TIDAK boleh dibuka — dipakai sidebar.
     *
     * @return list<string>
     */
    public function halamanTerlarang(): array
    {
        if ($this->isAdmin()) {
            return [];
        }

        $out = [];
        foreach ($this->petaKunci as $lower => $kunci) {
            if (!isset($this->boleh[$lower])) {
                $out[] = $kunci;
            }
        }

        return $out;
    }

    /**
     * Halaman pertama yang boleh dibuka (tujuan setelah login / saat akses ditolak).
     * null = akun ini tidak diberi halaman apa pun.
     */
    public function halamanAwal(): ?string
    {
        if ($this->bisa('dashboard-manager')) {
            return 'dashboard-manager';
        }

        foreach ($this->petaKunci as $lower => $kunci) {
            if (isset($this->boleh[$lower])) {
                return $kunci;
            }
        }

        return null;
    }
}
