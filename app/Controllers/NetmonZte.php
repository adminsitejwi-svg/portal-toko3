<?php

namespace App\Controllers;

use App\Libraries\OltGpon;
use App\Libraries\TerminalSsh;
use App\Models\DeviceMonitoringModel;
use App\Models\OltSshModel;
use RuntimeException;

// Halaman NetMon ZTE (menu NMS JWI Group > NetMon ZTE): ONU & Redaman OLT ZTE lewat SSH (CLI read-only).
// Dulu panel di Device Monitoring View; dipisah jadi halaman sendiri. Device OLT diambil dari
// Device Monitoring (device_group OLT / vendor mengandung olt/zte), akun SSH di tabel d_olt_ssh.
class NetmonZte extends BaseController
{
    protected $model;

    /** Lama nama/no. pelanggan ONU disimpan di cache (detik): 5 menit. */
    private const CACHE_NAMA_DETIK = 300;

    /** Kunci cache nama satu ONU (karakter / dan : tidak boleh di kunci cache CI4). */
    private static function kunciNama(int $deviceId, string $onu): string
    {
        return 'nzte_nama_' . $deviceId . '_' . preg_replace('/[^0-9A-Za-z_]/', '_', $onu);
    }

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
    private function sshOlt(array $dv, array $akun): TerminalSsh
    {
        $host = $akun['ssh_host'] ?: $dv['ip_address'];
        $ssh  = new TerminalSsh($host, (int) $akun['ssh_port'], $akun['ssh_user'], OltSshModel::dekripsi($akun['ssh_password']));
        $ssh->login((string) $akun['host_key']);

        return $ssh;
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
        if ($pass === '' && $lama) {
            $pass = OltSshModel::dekripsi($lama['ssh_password']); // ubah user/host tanpa ketik ulang password
        }
        if ($pass === '') {
            return $this->jsonGagal('Password SSH wajib diisi.');
        }

        set_time_limit(60);
        session()->close();
        $alamat = $host !== '' ? $host : $dv['ip_address'];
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
        $akun = \Config\Database::connect()->tableExists('d_olt_ssh') ? (new OltSshModel())->untukDevice((int) $dv['id']) : null;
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
        \Config\Database::connect()->table('d_olt_ssh')->where('id', $akun['id'])->update(['pon_default' => $pon]);

        $rows = [];
        foreach (OltGpon::parseRxPower($hasil) as $r) {
            $mutu   = OltGpon::mutuRx($r['rx']);
            $rows[] = [
                'onu'   => $r['onu'],
                'id'    => $pon . ':' . $r['onu'],
                'rx'    => $r['rx'],
                'teks'  => $r['teks'],
                'kelas' => $mutu['kelas'],
                'label' => $mutu['label'],
            ];
        }

        // nama/no. pelanggan yang terbaca < 5 menit lalu langsung ikut (tanpa SSH lagi)
        foreach ($rows as &$r) {
            $c = cache(self::kunciNama((int) $dv['id'], $r['id']));
            if (is_array($c)) {
                $r['nama'] = $c['name'] !== '' ? $c['name'] : '-';
            }
        }
        unset($r);

        return $this->response->setJSON(['ok' => true, 'pon' => $pon, 'rows' => $rows, 'raw' => $hasil]);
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
        $data = [];
        try {
            // semua ONU dalam SATU sesi shell, tiap perintah selesai begitu prompt OLT muncul lagi
            $ssh   = $this->sshOlt($dv, $akun);
            $hasil = $ssh->shellBanyak(array_map([OltGpon::class, 'cmdDetail'], $daftar), 150.0);
            $ssh->tutup();
        } catch (\Throwable $e) {
            return $this->jsonGagal($e->getMessage());
        }
        foreach ($daftar as $i => $o) {
            if (! isset($hasil[$i])) {
                continue; // tidak sempat dibaca (batas waktu), dicoba lagi oleh browser
            }
            $info     = OltGpon::parseDetail($hasil[$i]);
            $data[$o] = ['name' => $info['name'] ?? '', 'sn' => $info['sn'] ?? ''];
            if (($info['name'] ?? '') !== '' || ($info['sn'] ?? '') !== '') {
                cache()->save(self::kunciNama((int) $dv['id'], $o), $data[$o], self::CACHE_NAMA_DETIK);
            }
        }

        return $this->response->setJSON(['ok' => true, 'data' => $data]);
    }

}
