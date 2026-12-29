<?php

namespace App\Controllers;

use App\Libraries\NmsDetik;
use App\Models\DeviceMonitoringModel;
use App\Models\DeviceTrafficModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

/**
 * API hanya-baca untuk Management NOC, yang mengambil Data Rak DC, Data Center & Interkoneksi, Device Monitoring, NetMon ZTE,
 * Data Topologi, dan Link GDOC secara berkala. Tanpa login, jadi setiap permintaan harus membawa header X-Sinkron-Kunci yang sama dengan
 * sinkron.kunci di .env (minimal 32 karakter). Kunci kosong = API mati (404).
 *
 * Community SNMP dan akun SSH OLT tidak pernah dikirim.
 * Tabel atau kolom yang belum ada di database ini dilewati (kolom: null).
 */
class SinkronApi extends Controller
{
    /** Baris per halaman. */
    private const BATAS = 5000;

    /** nama di API => [tabel, kolom yang tidak dikirim] */
    private const UTAMA = [
        'dc'           => ['md_data_center_dc', []],
        'rak'          => ['md_data_rak', []],
        'perangkat'    => ['md_data_perangkat', []],
        'lokasi_dc'    => ['md_data_center', []],
        'interkoneksi' => ['d_interkoneksi', []],
        'judul'        => ['md_device_judul', []],
        'device'       => ['d_device_monitoring', ['snmp_community', 'favorit']],
        'olt_sync'     => ['d_olt_sync', []],
    ];

    /** Riwayat yang hanya bertambah: nama di API => [tabel, kolom waktu, kolom] */
    private const RIWAYAT = [
        'status' => ['d_device_monitoring_log', 'created_at', ['device_id', 'status', 'pesan', 'created_at']],
        'metrik' => ['d_device_nms_metric', 'checked_at', ['device_id', 'ping_status', 'ping_source', 'latency_ms', 'packet_loss', 'snmp_ok', 'cpu_usage', 'memory_usage', 'memory_used', 'memory_total', 'uptime_ticks', 'checked_at']],
        'trafik' => ['d_device_interface_traffic', 'checked_at', ['device_id', 'interface_id', 'rx_bps', 'tx_bps', 'down', 'checked_at']],
        'rx'     => ['d_olt_onu_rx_log', 'created_at', ['device_id', 'onu', 'rx', 'created_at']],
    ];

    private const REKAP = [
        'nms'       => ['d_device_nms_rekap', 'device_id'],
        'interface' => ['d_device_interface_rekap', 'interface_id'],
    ];

    /** GET sinkron-data/{bagian} atau sinkron-data/{bagian}/{id} */
    public function index(string $bagian, string $id = '0'): ResponseInterface
    {
        $kunci = (string) env('sinkron.kunci', '');
        if (strlen($kunci) < 32 || ! hash_equals($kunci, $this->request->getHeaderLine('X-Sinkron-Kunci'))) {
            return $this->response->setStatusCode(404)->setBody('Not Found');
        }

        return match ($bagian) {
            'utama'           => $this->utama(),
            'interface'       => $this->perDevice('d_device_interface'),
            'onu'             => $this->perDevice('d_olt_onu'),
            'riwayat'         => $this->riwayat(),
            'rekap'           => $this->rekap(),
            'topologi'        => $this->topologi((int) $id),
            'link-gdoc'       => $this->linkGdoc(),
            'topologi-gambar' => $this->gambar((int) $id),
            'interkoneksi-dokumen' => $this->dokumen((int) $id),
            'trafik-detik'    => $this->trafikDetik((int) $id),
            default           => $this->response->setStatusCode(404)->setBody('Not Found'),
        };
    }

    /** Semua tabel kecil sekaligus. Topologi tanpa isi diagramnya; sidik berubah kalau diagram atau gambarnya berubah. */
    private function utama(): ResponseInterface
    {
        $hasil = [];
        foreach (self::UTAMA as $nama => [$tabel, $buang]) {
            $kolom = $this->kolom($tabel, null, $buang);
            $baris = $kolom ? db_connect()->table($tabel)->select($kolom)->orderBy($kolom[0])->get()->getResultArray() : [];
            // Dokumen yang berkasnya sudah tidak ada di server dikirim sebagai kosong.
            if ($nama === 'interkoneksi' && in_array('file_dokumen', $kolom ?? [], true)) {
                foreach ($baris as $i => $b) {
                    $baris[$i]['file_dokumen'] = $this->berkasDokumen($b['file_dokumen']) === null ? null : $b['file_dokumen'];
                }
            }
            $hasil[$nama] = $this->bungkus($kolom, $baris);
        }

        $kolom = $this->kolom('d_topologi', ['id', 'nama', 'keterangan', 'created_by', 'updated_by', 'created_at', 'updated_at']);
        $baris = $kolom ? db_connect()->query("SELECT `" . implode('`, `', $kolom) . "`, MD5(CONCAT_WS('|', MD5(xml), gambar)) AS sidik FROM d_topologi ORDER BY id")->getResultArray() : [];
        $hasil['topologi'] = $this->bungkus($kolom ? [...$kolom, 'sidik'] : null, $baris);

        return $this->kirim($hasil);
    }

    /** ?device=1,2,3&setelah=id */
    private function perDevice(string $tabel): ResponseInterface
    {
        $device = array_slice(array_filter(array_map('intval', explode(',', (string) $this->request->getGet('device')))), 0, 100);
        $kolom  = $this->kolom($tabel);
        if (! $kolom || ! $device) {
            return $this->kirim($this->bungkus($kolom, []));
        }
        $baris = db_connect()->table($tabel)->select($kolom)->whereIn('device_id', $device)->where('id >', (int) $this->request->getGet('setelah'))
            ->orderBy('id')->limit(self::BATAS)->get()->getResultArray();

        return $this->kirim($this->bungkus($kolom, $baris) + ['lanjut' => count($baris) === self::BATAS ? (int) end($baris)['id'] : null]);
    }

    /** ?nama=trafik&setelah=id. Permintaan pertama memakai &hari=N (tanpa setelah): mulai dari baris N hari terakhir. */
    private function riwayat(): ResponseInterface
    {
        $sumber = self::RIWAYAT[(string) $this->request->getGet('nama')] ?? null;
        $kolom  = $sumber ? $this->kolom($sumber[0], $sumber[2]) : null;
        if (! $kolom) {
            return $this->kirim($this->bungkus(null, []) + ['akhir' => 0, 'lanjut' => false]);
        }
        [$tabel, $waktu] = $sumber;
        $setelah = $this->request->getGet('setelah');
        if ($setelah === null) {
            $sejak   = (new \DateTimeImmutable('-' . max(1, min(366, (int) $this->request->getGet('hari'))) . ' days', new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d H:i:s');
            $pertama = db_connect()->table($tabel)->select('id')->where($waktu . ' >=', $sejak)->orderBy($waktu)->orderBy('id')->limit(1)->get()->getRowArray();
            $setelah = $pertama ? (int) $pertama['id'] - 1 : (int) (db_connect()->table($tabel)->selectMax('id')->get()->getRowArray()['id'] ?? 0);
        }
        $baris = db_connect()->table($tabel)->select(['id', ...$kolom])->where('id >', (int) $setelah)->orderBy('id')->limit(self::BATAS)->get()->getResultArray();

        return $this->kirim($this->bungkus($kolom, $baris) + [
            'akhir'  => $baris ? (int) end($baris)['id'] : (int) $setelah,
            'lanjut' => count($baris) === self::BATAS,
        ]);
    }

    /** ?nama=nms|interface&skala=1|2&waktu=...&setelah=id : baris sesudah (waktu, id) itu. */
    private function rekap(): ResponseInterface
    {
        $sumber = self::REKAP[(string) $this->request->getGet('nama')] ?? null;
        $kolom  = $sumber ? $this->kolom($sumber[0]) : null;
        $waktu  = (string) $this->request->getGet('waktu');
        if (! $kolom || ! preg_match('/^\d{4}-\d\d-\d\d \d\d:\d\d:\d\d$/', $waktu)) {
            return $this->kirim($this->bungkus(null, []) + ['lanjut' => false]);
        }
        [$tabel, $id] = $sumber;
        $baris = db_connect()->query(
            'SELECT `' . implode('`, `', $kolom) . "` FROM $tabel WHERE skala = ? AND waktu >= ? AND (waktu > ? OR $id > ?) ORDER BY waktu, $id LIMIT " . self::BATAS,
            [(int) $this->request->getGet('skala'), $waktu, $waktu, (int) $this->request->getGet('setelah')]
        )->getResultArray();

        return $this->kirim($this->bungkus($kolom, $baris) + ['lanjut' => count($baris) === self::BATAS]);
    }

    /** Link GDOC semua akun beserta nama pemiliknya. Management NOC hanya menampilkan data pribadi ke Administrator. */
    private function linkGdoc(): ResponseInterface
    {
        $hasil = [];
        foreach (['judul' => 'md_link_gdoc_judul', 'subjudul' => 'md_link_gdoc_subjudul', 'link' => 'd_link_gdoc'] as $nama => $tabel) {
            $kolom        = $this->kolom($tabel);
            $hasil[$nama] = $this->bungkus($kolom, $kolom ? db_connect()->table($tabel)->orderBy('id')->get()->getResultArray() : []);
        }
        if ($hasil['judul']['kolom']) {
            $akun  = array_column(db_connect()->table('login')->select('id, username')->get()->getResultArray(), 'username', 'id');
            $letak = array_search('user_id', $hasil['judul']['kolom'], true);
            $hasil['judul']['kolom'][] = 'pemilik';
            foreach ($hasil['judul']['baris'] as $i => $b) {
                $hasil['judul']['baris'][$i][] = $akun[$b[$letak]] ?? null;
            }
        }

        return $this->kirim($hasil);
    }

    private function topologi(int $id): ResponseInterface
    {
        $baris = $this->kolom('d_topologi') ? db_connect()->table('d_topologi')->select('xml, gambar')->where('id', $id)->get()->getRowArray() : null;
        if (! $baris) {
            return $this->response->setStatusCode(404)->setBody('Not Found');
        }

        return $this->kirim(['xml' => $baris['xml'], 'ada_gambar' => $this->berkas($baris['gambar']) !== null]);
    }

    private function gambar(int $id): ResponseInterface
    {
        $baris = $this->kolom('d_topologi') ? db_connect()->table('d_topologi')->select('gambar')->where('id', $id)->get()->getRowArray() : null;

        return $this->kirimBerkas($this->berkas($baris['gambar'] ?? null));
    }

    private function dokumen(int $id): ResponseInterface
    {
        $baris = $this->kolom('d_interkoneksi') ? db_connect()->table('d_interkoneksi')->select('file_dokumen')->where('id', $id)->get()->getRowArray() : null;

        return $this->kirimBerkas($this->berkasDokumen($baris['file_dokumen'] ?? null));
    }

    /** Traffic satu interface per detik, sama dengan TrafficMonitoring/detik/{id}: ?sejak=ms. Perangkatnya dibaca dari server ini. */
    private function trafikDetik(int $id): ResponseInterface
    {
        date_default_timezone_set('Asia/Jakarta');
        $i = DeviceTrafficModel::siap() ? (new DeviceTrafficModel())->find($id) : null;
        $d = $i ? (new DeviceMonitoringModel())->find((int) $i['device_id']) : null;
        if (! $d) {
            return $this->response->setStatusCode(404)->setBody('Not Found');
        }

        return $this->kirim(NmsDetik::ambil($d, $i, false, max(0, (int) $this->request->getGet('sejak'))));
    }

    // ---------------------------------------------------------------

    private function kirimBerkas(?string $berkas): ResponseInterface
    {
        if ($berkas === null) {
            return $this->response->setStatusCode(404)->setBody('Not Found');
        }

        return $this->response->setHeader('Cache-Control', 'no-store')->setContentType('application/octet-stream')->setBody(file_get_contents($berkas));
    }

    /** Hanya berkas di folder dokumen interkoneksi. */
    private function berkasDokumen(?string $nama): ?string
    {
        $nama = (string) $nama;
        $path = WRITEPATH . 'uploads/interkoneksi/' . $nama;

        return $nama !== '' && $nama === basename($nama) && is_file($path) ? $path : null;
    }

    /** Hanya berkas di folder gambar topologi. */
    private function berkas(?string $path): ?string
    {
        $path = (string) $path;

        return str_starts_with($path, 'uploads/topologi/') && ! str_contains($path, '..') && is_file(FCPATH . $path) ? FCPATH . $path : null;
    }

    /** Kolom tabel yang benar-benar ada di database ini; null = tabelnya belum dibuat. */
    private function kolom(string $tabel, ?array $minta = null, array $buang = []): ?array
    {
        $db = Database::connect();
        if (! $db->tableExists($tabel)) {
            return null;
        }
        $ada = $db->getFieldNames($tabel);

        return array_values(array_diff($minta === null ? $ada : array_intersect($minta, $ada), $buang));
    }

    /** Nama kolom dikirim sekali saja, isinya larik biasa: jauh lebih kecil untuk riwayat yang panjang. */
    private function bungkus(?array $kolom, array $baris): array
    {
        $isi = [];
        foreach ($baris as $b) {
            $r = [];
            foreach ($kolom as $k) {
                $r[] = $b[$k];
            }
            $isi[] = $r;
        }

        return ['kolom' => $kolom, 'baris' => $isi];
    }

    private function kirim(array $isi): ResponseInterface
    {
        $json = json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        $this->response->setHeader('Cache-Control', 'no-store')->setContentType('application/json');
        if (str_contains($this->request->getHeaderLine('Accept-Encoding'), 'gzip') && ! ini_get('zlib.output_compression') && function_exists('gzencode')) {
            $json = gzencode($json, 5);
            $this->response->setHeader('Content-Encoding', 'gzip');
        }

        return $this->response->setBody($json);
    }
}
