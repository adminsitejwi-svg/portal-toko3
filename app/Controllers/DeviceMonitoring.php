<?php

namespace App\Controllers;

use App\Libraries\SensorDetail;
use App\Libraries\SensorDevice;
use App\Libraries\SnmpKlien;
use App\Models\DeviceJudulModel;
use App\Models\DeviceMonitoringModel;

// Halaman Device Monitoring (menu NMS JWI Group > Device Monitoring). Tampilan & alur sama dengan
// Preventive Maintenance: daftar + kartu statistik + filter + export, form tambah/edit (halaman sendiri), View.
// Status perangkat dari SNMP v2c (community): dicek saat simpan, tombol Poll, dan otomatis sesuai
// polling interval selama halaman daftar terbuka (GET DeviceMonitoring/poll-due) atau lewat cron:
//   php spark devicemonitoring:poll
class DeviceMonitoring extends BaseController
{
    protected $model;

    public function __construct()
    {
        // waktu polling memakai jam lokal (WIB), sama dengan halaman lain
        date_default_timezone_set('Asia/Jakarta');
        $this->model = new DeviceMonitoringModel();
    }

    private function tabelSiap(): bool
    {
        $db = \Config\Database::connect();

        return $db->tableExists('d_device_monitoring') && $db->tableExists('d_device_monitoring_log');
    }

    private function tabelBelumAda()
    {
        return redirect()->to(site_url('dashboard-manager'))
            ->with('error', 'Tabel Device Monitoring belum ada. Jalankan database/d_device_monitoring.sql terlebih dahulu.');
    }

    // Halaman utama: semua device dari semua PT (view DeviceMonitoring/index.php)
    public function index()
    {
        return $this->tampilDaftar(null);
    }

    // Halaman per PT (GET DeviceMonitoring/pt/{slug}): view yang sama + pohon judul & sub judul
    public function pt($slug)
    {
        if (! isset(DeviceJudulModel::PT[$slug])) {
            return redirect()->to(site_url('DeviceMonitoring'))->with('error', 'Halaman PT tidak ditemukan.');
        }

        return $this->tampilDaftar($slug);
    }

    private function tampilDaftar(?string $slug)
    {
        $tabelSiap = $this->tabelSiap();
        $judulSiap = $tabelSiap && DeviceJudulModel::siap();
        $semua     = $tabelSiap ? $this->model->orderBy('hostname', 'ASC')->findAll() : [];
        $pohon     = $judulSiap ? (new DeviceJudulModel())->semuaPohon() : [];

        // teks penempatan tiap device: "PT ... › Judul › Sub Judul"
        foreach ($semua as &$d) {
            $pt            = $d['pt'] ?? null;
            $d['nama_pt']  = DeviceJudulModel::PT[$pt] ?? null;
            $d['jalur']    = $pohon[$pt][(int) ($d['judul_id'] ?? 0)]['jalur'] ?? null;
            $d['judul_id'] = $d['jalur'] !== null ? (int) $d['judul_id'] : null;
        }
        unset($d);

        return view('DeviceMonitoring/index', [
            'device'      => $slug === null ? $semua : array_values(array_filter($semua, static fn ($d) => ($d['pt'] ?? null) === $slug)),
            'semuaDevice' => $slug === null ? [] : $semua, // untuk pop-up Pilih Device
            'tabelSiap'   => $tabelSiap,
            'judulSiap'   => $judulSiap,
            'pt'          => $slug,
            'namaPt'      => $slug === null ? null : DeviceJudulModel::PT[$slug],
            'pohon'       => $slug === null ? [] : ($pohon[$slug] ?? []),
        ]);
    }

    // Form tambah (view DeviceMonitoring/Form.php, dipakai juga untuk edit).
    // Dari halaman PT: ?pt={slug}&judul={id} mengisi penempatannya & kembali ke halaman PT setelah disimpan.
    public function create()
    {
        if (! $this->tabelSiap()) {
            return $this->tabelBelumAda();
        }

        return view('DeviceMonitoring/Form', ['dv' => null, 'saran' => $this->saran()] + $this->dataPenempatan());
    }

    public function edit($id)
    {
        $dv = $this->tabelSiap() ? $this->model->find($id) : null;
        if (! $dv) {
            return redirect()->to(site_url('DeviceMonitoring'))->with('error', 'Data device tidak ditemukan.');
        }

        return view('DeviceMonitoring/Form', ['dv' => $dv, 'saran' => $this->saran()] + $this->dataPenempatan());
    }

    // ================= JUDUL & SUB JUDUL PER PT =================

    // Pilihan PT & judul untuk form device
    private function dataPenempatan(): array
    {
        $siap = DeviceJudulModel::siap();

        return [
            'judulSiap' => $siap,
            'pohon'     => $siap ? (new DeviceJudulModel())->semuaPohon() : [],
            'dariPt'    => $this->dariPt(),
            'dariJudul' => (int) $this->request->getGet('judul'),
        ];
    }

    // Slug PT asal (dari_pt di form / ?pt= di URL); null = dari halaman Semua Device
    private function dariPt(): ?string
    {
        $slug = $this->request->getPost('dari_pt') ?? $this->request->getGet('pt');

        return is_string($slug) && isset(DeviceJudulModel::PT[$slug]) ? $slug : null;
    }

    private function urlPt(string $slug, ?int $judulId = null): string
    {
        return site_url('DeviceMonitoring/pt/' . $slug) . ($judulId ? '?judul=' . $judulId : '');
    }

    // Tujuan setelah simpan / hapus device: halaman PT bila dibuka dari sana, selain itu Semua Device
    private function urlDaftar(?int $judulId = null): string
    {
        $slug = $this->dariPt();

        return $slug === null ? site_url('DeviceMonitoring') : $this->urlPt($slug, $judulId);
    }

    // Aksi judul tidak bisa diproses: PT tidak dikenal / SQL belum dijalankan
    private function tolakJudul(string $slug)
    {
        if (! isset(DeviceJudulModel::PT[$slug])) {
            return redirect()->to(site_url('DeviceMonitoring'))->with('error', 'Halaman PT tidak ditemukan.');
        }
        if (! $this->tabelSiap() || ! DeviceJudulModel::siap()) {
            return redirect()->to($this->urlPt($slug))->with('error', 'Jalankan database/d_device_judul.sql terlebih dahulu.');
        }

        return null;
    }

    // Validasi nama & induk judul; $id = baris yang sedang diubah
    private function validasiJudul(array $pohon, string $nama, int $induk, ?int $id = null): ?string
    {
        if ($nama === '') {
            return 'Nama judul wajib diisi.';
        }
        if (mb_strlen($nama) > 150) {
            return 'Nama judul maksimal 150 karakter.';
        }
        if ($induk && ! isset($pohon[$induk])) {
            return 'Induk judul tidak ditemukan.';
        }
        if ($id && $induk && ($induk === $id || in_array($id, $pohon[$induk]['leluhur'], true))) {
            return 'Judul tidak bisa dipindah ke dirinya sendiri atau ke sub judul di bawahnya.';
        }
        foreach ($pohon as $j) {
            if ($j['id'] !== $id && (int) $j['parent_id'] === $induk && mb_strtolower($j['nama']) === mb_strtolower($nama)) {
                return '"' . esc($nama) . '" sudah ada di tempat yang sama.';
            }
        }

        return null;
    }

    private function namaJudul(): string
    {
        return trim(preg_replace('/\s+/', ' ', (string) $this->request->getPost('nama')));
    }

    // Tambah Judul (parent_id kosong) atau Sub Judul di bawah judul / sub judul mana pun
    public function saveJudul($slug)
    {
        if ($tolak = $this->tolakJudul($slug)) {
            return $tolak;
        }
        $m     = new DeviceJudulModel();
        $nama  = $this->namaJudul();
        $induk = (int) $this->request->getPost('parent_id');

        if ($error = $this->validasiJudul($m->pohon($slug), $nama, $induk)) {
            return redirect()->to($this->urlPt($slug, $induk))->with('error', $error);
        }
        $id = $m->insert(['pt' => $slug, 'parent_id' => $induk ?: null, 'nama' => $nama]);

        return redirect()->to($this->urlPt($slug, (int) $id))
            ->with('success', ($induk ? 'Sub judul ' : 'Judul ') . esc($nama) . ' berhasil ditambahkan.');
    }

    // Ubah nama dan / atau pindahkan ke induk lain (sub judul & device di bawahnya ikut)
    public function updateJudul($slug)
    {
        if ($tolak = $this->tolakJudul($slug)) {
            return $tolak;
        }
        $m     = new DeviceJudulModel();
        $pohon = $m->pohon($slug);
        $id    = (int) $this->request->getPost('id');
        $nama  = $this->namaJudul();
        $induk = (int) $this->request->getPost('parent_id');

        if (! isset($pohon[$id])) {
            return redirect()->to($this->urlPt($slug))->with('error', 'Judul tidak ditemukan.');
        }
        if ($error = $this->validasiJudul($pohon, $nama, $induk, $id)) {
            return redirect()->to($this->urlPt($slug, $id))->with('error', $error);
        }
        $m->update($id, ['parent_id' => $induk ?: null, 'nama' => $nama]);

        return redirect()->to($this->urlPt($slug, $id))->with('success', 'Judul ' . esc($nama) . ' berhasil diperbarui.');
    }

    // Hapus judul / sub judul yang sudah kosong
    public function deleteJudul($slug)
    {
        if ($tolak = $this->tolakJudul($slug)) {
            return $tolak;
        }
        $m     = new DeviceJudulModel();
        $pohon = $m->pohon($slug);
        $id    = (int) $this->request->getPost('id');
        $j     = $pohon[$id] ?? null;

        if (! $j) {
            return redirect()->to($this->urlPt($slug))->with('error', 'Judul tidak ditemukan.');
        }
        if ($j['punyaAnak']) {
            return redirect()->to($this->urlPt($slug, $id))->with('error', esc($j['nama']) . ' masih punya sub judul. Hapus atau pindahkan sub judulnya dulu.');
        }
        if ($n = $this->model->where('judul_id', $id)->countAllResults()) {
            return redirect()->to($this->urlPt($slug, $id))->with('error', esc($j['nama']) . ' masih berisi ' . $n . ' device. Pindahkan device-nya dulu.');
        }
        $m->delete($id);

        return redirect()->to($this->urlPt($slug, $j['parent_id']))->with('success', esc($j['nama']) . ' berhasil dihapus.');
    }

    // Masukkan device yang sudah terdaftar ke PT ini + judul / sub judul tujuan (pop-up Pilih Device)
    public function tempatkanDevice($slug)
    {
        if ($tolak = $this->tolakJudul($slug)) {
            return $tolak;
        }
        $judul = (int) $this->request->getPost('judul_id');
        $ids   = array_values(array_unique(array_filter(array_map('intval', (array) $this->request->getPost('device')))));

        if ($judul && ! isset((new DeviceJudulModel())->pohon($slug)[$judul])) {
            return redirect()->to($this->urlPt($slug))->with('error', 'Judul tujuan tidak ditemukan.');
        }
        $ids = $ids ? ($this->model->select('id')->whereIn('id', $ids)->findColumn('id') ?? []) : [];
        if (! $ids) {
            return redirect()->to($this->urlPt($slug, $judul))->with('error', 'Pilih minimal satu device.');
        }
        $this->model->update($ids, ['pt' => $slug, 'judul_id' => $judul ?: null]);

        return redirect()->to($this->urlPt($slug, $judul))->with('success', count($ids) . ' device berhasil dimasukkan.');
    }

    // Saran isian (datalist) dari data yang sudah ada
    private function saran(): array
    {
        $hasil = [];
        foreach (['model', 'lokasi'] as $k) {
            $isi       = $this->model->distinct()->select($k)->where($k . ' !=', '')->where($k . ' IS NOT NULL', null, false)->orderBy($k, 'ASC')->findColumn($k) ?? [];
            $hasil[$k] = array_values(array_unique(array_map('trim', $isi)));
        }

        return $hasil;
    }

    // Halaman View: detail device, info SNMP & riwayat status
    public function view($id)
    {
        $dv = $this->tabelSiap() ? $this->model->find($id) : null;
        if (! $dv) {
            return redirect()->to(site_url('DeviceMonitoring'))->with('error', 'Data device tidak ditemukan.');
        }

        // ONU & Redaman device OLT pindah ke halaman NetMon ZTE; di sini cukup tombol ke sana
        return view('DeviceMonitoring/View', [
            'dv'      => $dv,
            'riwayat' => $this->model->riwayat((int) $id),
            'isOlt'   => NetmonZte::isOlt($dv),
            'namaPt'  => DeviceJudulModel::PT[$dv['pt'] ?? ''] ?? null,
            'jalur'   => ! empty($dv['pt']) && ! empty($dv['judul_id']) ? ((new DeviceJudulModel())->pohon($dv['pt'])[(int) $dv['judul_id']]['jalur'] ?? null) : null,
            'dariPt'  => $this->dariPt(),
        ]);
    }

    // ================= SENSOR (halaman PT, device yang dipilih) =================

    // Semua sensor satu device: Ping, uptime, CPU, memory & interface (GET DeviceMonitoring/sensor/{id})
    public function sensor($id)
    {
        $d = $this->tabelSiap() ? $this->model->find((int) $id) : null;
        if (! $d) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'pesan' => 'Device tidak ditemukan.']);
        }
        session_write_close();

        // baris ringkas (tanpa nama kolom) karena satu device bisa punya ribuan interface
        return $this->response->setJSON(['ok' => true, 'sensor' => array_map('array_values', SensorDevice::daftar($d))]);
    }

    // Grafik 24 jam untuk baris yang sedang tampil (GET DeviceMonitoring/sensor-grafik/{id}?if=1,2,3&sistem=1)
    public function sensorGrafik($id)
    {
        if (! $this->tabelSiap()) {
            return $this->response->setStatusCode(503)->setJSON(['ok' => false]);
        }
        session_write_close();
        $if = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) $this->request->getGet('if'))))));

        return $this->response->setJSON(['ok' => true, 'titik' => (object) SensorDevice::grafik((int) $id, $if, $this->request->getGet('sistem') === '1')]);
    }

    // Halaman satu sensor: Overview, Live Data, 24 hours, 30 days, 365 days (view DeviceMonitoring/Sensor.php)
    // GET DeviceMonitoring/sensor/{device}/{ping|uptime|cpu|memory|id interface}?tab=
    public function sensorDetail($id, $sensor)
    {
        $d = $this->tabelSiap() ? $this->model->find((int) $id) : null;
        $s = $d ? SensorDetail::buka($d, (string) $sensor) : null;
        if (! $s) {
            return redirect()->to(site_url($d ? 'DeviceMonitoring/view/' . $d['id'] : 'DeviceMonitoring'))->with('error', 'Sensor tidak ditemukan.');
        }
        $pt = $d['pt'] ?? '';

        return view('DeviceMonitoring/Sensor', [
            'd'       => $d,
            'sensor'  => (string) $sensor,
            'nama'    => $s->nama(),
            'kanal'   => $s->kanal(),
            'isPort'  => ctype_digit((string) $sensor),
            'kembali' => site_url(isset(DeviceJudulModel::PT[$pt]) ? 'DeviceMonitoring/pt/' . $pt . '?device=' . $d['id'] : 'DeviceMonitoring/view/' . $d['id']),
        ]);
    }

    // Isi halaman sensor: bagian atas + data satu rentang (GET .../data?kepala=1&rentang=live|24h|30d|365d&sejak=ms); live dipanggil tiap detik, sejak = hanya titik baru
    public function sensorData($id, $sensor)
    {
        $d = $this->tabelSiap() ? $this->model->find((int) $id) : null;
        $s = $d ? SensorDetail::buka($d, (string) $sensor) : null;
        if (! $s) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'pesan' => 'Sensor tidak ditemukan.']);
        }
        session_write_close();
        $rentang = (string) $this->request->getGet('rentang');

        return $this->response->setJSON([
            'ok'     => true,
            'kini'   => time() * 1000,
            'kepala' => $this->request->getGet('kepala') === '1' ? $s->kepala() : null,
            'data'   => isset(SensorDetail::RENTANG[$rentang]) ? $s->data($rentang, max(0, (int) $this->request->getGet('sejak'))) : null,
        ]);
    }

    // ================= SNMP =================

    // Data ringkas satu device untuk JSON (tanpa community)
    private function ringkas(array $d): array
    {
        return [
            'id'          => (int) $d['id'],
            'status'      => DeviceMonitoringModel::statusTampil($d),
            'response_ms' => $d['response_ms'] !== null ? (int) $d['response_ms'] : null,
            'uptime'      => SnmpKlien::formatUptime($d['sys_uptime'] !== null ? (int) $d['sys_uptime'] : null),
            'sys_name'    => $d['sys_name'],
            'last_poll'   => $d['last_poll'] ? date('d-m-Y H:i:s', strtotime($d['last_poll'])) : null,
            'last_error'  => $d['last_error'],
        ];
    }

    // Poll otomatis (GET DeviceMonitoring/poll-due): polling device yang sudah waktunya, lalu kirim status semua device
    public function pollDue()
    {
        if (! $this->tabelSiap()) {
            return $this->response->setStatusCode(503)->setJSON(['ok' => false, 'pesan' => 'Tabel belum ada.']);
        }
        session_write_close(); // request lain (pindah halaman) tidak menunggu polling selesai

        $n = $this->model->pollJatuhTempo(8.0);

        return $this->response->setJSON([
            'ok'     => true,
            'dipoll' => $n,
            'device' => array_map(fn ($d) => $this->ringkas($d), $this->model->findAll()),
        ]);
    }

    // Poll satu device sekarang (GET DeviceMonitoring/poll/{id}); AJAX = JSON, selain itu kembali ke halaman View
    public function poll($id)
    {
        $dv  = $this->tabelSiap() ? $this->model->find($id) : null;
        $ajx = $this->request->isAJAX();

        if (! $dv) {
            return $ajx ? $this->response->setStatusCode(404)->setJSON(['ok' => false, 'pesan' => 'Data device tidak ditemukan.'])
                : redirect()->to(site_url('DeviceMonitoring'))->with('error', 'Data device tidak ditemukan.');
        }
        if (! DeviceMonitoringModel::bisaPoll($dv)) {
            $pesan = (int) $dv['snmp_enabled'] ? 'SNMP v3 belum didukung (credentials setup pending).' : 'SNMP device ini nonaktif.';

            return $ajx ? $this->response->setJSON(['ok' => false, 'pesan' => $pesan, 'device' => $this->ringkas($dv)])
                : redirect()->to(site_url('DeviceMonitoring/view/' . $id))->with('error', $pesan);
        }

        $baru = $this->model->poll($dv);
        $ok   = $baru['status'] === 'Up';
        $teks = $ok ? 'Device ' . esc($baru['hostname']) . ' terhubung lewat SNMP (' . (int) $baru['response_ms'] . ' ms).'
            : 'Device ' . esc($baru['hostname']) . ' tidak membalas SNMP: ' . esc((string) $baru['last_error']);

        if ($ajx) {
            return $this->response->setJSON(['ok' => $ok, 'pesan' => $teks, 'device' => $this->ringkas($baru)]);
        }

        return redirect()->to(site_url('DeviceMonitoring/view/' . $id))->with($ok ? 'success' : 'error', $teks);
    }

    // Tes koneksi SNMP dari form (POST DeviceMonitoring/test, JSON); tidak menyimpan apa pun.
    // Community kosong saat edit = pakai community yang tersimpan; "Otomatis" = coba semua COMMUNITY_PILIHAN.
    public function test()
    {
        $ip        = trim((string) $this->request->getPost('ip_address'));
        $port      = (int) $this->request->getPost('snmp_port');
        $community = $this->communityForm();
        $id        = (int) $this->request->getPost('id');

        if (! filter_var($ip, FILTER_VALIDATE_IP)) {
            return $this->response->setJSON(['ok' => false, 'pesan' => 'IP Address tidak valid.']);
        }
        if ($port < 1 || $port > 65535) {
            return $this->response->setJSON(['ok' => false, 'pesan' => 'SNMP Port harus 1 - 65535.']);
        }
        $ketemu = null; // community hasil pencarian otomatis (dikirim balik agar form langsung memilihnya)
        if ($community === self::OTOMATIS) {
            $cari = DeviceMonitoringModel::cariCommunity($ip, $port);
            if ($cari['community'] === null) {
                return $this->response->setJSON(['ok' => false, 'pesan' => 'Tidak ada community (' . implode(', ', DeviceMonitoringModel::COMMUNITY_PILIHAN) . ') yang membalas. ' . $cari['hasil']['error']]);
            }
            $ketemu = $cari['community'];
            $hasil  = $cari['hasil'];
        } else {
            if ($community === '' && $id && $this->tabelSiap() && ($lama = $this->model->find($id))) {
                $community = DeviceMonitoringModel::dekripsi($lama['snmp_community']);
            }
            if ($community === '') {
                return $this->response->setJSON(['ok' => false, 'pesan' => 'SNMP Community wajib diisi.']);
            }
            $hasil = DeviceMonitoringModel::cekSnmp($ip, $port, $community);
        }
        if (! $hasil['ok']) {
            return $this->response->setJSON(['ok' => false, 'pesan' => $hasil['error']]);
        }

        $v = $hasil['nilai'];

        return $this->response->setJSON([
            'ok'        => true,
            'pesan'     => 'Terhubung lewat SNMP v2c (' . $hasil['ms'] . ' ms)' . ($ketemu !== null ? ' dengan community ' . $ketemu : '') . '.',
            'community' => $ketemu,
            'info'  => [
                'sysName'     => is_string($v['sysName'] ?? null) ? $v['sysName'] : '-',
                'sysDescr'    => is_string($v['sysDescr'] ?? null) ? mb_substr($v['sysDescr'], 0, 300) : '-',
                'sysUpTime'   => SnmpKlien::formatUptime(is_int($v['sysUpTime'] ?? null) ? $v['sysUpTime'] : null),
                'sysLocation' => is_string($v['sysLocation'] ?? null) && $v['sysLocation'] !== '' ? $v['sysLocation'] : '-',
                'ifNumber'    => is_int($v['ifNumber'] ?? null) ? $v['ifNumber'] : '-',
            ],
        ]);
    }

    // ================= SIMPAN / UBAH / HAPUS =================

    /** Nilai pilihan "Otomatis" di dropdown SNMP Community. */
    private const OTOMATIS = '__otomatis__';

    /**
     * Community dari form: dropdown snmp_community_pilih (preset / Otomatis / Isi Manual / tetap).
     * Hasil: community, self::OTOMATIS, atau '' (tidak diubah / kosong).
     */
    private function communityForm(): string
    {
        $pilih = (string) $this->request->getPost('snmp_community_pilih');
        if ($pilih === 'otomatis') {
            return self::OTOMATIS;
        }
        if (in_array($pilih, DeviceMonitoringModel::COMMUNITY_PILIHAN, true)) {
            return $pilih;
        }
        if ($pilih === 'tetap') {
            return '';
        }

        // Isi Manual (atau form lama tanpa dropdown)
        return (string) $this->request->getPost('snmp_community');
    }

    /**
     * Pilihan Otomatis saat simpan: cari community yang membalas. Bila tidak ada yang membalas
     * (perangkat mati / SNMP belum aktif) disimpan community bawaan; $catatan berisi keterangannya.
     */
    private function communityOtomatis(array $f, string &$catatan): string
    {
        if (! $f['snmp_enabled'] || $f['snmp_version'] !== 'v2c') {
            return DeviceMonitoringModel::COMMUNITY_DEFAULT;
        }
        $cari = DeviceMonitoringModel::cariCommunity($f['ip_address'], (int) $f['snmp_port']);
        if ($cari['community'] !== null) {
            $catatan = ' Community terdeteksi: ' . $cari['community'] . '.';

            return $cari['community'];
        }
        $catatan = ' Tidak ada community (' . implode(', ', DeviceMonitoringModel::COMMUNITY_PILIHAN) . ') yang membalas, sementara disimpan ' . DeviceMonitoringModel::COMMUNITY_DEFAULT . '.';

        return DeviceMonitoringModel::COMMUNITY_DEFAULT;
    }

    // Pilihan + "Other" (isian manual): kembalikan nilai yang disimpan
    private function pilihan(string $kolom, array $opsi): string
    {
        $pilih = trim((string) $this->request->getPost($kolom));
        if ($pilih === 'Other') {
            return trim(preg_replace('/\s+/', ' ', (string) $this->request->getPost($kolom . '_lain')));
        }

        return in_array($pilih, $opsi, true) ? $pilih : '';
    }

    private function collectFields(): array
    {
        $satu     = fn (string $k) => trim(preg_replace('/\s+/', ' ', (string) $this->request->getPost($k)));
        $opsional = static fn ($v) => $v === '' ? null : $v;
        $versi    = (string) $this->request->getPost('snmp_version');

        return [
            'hostname'           => $satu('hostname'),
            'ip_address'         => $satu('ip_address'),
            'vendor'             => $this->pilihan('vendor', DeviceMonitoringModel::VENDOR),
            'model'              => $opsional($satu('model')),
            'device_group'       => $this->pilihan('device_group', DeviceMonitoringModel::DEVICE_GROUP),
            'lokasi'             => $opsional($satu('lokasi')),
            'deskripsi'          => $opsional(trim(preg_replace("/\r\n?/", "\n", (string) $this->request->getPost('deskripsi')))),
            'snmp_version'       => isset(DeviceMonitoringModel::SNMP_VERSION[$versi]) ? $versi : '',
            'snmp_port'          => $satu('snmp_port'),
            'polling_interval'   => $satu('polling_interval'),
            'snmp_enabled'       => $this->request->getPost('snmp_enabled') ? 1 : 0,
            'monitoring_enabled' => $this->request->getPost('monitoring_enabled') ? 1 : 0,
        ] + $this->penempatanForm();
    }

    // PT & judul dari form device; kosong bila SQL d_device_judul.sql belum dijalankan (kolomnya belum ada)
    private function penempatanForm(): array
    {
        if (! DeviceJudulModel::siap()) {
            return [];
        }
        $pt    = (string) $this->request->getPost('pt');
        $judul = (int) $this->request->getPost('judul_id');

        return ['pt' => $pt === '' ? null : $pt, 'judul_id' => $pt === '' || ! $judul ? null : $judul];
    }

    // Validasi isian; $community = isian baru (string kosong = tidak diubah); $adaLama = sudah punya community tersimpan
    private function validasi(array $f, string $community, bool $adaLama, ?int $id = null): ?string
    {
        $errors = [];
        $wajib  = ['hostname' => 'Hostname', 'ip_address' => 'IP Address', 'vendor' => 'Vendor', 'device_group' => 'Device Group', 'snmp_version' => 'SNMP Version'];
        foreach ($wajib as $k => $label) {
            if ($f[$k] === '') {
                $errors[] = $label . ' wajib diisi' . (in_array($k, ['vendor', 'device_group'], true) ? ' (pilihan Other: isi manual).' : '.');
            }
        }

        $maks = ['hostname' => ['Hostname', 150], 'vendor' => ['Vendor', 100], 'model' => ['Model', 150], 'device_group' => ['Device Group', 100], 'lokasi' => ['Location', 255]];
        foreach ($maks as $k => [$label, $n]) {
            if ($f[$k] !== null && mb_strlen($f[$k]) > $n) {
                $errors[] = $label . ' maksimal ' . $n . ' karakter.';
            }
        }

        if ($f['ip_address'] !== '' && ! filter_var($f['ip_address'], FILTER_VALIDATE_IP)) {
            $errors[] = 'IP Address tidak valid (contoh 192.168.1.1).';
        }
        if (! ctype_digit($f['snmp_port']) || (int) $f['snmp_port'] < 1 || (int) $f['snmp_port'] > 65535) {
            $errors[] = 'SNMP Port harus angka 1 - 65535.';
        }
        if (! ctype_digit($f['polling_interval']) || (int) $f['polling_interval'] < DeviceMonitoringModel::INTERVAL_MIN || (int) $f['polling_interval'] > DeviceMonitoringModel::INTERVAL_MAX) {
            $errors[] = 'Polling Interval harus ' . DeviceMonitoringModel::INTERVAL_MIN . ' - ' . DeviceMonitoringModel::INTERVAL_MAX . ' detik.';
        }
        if (mb_strlen($community) > 100) {
            $errors[] = 'SNMP Community maksimal 100 karakter.';
        }
        if ($f['snmp_version'] === 'v2c' && $f['snmp_enabled'] && $community === '' && ! $adaLama) {
            $errors[] = 'SNMP Community (v2c) wajib diisi bila SNMP aktif.';
        }

        if (($f['pt'] ?? null) !== null) {
            if (! isset(DeviceJudulModel::PT[$f['pt']])) {
                $errors[] = 'PT tidak valid.';
            } elseif ($f['judul_id'] !== null && ! isset((new DeviceJudulModel())->pohon($f['pt'])[$f['judul_id']])) {
                $errors[] = 'Judul / Sub Judul tidak ada di PT yang dipilih.';
            }
        }

        // Tidak boleh ada hostname / IP yang sama
        foreach (['hostname' => 'Hostname', 'ip_address' => 'IP Address'] as $k => $label) {
            if ($f[$k] === '') {
                continue;
            }
            $q = $this->model->where($k, $f[$k]);
            if ($id) {
                $q->where('id !=', $id);
            }
            if ($q->countAllResults() > 0) {
                $errors[] = $label . ' "' . esc($f[$k]) . '" sudah terdaftar.';
            }
        }

        return $errors ? implode(' ', $errors) : null;
    }

    // Setelah simpan: langsung hubungkan ke perangkat lewat SNMP (bila SNMP v2c aktif); kembalikan teks hasil
    private function hubungkan(int $id): string
    {
        $dv = $this->model->find($id);
        if (! $dv || ! DeviceMonitoringModel::bisaPoll($dv)) {
            return '';
        }
        $baru = $this->model->poll($dv);

        return $baru['status'] === 'Up'
            ? ' Terhubung lewat SNMP (' . (int) $baru['response_ms'] . ' ms).'
            : ' Namun SNMP belum membalas: ' . esc((string) $baru['last_error']);
    }

    // Dibuka dari halaman PT & device masih di PT itu: kembali ke judulnya; bila dipindah ke PT lain, ke halaman PT asal
    private function urlSetelahSimpan(array $f): string
    {
        return $this->urlDaftar(($f['pt'] ?? null) === $this->dariPt() ? ($f['judul_id'] ?? null) : null);
    }

    // Simpan data baru (POST DeviceMonitoring/save)
    public function save()
    {
        if (! $this->tabelSiap()) {
            return $this->tabelBelumAda();
        }
        $f         = $this->collectFields();
        $community = $this->communityForm();

        $error = $this->validasi($f, $community, false);
        // device baru dari halaman PT selalu masuk ke sebuah judul / sub judul
        if (! $error && $this->dariPt() && DeviceJudulModel::siap() && empty($f['judul_id'])) {
            $error = 'Pilih judul / sub judul untuk device ini.';
        }
        if ($error) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $catatan = '';
        if ($community === self::OTOMATIS) {
            $community = $this->communityOtomatis($f, $catatan);
        }

        $f['snmp_port']        = (int) $f['snmp_port'];
        $f['polling_interval'] = (int) $f['polling_interval'];
        $f['snmp_community']   = $community !== '' ? DeviceMonitoringModel::enkripsi($community) : null;
        $f['status']           = 'Unknown';

        try {
            $id = $this->model->insert($f);
        } catch (\Throwable $e) {
            $id = false;
        }
        if (! $id) {
            return redirect()->back()->withInput()->with('error', 'Device gagal disimpan, silakan coba lagi.');
        }

        return redirect()->to($this->urlSetelahSimpan($f))
            ->with('success', 'Device ' . esc($f['hostname']) . ' berhasil ditambahkan.' . esc($catatan) . $this->hubungkan((int) $id));
    }

    // Update data (POST DeviceMonitoring/update)
    public function update()
    {
        $id  = (int) $this->request->getPost('id');
        $old = $id && $this->tabelSiap() ? $this->model->find($id) : null;
        if (! $old) {
            return redirect()->to(site_url('DeviceMonitoring'))->with('error', 'Data device tidak ditemukan.');
        }

        $f         = $this->collectFields();
        $community = $this->communityForm();

        if ($error = $this->validasi($f, $community, DeviceMonitoringModel::dekripsi($old['snmp_community']) !== '', $id)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $catatan = '';
        if ($community === self::OTOMATIS) {
            $community = $this->communityOtomatis($f, $catatan);
        }

        $f['snmp_port']        = (int) $f['snmp_port'];
        $f['polling_interval'] = (int) $f['polling_interval'];
        if ($community !== '') {
            $f['snmp_community'] = DeviceMonitoringModel::enkripsi($community);
        }
        // target SNMP berubah: status lama tidak berlaku lagi
        if ($f['ip_address'] !== $old['ip_address'] || $f['snmp_port'] !== (int) $old['snmp_port'] || $community !== '' || $f['snmp_version'] !== $old['snmp_version']) {
            $f['status'] = 'Unknown';
        }

        try {
            $ok = $this->model->update($id, $f) !== false;
        } catch (\Throwable $e) {
            $ok = false;
        }
        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Device gagal diperbarui.');
        }

        return redirect()->to($this->urlSetelahSimpan($f))
            ->with('success', 'Device ' . esc($f['hostname']) . ' berhasil diperbarui.' . esc($catatan) . $this->hubungkan($id));
    }

    // Hapus device beserta riwayat statusnya
    public function delete($id)
    {
        $dv = $this->tabelSiap() ? $this->model->find($id) : null;
        if ($dv) {
            $this->model->delete($id);
            \Config\Database::connect()->table('d_device_monitoring_log')->where('device_id', (int) $id)->delete();
            if (\App\Models\DeviceAlertModel::siap()) {
                (new \App\Models\DeviceAlertModel())->hapusDevice((int) $id); // alert & notifikasi (sebelum interface dihapus)
            }
            if (\App\Models\DeviceTrafficModel::siap()) {
                (new \App\Models\DeviceTrafficModel())->hapusDevice((int) $id); // interface & riwayat traffic
            }
            if (\App\Models\DeviceNmsModel::siap()) {
                (new \App\Models\DeviceNmsModel())->hapusDevice((int) $id); // riwayat ping, CPU & RAM (NMS)
            }
            if (\App\Models\DeviceRekapModel::siap()) {
                (new \App\Models\DeviceRekapModel())->hapusDevice((int) $id); // rekap per jam & per hari
            }
        }

        return redirect()->to($this->urlDaftar((int) $this->request->getGet('judul')))->with('success', 'Device berhasil dihapus.');
    }
}
