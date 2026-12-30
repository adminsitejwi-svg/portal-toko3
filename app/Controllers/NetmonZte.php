<?php

namespace App\Controllers;

use App\Libraries\OltGpon;
use App\Libraries\OltSync;
use App\Libraries\TerminalSsh;
use App\Models\DeviceMonitoringModel;
use App\Models\OltSshModel;
use RuntimeException;

// Halaman NetMon ZTE (menu NMS JWI Group > NetMon ZTE): ONU & Redaman OLT ZTE lewat SSH. Semuanya hanya membaca, kecuali ontAktivasi() (daftarkan ONT baru) dan onuAksi() (ubah nama, reboot, hapus ONU).
// Dulu panel di Device Monitoring View; dipisah jadi halaman sendiri. Device OLT diambil dari
// Device Monitoring (device_group OLT / vendor mengandung olt/zte), akun SSH di tabel d_olt_ssh.
class NetmonZte extends BaseController
{
    protected $model;

    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->model = new DeviceMonitoringModel();
    }

    private function tabelSiap(): bool
    {
        return \Config\Database::connect()->tableExists('d_device_monitoring');
    }

    // Halaman utama (view NetmonZte/index.php); ?id=ID device OLT
    public function index()
    {
        $olt = [];
        if ($this->tabelSiap()) {
            foreach ($this->model->orderBy('hostname', 'ASC')->findAll() as $d) {
                if (self::isOlt($d)) {
                    $olt[] = $d;
                }
            }
        }

        $id = (int) $this->request->getGet('id');
        $dv = null;
        foreach ($olt as $d) {
            if ((int) $d['id'] === $id) {
                $dv = $d;
            }
        }
        if (! $dv && $olt) {
            $dv = $olt[0];
        }

        // akun SSH dikirim tanpa password
        $akun    = null;
        $sshSiap = \Config\Database::connect()->tableExists('d_olt_ssh');
        if ($dv && $sshSiap) {
            $a = (new OltSshModel())->untukDevice((int) $dv['id']);
            if ($a) {
                $akun = [
                    'user'        => $a['ssh_user'],
                    'host'        => $a['ssh_host'] ?: $dv['ip_address'],
                    'port'        => (int) $a['ssh_port'],
                    'pon_default' => $a['pon_default'] ?: '1/1/1',
                ];
            }
        }

        return view('NetmonZte/index', [
            'olt'       => $olt,
            'dv'        => $dv,
            'oltAkun'   => $akun,
            'tabelSiap' => $this->tabelSiap(),
            'sshSiap'   => $sshSiap,
            'ponList'   => $dv ? OltSync::ringkasPon((int) $dv['id']) : [],
            'cfg'       => config('NetmonZte'),
        ]);
    }


    /** Device tergolong OLT (punya fitur ONU & Redaman). */
    public static function isOlt(array $dv): bool
    {
        return strtoupper((string) ($dv['device_group'] ?? '')) === 'OLT'
            || stripos((string) ($dv['vendor'] ?? ''), 'olt') !== false
            || stripos((string) ($dv['vendor'] ?? ''), 'zte') !== false;
    }

    /** Device OLT yang valid dari POST id, atau null. */
    private function deviceOlt()
    {
        $id = (int) $this->request->getPost('id');
        $dv = $id && $this->tabelSiap() ? $this->model->find($id) : null;

        return $dv && self::isOlt($dv) ? $dv : null;
    }

    private function jsonGagal(string $pesan, int $kode = 200)
    {
        return $this->response->setStatusCode($kode)->setJSON(['ok' => false, 'pesan' => $pesan]);
    }

    /** Login SSH ke OLT memakai akun tersimpan; lempar RuntimeException bila gagal. */
    protected function sshOlt(array $dv, array $akun): TerminalSsh
    {
        return OltSync::login($dv, $akun);
    }

    // Simpan / ubah akun SSH OLT (POST NetmonZte/onu-akun). Diuji login dulu sebelum disimpan.
    public function onuAkun()
    {
        if (! \Config\Database::connect()->tableExists('d_olt_ssh')) {
            return $this->jsonGagal('Tabel d_olt_ssh belum ada. Jalankan database/d_olt_ssh.sql dulu.');
        }
        $dv = $this->deviceOlt();
        if (! $dv) {
            return $this->jsonGagal('Device OLT tidak ditemukan.');
        }

        $user = trim((string) $this->request->getPost('ssh_user'));
        $host = trim((string) $this->request->getPost('ssh_host'));
        $port = (int) $this->request->getPost('ssh_port') ?: 22;
        $pass = (string) $this->request->getPost('ssh_password');

        if (! preg_match('/^[^\s@\x00-\x1f]{1,100}$/', $user)) {
            return $this->jsonGagal('Username SSH tidak valid.');
        }
        if ($port < 1 || $port > 65535) {
            return $this->jsonGagal('Port SSH harus 1 - 65535.');
        }
        if ($host !== '' && ! filter_var($host, FILTER_VALIDATE_IP) && ! preg_match('/^[A-Za-z0-9.\-]{1,100}$/', $host)) {
            return $this->jsonGagal('Host SSH tidak valid.');
        }

        $model = new OltSshModel();
        $lama  = $model->untukDevice((int) $dv['id']);
        $alamat = $host !== '' ? $host : $dv['ip_address'];
        if ($pass === '' && $lama) {
            // Password lama hanya boleh dipakai ulang bila tujuan login sama persis. Bila host/port/user diubah,
            // password wajib diketik ulang: mencegah password OLT terkirim ke server lain (mis. host diganti ke server penyadap).
            $alamatLama = $lama['ssh_host'] ?: $dv['ip_address'];
            if ($alamatLama !== $alamat || (int) $lama['ssh_port'] !== $port || $lama['ssh_user'] !== $user) {
                return $this->jsonGagal('Host, port, atau username berubah: ketik ulang password SSH.');
            }
            $pass = OltSshModel::dekripsi($lama['ssh_password']);
        }
        if ($pass === '') {
            return $this->jsonGagal('Password SSH wajib diisi.');
        }

        set_time_limit(60);
        session()->close();
        try {
            $ssh   = new TerminalSsh($alamat, $port, $user, $pass);
            $sidik = $ssh->sidik();   // baca kunci server (password belum dikirim)
            $ssh->tutup();
            $uji = new TerminalSsh($alamat, $port, $user, $pass);
            $uji->login($sidik);      // verifikasi user/password
            $uji->tutup();
        } catch (RuntimeException $e) {
            return $this->jsonGagal($e->getMessage());
        }

        $data = [
            'device_id'    => (int) $dv['id'],
            'ssh_host'     => $host !== '' ? $host : null,
            'ssh_port'     => $port,
            'ssh_user'     => $user,
            'ssh_password' => OltSshModel::enkripsi($pass),
            'host_key'     => $sidik,
        ];
        if ($lama) {
            $model->update($lama['id'], $data);
        } else {
            $model->insert($data);
        }

        return $this->response->setJSON(['ok' => true, 'pesan' => 'Akun SSH OLT tersimpan.']);
    }

    // Daftar ONU + Rx power (redaman) satu PON (POST NetmonZte/onu-data: id, pon)
    public function onuData()
    {
        $dv = $this->deviceOlt();
        if (! $dv) {
            return $this->jsonGagal('Device OLT tidak ditemukan.');
        }
        $pon = trim((string) $this->request->getPost('pon'));
        if (! OltGpon::portValid($pon)) {
            return $this->jsonGagal('Format PON port salah. Contoh: 1/1/1');
        }
        // mode: live = selalu SSH (tombol Tampilkan ONU); auto = pakai hasil sinkron cron bila masih
        // segar (auto-refresh); db = hanya dari database (saat halaman dibuka, tanpa SSH)
        $mode = (string) $this->request->getPost('mode');
        $mode = in_array($mode, ['live', 'auto', 'db'], true) ? $mode : 'live';
        $cfg  = config('NetmonZte');
        $id   = (int) $dv['id'];

        if ($mode !== 'live' && OltSync::siap()) {
            $snap  = OltSync::ambilPon($id, $pon);
            $segar = $snap['waktu'] && strtotime($snap['waktu']) >= time() - ($cfg->intervalSyncMenit * 60 + 90);
            if ($snap['rows'] && ($mode === 'db' || $segar)) {
                $parsed = array_map(static fn($r) => [
                    'onu'  => (int) substr(strrchr($r['onu'], ':'), 1),
                    'rx'   => $r['rx'] !== null ? (float) $r['rx'] : null,
                    'teks' => (string) $r['rx_teks'],
                ], $snap['rows']);

                return $this->response->setJSON([
                    'ok' => true,
                    'pon' => $pon,
                    'sumber' => 'db',
                    'waktu' => $snap['waktu'],
                    'rows' => $this->bentukRows($id, $pon, $parsed),
                ]);
            }
        }
        if ($mode === 'db') {
            return $this->response->setJSON(['ok' => true, 'pon' => $pon, 'sumber' => 'db', 'waktu' => null, 'rows' => [], 'kosong' => true]);
        }

        $akun = \Config\Database::connect()->tableExists('d_olt_ssh') ? (new OltSshModel())->untukDevice($id) : null;
        if (! $akun) {
            return $this->jsonGagal('Akun SSH OLT belum diatur. Simpan akun SSH dulu.');
        }

        set_time_limit(120);
        session()->close();
        try {
            $ssh   = $this->sshOlt($dv, $akun);
            $hasil = $ssh->shellBanyak([OltGpon::cmdRxPower($pon)], 60.0)[0] ?? '';
            $ssh->tutup();
        } catch (\Throwable $e) {
            return $this->jsonGagal($e->getMessage());
        }

        // PON terakhir dibuka disimpan lewat query builder (tanpa event BaseModel) agar tidak
        // memenuhi Change Log setiap kali tombol "Tampilkan ONU" diklik.
        // Hanya PON yang berisi ONU yang diingat: PON kosong (port down) tidak membuat halaman berikutnya terbuka kosong.
        $parsed = OltGpon::parseRxPower($hasil);
        if ($parsed) {
            \Config\Database::connect()->table('d_olt_ssh')->where('id', $akun['id'])->update(['pon_default' => $pon]);
        }
        OltSync::simpanRx($id, $pon, $parsed, false); // snapshot ikut diperbarui (riwayat hanya dari cron)

        return $this->response->setJSON([
            'ok' => true,
            'pon' => $pon,
            'sumber' => 'live',
            'waktu' => date('Y-m-d H:i:s'),
            'rows' => $this->bentukRows($id, $pon, $parsed),
            'raw' => $hasil,
        ]);
    }

    /**
     * Baris tabel ONU + nama tersimpan. nama ada = langsung tampil; namaSegar false = browser
     * memperbarui nama itu dari OLT di latar belakang (lebih tua dari namaSegarMenit).
     */
    private function bentukRows(int $deviceId, string $pon, array $parsed): array
    {
        $ids   = array_map(static fn($r) => $pon . ':' . $r['onu'], $parsed);
        $nama  = OltSync::namaUntuk($deviceId, $ids);
        $batas = time() - config('NetmonZte')->namaSegarMenit * 60;
        $rows  = [];
        foreach ($parsed as $r) {
            $mutu = OltGpon::mutuRx($r['rx']);
            $idOnu = $pon . ':' . $r['onu'];
            $row  = [
                'onu'   => $r['onu'],
                'id'    => $idOnu,
                'rx'    => $r['rx'],
                'teks'  => $r['teks'],
                'kelas' => $mutu['kelas'],
                'label' => $mutu['label'],
            ];
            if (isset($nama[$idOnu])) {
                $row['nama']      = $nama[$idOnu]['name'] !== '' ? $nama[$idOnu]['name'] : '-';
                $row['namaSegar'] = $nama[$idOnu]['at'] >= $batas;
            }
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Grafik 5 Menit (POST NetmonZte/onu-live: id, onu): satu sesi SSH dibuka +-15 detik dan membaca
     * "show pon power attenuation" berulang tiap +-2 detik. Browser memanggil lagi selama rentang 5 Menit tampil,
     * jadi login SSH hanya sekali per +-15 detik. Tidak disimpan ke database.
     */
    public function onuLive()
    {
        $dv = $this->deviceOlt();
        if (! $dv) {
            return $this->jsonGagal('Device OLT tidak ditemukan.');
        }
        $onu = trim((string) $this->request->getPost('onu'));
        if (! OltGpon::onuValid($onu)) {
            return $this->jsonGagal('Format ONU salah.');
        }
        $akun = \Config\Database::connect()->tableExists('d_olt_ssh') ? (new OltSshModel())->untukDevice((int) $dv['id']) : null;
        if (! $akun) {
            return $this->jsonGagal('Akun SSH OLT belum diatur.');
        }

        set_time_limit(60);
        session()->close();
        $data  = [];
        $mulai = microtime(true);
        try {
            $ssh = $this->sshOlt($dv, $akun);
            do {
                $awal  = microtime(true);
                $out   = $ssh->shellBanyak([OltGpon::cmdAttenuation($onu)], 10.0)[0] ?? '';
                $a     = OltGpon::parseAttenuation($out);
                $data[] = [
                    'ms'     => (int) round($awal * 1000),
                    'rx'     => $a['down']['onu_rx'] ?? null, // Rx di ONU (downstream)
                    'olt_rx' => $a['up']['olt_rx'] ?? null,   // Rx di OLT dari ONU (upstream)
                ];
                $sisa = 2.0 - (microtime(true) - $awal);
                if ($sisa > 0) {
                    usleep((int) ($sisa * 1e6));
                }
            } while (microtime(true) - $mulai < 15.0 && ! connection_aborted());
            $ssh->tutup();
        } catch (\Throwable $e) {
            if (! $data) {
                return $this->jsonGagal($e->getMessage());
            }
        }

        return $this->response->setJSON(['ok' => true, 'data' => $data]);
    }

    // Riwayat Rx power satu ONU dari sinkron cron (POST NetmonZte/onu-riwayat: id, onu, rentang 5m|1h|6h|24h|7d|30d)
    public function onuRiwayat()
    {
        $dv = $this->deviceOlt();
        if (! $dv) {
            return $this->jsonGagal('Device OLT tidak ditemukan.');
        }
        $onu = trim((string) $this->request->getPost('onu'));
        if (! OltGpon::onuValid($onu)) {
            return $this->jsonGagal('Format ONU salah.');
        }
        $rentang = (string) $this->request->getPost('rentang');
        if (! isset(OltSync::RENTANG_RIWAYAT[$rentang])) {
            $rentang = '24h';
        }

        return $this->response->setJSON([
            'ok' => true,
            'siap' => OltSync::siap(),
            'rentang' => $rentang,
            'data' => OltSync::riwayat((int) $dv['id'], $onu, OltSync::RENTANG_RIWAYAT[$rentang][1]),
        ]);
    }
    // Info modem + redaman up/down satu ONU (POST NetmonZte/onu-detail: id, onu)
    public function onuDetail()
    {
        $dv = $this->deviceOlt();
        if (! $dv) {
            return $this->jsonGagal('Device OLT tidak ditemukan.');
        }
        $onu = trim((string) $this->request->getPost('onu'));
        if (! OltGpon::onuValid($onu)) {
            return $this->jsonGagal('Format ONU salah. Contoh: 1/1/1:30');
        }
        $akun = \Config\Database::connect()->tableExists('d_olt_ssh') ? (new OltSshModel())->untukDevice((int) $dv['id']) : null;
        if (! $akun) {
            return $this->jsonGagal('Akun SSH OLT belum diatur. Simpan akun SSH dulu.');
        }

        set_time_limit(120);
        session()->close();
        try {
            $ssh    = $this->sshOlt($dv, $akun);
            [$detail, $atten, $iphost] = $ssh->shellBanyak([OltGpon::cmdDetail($onu), OltGpon::cmdAttenuation($onu), OltGpon::cmdIpHost($onu)], 60.0) + ['', '', ''];
            $ssh->tutup();
        } catch (\Throwable $e) {
            return $this->jsonGagal($e->getMessage());
        }

        $ip = OltGpon::parseIpHost($iphost);

        return $this->response->setJSON([
            'ok'     => true,
            'onu'    => $onu,
            'detail' => OltGpon::parseDetail($detail),
            'atten'  => OltGpon::parseAttenuation($atten),
            'iphost' => $ip,
            'acs'    => OltGpon::ipHostTerkoneksi($ip),
            'raw'    => $detail . "\n" . $atten . "\n" . $iphost,
        ]);
    }

    // Deteksi daftar PON port dari OLT (POST NetmonZte/onu-ports: id) untuk mengisi dropdown.
    public function onuPorts()
    {
        $dv = $this->deviceOlt();
        if (! $dv) {
            return $this->jsonGagal('Device OLT tidak ditemukan.');
        }
        $akun = \Config\Database::connect()->tableExists('d_olt_ssh') ? (new OltSshModel())->untukDevice((int) $dv['id']) : null;
        if (! $akun) {
            return $this->jsonGagal('Akun SSH OLT belum diatur.');
        }

        set_time_limit(120);
        session()->close();
        try {
            $ssh = $this->sshOlt($dv, $akun);
            $out = $ssh->jalankan(OltGpon::cmdPorts(), 'shell');
            $ssh->tutup();
        } catch (RuntimeException $e) {
            return $this->jsonGagal($e->getMessage());
        }

        return $this->response->setJSON(['ok' => true, 'ports' => OltGpon::parsePorts($out), 'raw' => $out]);
    }

    // Nama/No. Pelanggan + SN beberapa ONU sekaligus (POST NetmonZte/onu-nama: id, onus=comma)
    // Dipakai tabel untuk mengisi kolom Nama di latar belakang (satu SSH untuk beberapa ONU).
    public function onuNama()
    {
        $dv = $this->deviceOlt();
        if (! $dv) {
            return $this->jsonGagal('Device OLT tidak ditemukan.');
        }
        $daftar = array_filter(array_map('trim', explode(',', (string) $this->request->getPost('onus'))));
        $daftar = array_slice(array_values(array_unique($daftar)), 0, 64); // batasi per permintaan
        foreach ($daftar as $o) {
            if (! OltGpon::onuValid($o)) {
                return $this->jsonGagal('Daftar ONU tidak valid.');
            }
        }
        if (! $daftar) {
            return $this->jsonGagal('Tidak ada ONU.');
        }
        $akun = \Config\Database::connect()->tableExists('d_olt_ssh') ? (new OltSshModel())->untukDevice((int) $dv['id']) : null;
        if (! $akun) {
            return $this->jsonGagal('Akun SSH OLT belum diatur.');
        }

        set_time_limit(180);
        session()->close();
        try {
            // semua ONU dalam SATU sesi shell, tiap perintah selesai begitu prompt OLT muncul lagi
            $ssh  = $this->sshOlt($dv, $akun);
            $data = OltSync::bacaNama($ssh, $daftar, 150.0);
            $ssh->tutup();
        } catch (\Throwable $e) {
            return $this->jsonGagal($e->getMessage());
        }
        OltSync::simpanNama((int) $dv['id'], $data);
        return $this->response->setJSON(['ok' => true, 'data' => $data]);
    }

    /** Device OLT + akun SSH untuk Deteksi ONT; string = pesan gagal. */
    private function siapOnt()
    {
        if (! $this->request->isAJAX()) {
            return 'Permintaan tidak dikenali. Muat ulang halaman.';
        }
        $dv = $this->deviceOlt();
        if (! $dv) {
            return 'Device OLT tidak ditemukan.';
        }
        $akun = \Config\Database::connect()->tableExists('d_olt_ssh') ? (new OltSshModel())->untukDevice((int) $dv['id']) : null;

        return $akun ? [$dv, $akun] : 'Akun SSH OLT belum diatur. Simpan akun SSH dulu.';
    }

    // Cari ONT yang tersambung tetapi belum didaftarkan (POST NetmonZte/ont-deteksi: id). Hanya membaca.
    public function ontDeteksi()
    {
        $siap = $this->siapOnt();
        if (is_string($siap)) {
            return $this->jsonGagal($siap);
        }

        set_time_limit(90);
        session()->close();
        try {
            $ssh = $this->sshOlt(...$siap);
            [$uncfg, $profil] = $ssh->shellBanyak([OltGpon::cmdUncfg(), OltGpon::cmdProfil()], 60.0) + ['', ''];
            $ssh->tutup();
        } catch (\Throwable $e) {
            return $this->jsonGagal($e->getMessage());
        }

        if (OltGpon::gagalBaca($uncfg)) {
            return $this->jsonGagal('OLT tidak menjawab atau menolak perintah "' . OltGpon::cmdUncfg() . '". ' . mb_substr(trim($uncfg), 0, 300));
        }

        return $this->response->setJSON([
            'ok'     => true,
            'ont'    => OltGpon::parseUncfg($uncfg),
            'profil' => OltGpon::parseProfil($profil),
            'raw'    => $uncfg,
        ]);
    }

    /**
     * Aktivasi satu ONT (POST NetmonZte/ont-aktivasi: id, pon, sn, nama, profil, vlan, vlan_acs, onu, jalan).
     * jalan kosong = hanya pratinjau perintah; jalan = 1 menulis ke OLT memakai nomor ONU dari pratinjau.
     */
    public function ontAktivasi()
    {
        $siap = $this->siapOnt();
        if (is_string($siap)) {
            return $this->jsonGagal($siap);
        }
        [$dv, $akun] = $siap;
        $cfg   = config('NetmonZte');
        $isi   = fn (string $k): string => trim((string) $this->request->getPost($k));
        $jalan = $isi('jalan') === '1';
        $d     = [
            'pon'      => $isi('pon'),
            'onu'      => (int) $isi('onu'),
            'sn'       => strtoupper($isi('sn')),
            'nama'     => $isi('nama'),
            'profil'   => $isi('profil'),
            'vlan'     => (int) $isi('vlan'),
            'vlan_acs' => (int) $isi('vlan_acs'),
        ];
        if (! OltGpon::portValid($d['pon']) || ! OltGpon::snValid($d['sn'])) {
            return $this->jsonGagal('PON atau SN tidak valid. Deteksi ulang.');
        }
        if (! OltGpon::pelangganValid($d['nama'])) {
            return $this->jsonGagal('ID Pelanggan wajib diisi, maksimal 64 karakter, tanpa tanda tanya atau tanda kutip.');
        }
        if (! OltGpon::namaValid($d['profil'])) {
            return $this->jsonGagal('Bandwidth wajib dipilih.');
        }
        foreach (['vlan', 'vlan_acs'] as $k) {
            if ($d[$k] < 1 || $d[$k] > 4094) {
                return $this->jsonGagal('VLAN harus angka 1 sampai 4094.');
            }
        }
        if ($d['vlan'] === $d['vlan_acs']) {
            return $this->jsonGagal('VLAN Internet dan VLAN ACS tidak boleh sama.');
        }
        if ($cfg->acsPassword === '' || preg_match('/\s/', $cfg->acsPassword)) {
            return $this->jsonGagal('Password ACS belum diatur. Isi netmonzte.acsPassword di file .env.');
        }

        // satu aktivasi per OLT pada satu waktu, supaya dua orang tidak memakai nomor ONU yang sama
        $kunci = fopen(WRITEPATH . 'cache/ont-aktivasi-' . (int) $dv['id'] . '.lock', 'c');
        if (! $kunci || ! flock($kunci, LOCK_EX | LOCK_NB)) {
            return $this->jsonGagal('Ada aktivasi lain yang sedang berjalan di OLT ini. Coba lagi sebentar.');
        }

        set_time_limit(180);
        ignore_user_abort(true); // popup ditutup di tengah jalan: perintah tetap diselesaikan
        session()->close();
        try {
            $ssh = $this->sshOlt($dv, $akun);
            [$uncfg, $config, $state] = $ssh->shellBanyak([OltGpon::cmdUncfg(), OltGpon::cmdConfigPon($d['pon']), OltGpon::cmdStatePon($d['pon'])], 60.0) + ['', '', ''];

            $baru = array_column(OltGpon::parseUncfg($uncfg), 'pon', 'sn');
            if (($baru[$d['sn']] ?? null) !== $d['pon']) {
                return $this->jsonGagal('ONT ' . $d['sn'] . ' tidak lagi terdeteksi sebagai ONT baru di PON ' . $d['pon'] . '. Deteksi ulang.');
            }
            if (OltGpon::gagalBaca($config) || OltGpon::gagalBaca($state)) {
                return $this->jsonGagal('Daftar ONU di PON ' . $d['pon'] . ' gagal dibaca, jadi nomor ONU yang kosong tidak bisa dipastikan. Tidak ada yang diubah.');
            }
            $terdaftar = OltGpon::parseTerdaftar($config);
            $terpakai  = array_values(array_unique(array_merge(array_keys($terdaftar), OltGpon::parseNomorState($state))));
            sort($terpakai);
            if (! $jalan) {
                $d['onu'] = (int) OltGpon::nomorKosong($terpakai);
            }
            if ($d['onu'] < 1 || $d['onu'] > 128) {
                return $this->jsonGagal('PON ' . $d['pon'] . ' sudah penuh (128 ONU).');
            }
            if (in_array($d['onu'], $terpakai, true)) {
                return $this->jsonGagal('Nomor ONU ' . $d['onu'] . ' baru saja dipakai. Ulangi dari Deteksi ONT.');
            }

            $perintah = OltGpon::perintahAktivasi($d, $cfg);
            $samar    = static fn (string $t): string => str_replace($cfg->acsPassword, '***', $t);

            if (! $jalan) {
                // cocokkan penulisan vport dengan ONU yang sudah ada di PON ini
                $catatan = '';
                if ($terpakai) {
                    $vport = OltGpon::vport($d['pon'], $terpakai[0]);
                    $cek   = $ssh->shellBanyak(['show running-config-interface ' . $vport], 20.0)[0] ?? '';
                    if (OltGpon::ditolak($cek) || ! preg_match('/^\s*interface\s+' . preg_quote($vport, '/') . '\s*$/mi', $cek)) {
                        $catatan = 'Penulisan "' . $vport . '" tidak bisa dicocokkan dengan ONU yang sudah ada. Periksa dulu baris "interface vport-..." di bawah.';
                    }
                }

                return $this->response->setJSON([
                    'ok' => true, 'onu' => $d['onu'], 'terpakai' => count($terpakai), 'catatan' => $catatan,
                    'perintah' => array_map($samar, $perintah),
                ]);
            }

            $hasil = $ssh->konfigurasi($perintah, [OltGpon::class, 'ditolak']);
        } catch (\Throwable $e) {
            log_message('error', 'Aktivasi ONT ' . $d['sn'] . ': ' . get_class($e) . ' ' . $e->getMessage());

            return $this->jsonGagal($e->getMessage() . ($jalan ? ' Periksa ONU ' . $d['pon'] . ':' . $d['onu'] . ' di OLT, sebagian perintah mungkin sudah masuk.' : ''));
        } finally {
            if (isset($ssh)) {
                $ssh->tutup();
            }
            flock($kunci, LOCK_UN);
            fclose($kunci);
        }

        $onu   = $d['pon'] . ':' . $d['onu'];
        $gagal = $hasil['gagal'];
        helper('activity');
        log_activity('create', 'd_olt_onu', $onu, ($gagal === null ? 'Aktivasi ONT ' : 'Aktivasi ONT TIDAK SELESAI ') . $d['sn'] . ' di ' . $onu . ' (' . $dv['hostname'] . '), pelanggan ' . $d['nama'] . ', ' . $d['profil'], null, $d);

        if ($gagal !== null) {
            // indeks 0 - 2 = sebelum / saat pendaftaran SN
            return $this->response->setJSON([
                'ok'    => false,
                'pesan' => $gagal <= 2 ? 'OLT menolak pendaftaran. ONT belum didaftarkan.' : 'ONT sudah terdaftar sebagai ONU ' . $onu . ', tetapi pengaturannya belum lengkap. Lanjutkan sisa perintah di OLT.',
                'jawab' => $samar($hasil['hasil'][$gagal]),
                'sisa'  => $gagal <= 2 ? [] : array_map($samar, array_slice($perintah, $gagal)),
            ]);
        }

        return $this->response->setJSON(['ok' => true, 'onu' => $onu, 'pesan' => 'ONT ' . $d['sn'] . ' berhasil diaktifkan sebagai ONU ' . $onu . '.']);
    }

    /**
     * Ubah nama, reboot, atau hapus satu ONU (POST NetmonZte/onu-aksi: id, onu, aksi nama|reboot|hapus, nama, sn, jalan).
     * jalan kosong = hanya baca ONU untuk popup konfirmasi; jalan = 1 menulis ke OLT, dan hanya bila SN di nomor ONU itu
     * masih sama dengan yang dilihat di popup (nomor ONU bisa sudah dipakai pelanggan lain).
     */
    public function onuAksi()
    {
        $siap = $this->siapOnt();
        if (is_string($siap)) {
            return $this->jsonGagal($siap);
        }
        [$dv, $akun] = $siap;
        $id    = (int) $dv['id'];
        $isi   = fn (string $k): string => trim((string) $this->request->getPost($k));
        $onu   = $isi('onu');
        $aksi  = $isi('aksi');
        $nama  = $isi('nama');
        $jalan = $isi('jalan') === '1';
        if (! OltGpon::onuValid($onu) || ! in_array($aksi, ['nama', 'reboot', 'hapus'], true)) {
            return $this->jsonGagal('ONU atau aksi tidak valid. Muat ulang halaman.');
        }
        if ($jalan && $aksi === 'nama' && ! OltGpon::pelangganValid($nama)) {
            return $this->jsonGagal('Nama wajib diisi, maksimal 64 karakter, tanpa tanda tanya atau tanda kutip.');
        }

        // kunci yang sama dengan ontAktivasi(): hanya satu perubahan per OLT pada satu waktu
        $kunci = null;
        if ($jalan) {
            $kunci = fopen(WRITEPATH . 'cache/ont-aktivasi-' . $id . '.lock', 'c');
            if (! $kunci || ! flock($kunci, LOCK_EX | LOCK_NB)) {
                return $this->jsonGagal('Ada perubahan lain yang sedang berjalan di OLT ini. Coba lagi sebentar.');
            }
        }

        set_time_limit(180);
        ignore_user_abort($jalan);
        session()->close();
        $terkirim = false;
        try {
            $ssh    = $this->sshOlt($dv, $akun);
            $detail = OltGpon::parseDetail($ssh->shellBanyak([OltGpon::cmdDetail($onu)], 30.0)[0] ?? '');
            $sn     = $detail['sn'] ?? '';
            $lama   = $detail['name'] ?? '';
            if ($sn === '') {
                return $this->jsonGagal('ONU ' . $onu . ' tidak terbaca di OLT, mungkin sudah dihapus. Klik "Refresh dari OLT".');
            }
            if ($aksi === 'reboot' && ! OltGpon::online($detail)) {
                return $this->jsonGagal('ONU ' . $onu . ' sedang tidak online (' . ($detail['phase'] ?? 'status tidak terbaca') . '), jadi tidak bisa direboot dari OLT.');
            }
            if (! $jalan) {
                return $this->response->setJSON([
                    'ok' => true, 'onu' => $onu, 'nama' => $lama, 'sn' => $sn,
                    'fase' => $detail['phase'] ?? '', 'online' => OltGpon::online($detail),
                ]);
            }
            if (strcasecmp($sn, $isi('sn')) !== 0) {
                return $this->jsonGagal('ONU ' . $onu . ' sekarang dipakai perangkat lain (SN ' . $sn . '). Tidak ada yang diubah. Klik "Refresh dari OLT".');
            }

            $terkirim = true;
            $hasil    = $ssh->konfigurasi(OltGpon::perintahAksi($aksi, $onu, $nama), [OltGpon::class, 'ditolak'], 60.0, $aksi !== 'nama');
            $gagal    = $hasil['gagal'];
            // gagal di "end" tidak masalah: perintah intinya sudah diterima
            if ($gagal !== null && $gagal <= OltGpon::INDEKS_AKSI) {
                $jawab = $hasil['hasil'][$gagal];
                $this->catatAksi($dv, $aksi, $onu, $sn, $lama, $nama, 'GAGAL');

                return $this->response->setJSON([
                    'ok'    => false,
                    'pesan' => OltGpon::ditolak($jawab) || $gagal < OltGpon::INDEKS_AKSI
                        ? 'OLT menolak perintah. Tidak ada yang diubah.'
                        : 'OLT tidak memberi jawaban yang dikenali. Perintah mungkin sudah masuk, periksa ONU ' . $onu . ' di OLT.',
                    'jawab' => $jawab,
                ]);
            }

            // baca ulang dari OLT: yang ditampilkan adalah keadaan sebenarnya, bukan yang dikirim
            $pesan = 'Perintah reboot ONU ' . $onu . ' terkirim.';
            $kabar = '';
            if ($aksi === 'nama') {
                $baru = OltSync::bacaNama($ssh, [$onu], 20.0);
                OltSync::simpanNama($id, $baru);
                $kini = $baru[$onu]['name'] ?? null;
                if ($kini !== $nama) {
                    $kabar = $kini === null ? 'Nama sudah dikirim, tetapi hasilnya tidak bisa dibaca ulang dari OLT.' : 'Nama sudah dikirim, tetapi di OLT sekarang terbaca "' . $kini . '".';
                }
                $pesan = 'Nama ONU ' . $onu . ' sudah diubah di OLT.';
            } elseif ($aksi === 'hapus') {
                [$pon, $nomor] = explode(':', $onu);
                $config = $ssh->shellBanyak([OltGpon::cmdConfigPon($pon)], 30.0)[0] ?? '';
                if (OltGpon::gagalBaca($config)) {
                    $kabar = 'Perintah hapus diterima OLT, tetapi hasilnya tidak bisa dibaca ulang.';
                } elseif (isset(OltGpon::parseTerdaftar($config)[(int) $nomor])) {
                    $kabar = 'Perintah hapus diterima, tetapi ONU ' . $onu . ' masih terdaftar di OLT.';
                } else {
                    OltSync::hapusOnu($id, $onu);
                }
                $pesan = 'ONU ' . $onu . ' sudah dihapus dari OLT.';
            }
        } catch (\Throwable $e) {
            log_message('error', 'Aksi ' . $aksi . ' ONU ' . $onu . ': ' . get_class($e) . ' ' . $e->getMessage());
            if ($terkirim) {
                $this->catatAksi($dv, $aksi, $onu, $sn, $lama, $nama, 'TIDAK PASTI');
            }

            return $this->jsonGagal($e->getMessage() . ($terkirim ? ' Periksa ONU ' . $onu . ' di OLT, perintah mungkin sudah masuk.' : ''));
        } finally {
            if (isset($ssh)) {
                $ssh->tutup();
            }
            if ($kunci) {
                flock($kunci, LOCK_UN);
                fclose($kunci);
            }
        }

        $this->catatAksi($dv, $aksi, $onu, $sn, $lama, $nama, $kabar === '' ? '' : 'BELUM TERKONFIRMASI');

        return $kabar === ''
            ? $this->response->setJSON(['ok' => true, 'pesan' => $pesan, 'nama' => $nama])
            : $this->jsonGagal($kabar);
    }

    /** Change Log untuk onuAksi(). */
    private function catatAksi(array $dv, string $aksi, string $onu, string $sn, string $lama, string $nama, string $status): void
    {
        helper('activity');
        $judul = ['nama' => 'Ubah nama ONU', 'reboot' => 'Reboot ONU', 'hapus' => 'Hapus ONU'][$aksi];
        log_activity(
            $aksi === 'hapus' ? 'delete' : 'update',
            'd_olt_onu',
            $onu,
            $judul . ($status !== '' ? ' ' . $status : '') . ' ' . $onu . ' (' . $dv['hostname'] . '), SN ' . $sn . ', ' . ($aksi === 'nama' ? '"' . $lama . '" menjadi "' . $nama . '"' : 'pelanggan ' . $lama),
            ['onu' => $onu, 'nama' => $lama, 'sn' => $sn],
            $aksi === 'nama' ? ['onu' => $onu, 'nama' => $nama, 'sn' => $sn] : null
        );
    }

    /**
     * Keadaan satu ONU setelah reboot (POST NetmonZte/onu-status: id, onu, online 1|0 = keadaan terakhir di browser).
     * Satu sesi SSH membaca tiap +-3 detik dan langsung menjawab begitu keadaannya berubah, paling lama +-20 detik.
     */
    public function onuStatus()
    {
        $siap = $this->siapOnt();
        if (is_string($siap)) {
            return $this->jsonGagal($siap);
        }
        $onu = trim((string) $this->request->getPost('onu'));
        if (! OltGpon::onuValid($onu)) {
            return $this->jsonGagal('Format ONU salah.');
        }
        $dulu = $this->request->getPost('online') === '1';

        set_time_limit(60);
        session()->close();
        $mulai = microtime(true);
        try {
            $ssh = $this->sshOlt(...$siap);
            while (true) {
                $detail = OltGpon::parseDetail($ssh->shellBanyak([OltGpon::cmdDetail($onu)], 10.0)[0] ?? '');
                $online = OltGpon::online($detail);
                if (! isset($detail['phase']) || $online !== $dulu || microtime(true) - $mulai > 17.0 || connection_aborted()) {
                    break;
                }
                sleep(3);
            }
            $ssh->tutup();
        } catch (\Throwable $e) {
            return $this->jsonGagal($e->getMessage());
        }
        if (! isset($detail['phase'])) {
            return $this->jsonGagal('Status ONU tidak terbaca.');
        }

        return $this->response->setJSON([
            'ok' => true, 'online' => $online, 'fase' => $detail['phase'],
            'detik' => $online ? OltGpon::detikOnline($detail['online'] ?? '') : null,
        ]);
    }
}
