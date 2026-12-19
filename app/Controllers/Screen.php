<?php

namespace App\Controllers;

use App\Libraries\NmsDetik;
use App\Models\DeviceMonitoringModel;
use App\Models\DeviceTrafficModel;

// Halaman Screen / Network Wallboard (menu NMS JWI Group > Screen), mengikuti netmon/screen.php:
// grafik traffic live banyak interface dari banyak device dalam satu layar (untuk layar NOC, bisa fullscreen).
// Pilihan grafik & layout disimpan di browser; data dari polling Device Monitoring.
class Screen extends BaseController
{
    /** Pilihan rentang: jam => kode DeviceTrafficModel::RENTANG. */
    private const JAM = [1 => '1h', 6 => '6h', 24 => '24h'];

    private const MAKS_GRAFIK = 16;

    public function __construct()
    {
        // waktu memakai jam lokal (WIB), sama dengan halaman lain
        date_default_timezone_set('Asia/Jakarta');
    }

    private function tabelSiap(): bool
    {
        return \Config\Database::connect()->tableExists('d_device_monitoring') && DeviceTrafficModel::siap();
    }

    /** Device yang monitoring-nya aktif dan sudah punya interface, untuk dropdown Device. */
    private function deviceAktif(): array
    {
        return \Config\Database::connect()->query(
            'SELECT d.id, d.hostname, d.ip_address FROM d_device_monitoring d
             WHERE d.monitoring_enabled = 1 AND EXISTS (SELECT 1 FROM d_device_interface i WHERE i.device_id = d.id)
             ORDER BY d.hostname ASC'
        )->getResultArray();
    }

    /**
     * Interface device yang monitoring-nya aktif: [id => data]. Selalu disaring per device / per id:
     * semua interface sekaligus (puluhan ribu) membuat halaman kehabisan memori dan tampil putih.
     *
     * @param string    $kolom device_id atau id
     * @param list<int> $nilai
     */
    private function interfaceAktif(string $kolom, array $nilai): array
    {
        $baris = \Config\Database::connect()->table('d_device_interface i')
            ->select('i.id, i.device_id, i.if_index, i.if_name, i.if_alias, i.admin_status, i.oper_status, d.hostname, d.ip_address, d.status AS device_status')
            ->join('d_device_monitoring d', 'd.id = i.device_id')
            ->where('d.monitoring_enabled', 1)
            ->whereIn('i.' . $kolom, $nilai)
            ->orderBy('i.if_index', 'ASC')
            ->get()->getResultArray();

        $hasil = [];
        foreach ($baris as $i) {
            $hasil[(int) $i['id']] = [
                'id'       => (int) $i['id'],
                'device'   => (int) $i['device_id'],
                'hostname' => $i['hostname'],
                'ip'       => $i['ip_address'],
                'nama'     => $i['if_name'],
                'alias'    => $i['if_alias'],
                'ifIndex'  => (int) $i['if_index'],
                'status'   => DeviceTrafficModel::statusTampil($i, $i['device_status']),
            ];
        }

        return $hasil;
    }

    /** Daftar id interface dari query string; null = kosong / melebihi batas. */
    private function ids(): ?array
    {
        $mentah = $this->request->getGet('ids');
        $ids    = array_values(array_unique(array_filter(
            array_map('intval', explode(',', is_string($mentah) ? $mentah : '')),
            static fn ($id) => $id > 0
        )));

        return ! $ids || count($ids) > self::MAKS_GRAFIK ? null : $ids;
    }

    // Grafik 10 Menit per detik (GET Screen/detik?ids=1,2&sejak=ms1,ms2), dipanggil tiap 1 detik selama rentang itu tampil
    public function detik()
    {
        if (! $this->tabelSiap()) {
            return $this->response->setStatusCode(503)->setJSON(['ok' => false, 'pesan' => 'Tabel belum ada.']);
        }
        session_write_close(); // request lain tidak menunggu balasan perangkat

        $ids = $this->ids();
        if ($ids === null) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'pesan' => 'Pilih antara 1 sampai ' . self::MAKS_GRAFIK . ' interface.']);
        }
        $mentah = $this->request->getGet('sejak');
        $waktu  = array_map('intval', explode(',', is_string($mentah) ? $mentah : ''));
        $sejak  = [];
        foreach ($ids as $n => $id) {
            $sejak[$id] = max(0, $waktu[$n] ?? 0);
        }

        $hasil = NmsDetik::ambilBanyak((new DeviceTrafficModel())->whereIn('id', $ids)->findAll(), $sejak);

        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'ok'       => true,
            'sekarang' => $hasil['sekarang'],
            'traffic'  => (object) $hasil['traffic'],
            'pesan'    => (object) $hasil['pesan'],
        ]);
    }

    // Halaman utama (view Screen/index.php)
    public function index()
    {
        $siap = $this->tabelSiap();

        return view('Screen/index', [
            'tabelSiap' => $siap,
            'device'    => $siap ? $this->deviceAktif() : [],
            'maks'      => self::MAKS_GRAFIK,
        ]);
    }

    // Data grafik (GET Screen/data?ids=1,2,3&jam=5m|10m|1|6|24&poll=1): poll=1 -> device yang sudah waktunya di-poll dulu
    // Daftar interface saja: GET Screen/data?device=ID (isi dropdown) atau Screen/data?ids=1,2,3&daftar=1 (layout tersimpan)
    public function data()
    {
        if (! $this->tabelSiap()) {
            return $this->response->setStatusCode(503)->setJSON(['ok' => false, 'pesan' => 'Tabel belum ada.']);
        }
        session_write_close(); // request lain (pindah halaman) tidak menunggu polling selesai

        $device = (int) $this->request->getGet('device');
        if ($device > 0) {
            return $this->daftarInterface('device_id', [$device]);
        }

        $ids = $this->ids();
        if ($ids === null) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'pesan' => 'Pilih antara 1 sampai ' . self::MAKS_GRAFIK . ' interface.']);
        }
        if ($this->request->getGet('daftar') === '1') {
            return $this->daftarInterface('id', $ids);
        }
        $jam     = $this->request->getGet('jam');
        $rentang = in_array($jam, ['5m', '10m'], true) ? $jam : (self::JAM[(int) $jam] ?? '1h');

        if ($this->request->getGet('poll') === '1') {
            (new DeviceMonitoringModel())->pollJatuhTempo(8.0);
        }

        $model  = new DeviceTrafficModel();
        $aktif  = $this->interfaceAktif('id', $ids);
        $grafik = [];
        foreach ($ids as $id) {
            if (isset($aktif[$id])) {
                $g           = $model->grafik($id, $rentang);
                $grafik[$id] = ['label' => $g['label'], 'rx' => $g['rx'], 'tx' => $g['tx'], 'down' => $g['down'], 'status' => $aktif[$id]['status']];
            }
        }

        return $this->response->setHeader('Cache-Control', 'no-store')
            ->setJSON(['ok' => true, 'grafik' => (object) $grafik, 'jam' => date('d-m-Y H:i:s')]);
    }

    private function daftarInterface(string $kolom, array $nilai)
    {
        $json = json_encode(
            ['ok' => true, 'interface' => array_values($this->interfaceAktif($kolom, $nilai))],
            JSON_INVALID_UTF8_SUBSTITUTE // nama interface dari perangkat bisa berisi karakter rusak
        );

        return $this->response->setHeader('Cache-Control', 'no-store')->setContentType('application/json')->setBody($json);
    }
}
