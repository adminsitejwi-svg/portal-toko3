<?php

namespace App\Libraries;

use App\Models\DeviceNmsModel;
use App\Models\DeviceRekapModel;
use App\Models\DeviceTrafficModel;

/**
 * Data halaman satu sensor (DeviceMonitoring/sensor/{id}/{sensor}): Overview, Live Data, 24 hours, 30 days, 365 days.
 * {sensor} = ping, uptime, cpu, memory, atau id interface (d_device_interface.id).
 *
 * Nilai dikirim dalam satuan tampilan (Mbit/s, msec, %, d, MByte); downtime & coverage dalam persen.
 */
class SensorDetail
{
    /** kode => [lama rentang (detik), lama satu baris (detik)]; live = per detik (NmsDetik). */
    public const RENTANG = [
        'live' => [300, 0],
        '24h'  => [86400, 300],
        '30d'  => [2592000, 3600],
        '365d' => [31536000, 86400],
    ];

    /** Kanal per jenis: kunci kolom => [ID, nama, satuan, warna, pembagi ke satuan tampilan]. */
    private const KANAL = [
        'port' => [
            'total' => [-1, 'Traffic Total', 'Mbit/s', '#5bc4bf', 1e6],
            'rx'    => [0, 'Traffic In', 'Mbit/s', '#00225a', 1e6],
            'tx'    => [1, 'Traffic Out', 'Mbit/s', '#f06eaa', 1e6],
        ],
        'ping' => [
            'ping' => [0, 'Ping Time', 'msec', '#5bc4bf', 1],
            'loss' => [1, 'Packet Loss', '%', '#f06eaa', 1],
        ],
        'uptime' => ['uptime' => [0, 'System Uptime', 'd', '#5bc4bf', 8640000]],
        'cpu'    => ['cpu' => [0, 'Total', '%', '#5bc4bf', 1]],
        'memory' => [
            'mem'  => [0, 'Percent Available', '%', '#5bc4bf', 1],
            'free' => [1, 'Available Memory', 'MByte', '#f06eaa', 1048576],
        ],
    ];

    private const NAMA = ['ping' => 'Ping', 'uptime' => 'SNMP System Uptime', 'cpu' => 'SNMP CPU Load', 'memory' => 'Memory: main memory'];
    private const TIPE = ['ping' => 'Ping', 'uptime' => 'SNMP System Uptime', 'cpu' => 'SNMP CPU Load', 'memory' => 'SNMP Memory'];

    private DeviceRekapModel $m;
    private bool $isPort;
    private string $jenis;

    /** @param array|null $if baris d_device_interface; null = sensor sistem */
    private function __construct(private array $d, string $sensor, private ?array $if)
    {
        $this->m      = new DeviceRekapModel();
        $this->isPort = $if !== null;
        $this->jenis  = $this->isPort ? 'port' : $sensor;
    }

    /** null = sensor tidak ada di device ini. */
    public static function buka(array $d, string $sensor): ?self
    {
        if (isset(self::NAMA[$sensor])) {
            return DeviceNmsModel::siap() ? new self($d, $sensor, null) : null;
        }
        $if = ctype_digit($sensor) && DeviceTrafficModel::siap()
            ? (new DeviceTrafficModel())->where('device_id', (int) $d['id'])->find((int) $sensor) : null;

        return $if ? new self($d, $sensor, $if) : null;
    }

    public function nama(): string
    {
        return $this->isPort ? SensorDevice::namaPort($this->if) : self::NAMA[$this->jenis];
    }

    public function kanal(): array
    {
        return array_map(static fn ($k) => ['id' => $k[0], 'nama' => $k[1], 'satuan' => $k[2], 'warna' => $k[3]], array_values(self::KANAL[$this->jenis]));
    }

    private function id(): int
    {
        return (int) ($this->isPort ? $this->if['id'] : $this->d['id']);
    }

    /** Device yang down sebelum interface ini ada tidak dihitung sebagai downtime interface. */
    private function sejak(): string
    {
        return $this->isPort && $this->if['created_at'] ? $this->if['created_at'] : '2000-01-01 00:00:00';
    }

    private function kolomDown(): string
    {
        return $this->isPort ? 'down' : ($this->jenis === 'ping' ? 'ping_down' : 'snmp_down');
    }

    /** Bagian atas halaman + nilai tabel Channel di Overview. */
    public function kepala(): array
    {
        $interval = max(1, (int) $this->d['polling_interval']);
        $sejak    = $this->sejak();
        $total    = $this->m->total($this->isPort, $this->id(), $sejak);
        $up       = $this->m->terakhir($this->isPort, $this->id(), $this->kolomDown(), false, $sejak);
        $down     = $this->m->terakhir($this->isPort, $this->id(), $this->kolomDown(), true, $sejak);
        $n        = (int) ($total['sampel'] ?? 0);
        $nDown    = (int) ($total[$this->kolomDown()] ?? 0);

        if ($this->isPort && DeviceNmsModel::siap()) {
            // device tidak membalas SNMP = interface-nya tidak terbaca, dihitung down juga
            $deviceId = (int) $this->d['id'];
            $putus    = (int) ($this->m->total(false, $deviceId, $sejak)['snmp_down'] ?? 0);
            $n += $putus;
            $nDown += $putus;
            $down = max((string) $down, (string) $this->m->terakhir(false, $deviceId, 'snmp_down', true, $sejak)) ?: null;
        }

        $awal  = $this->isPort ? $sejak : $this->pertama();
        $lama  = $awal ? max($interval, time() - strtotime($awal)) : 0;
        $s     = null;
        foreach (SensorDevice::daftar($this->d, $this->if ?? []) as $x) {
            // CPU & memory tidak punya nilai saat SNMP tidak membalas: ikuti keadaan SNMP-nya
            if ($x['jenis'] === $this->jenis || ($x['jenis'] === 'uptime' && $x['status'] !== 'Up' && in_array($this->jenis, ['cpu', 'memory'], true))) {
                $s = $x;
            }
        }
        $ms = static fn ($w) => $w ? strtotime($w) * 1000 : null;

        return [
            'status'   => $s['status'] ?? 'Unknown',
            'pesan'    => $s['pesan'] ?? 'Belum ada data dari perangkat',
            'scan'     => $ms($this->d['last_poll']),
            'up'       => $ms($up),
            'down'     => $ms($down),
            'downtime' => $n ? $nDown / $n * 100 : null,
            'coverage' => $n && $lama ? min(100, $n * $interval / $lama * 100) : null,
            'tipe'     => $this->isPort ? 'SNMP Traffic ' . (int) $this->if['counter_bit'] . 'bit' : self::TIPE[$this->jenis],
            'interval' => $interval,
            'id'       => $this->id(),
            'kanal'    => $this->nilaiKanal($total),
        ];
    }

    /** Waktu data pertama device ini yang masih tersimpan. */
    private function pertama(): ?string
    {
        $db = \Config\Database::connect();
        $w  = [$db->query('SELECT MIN(checked_at) AS w FROM d_device_nms_metric WHERE device_id = ?', [$this->id()])->getRowArray()['w'] ?? null];
        if (DeviceRekapModel::siap()) {
            $w[] = $db->query('SELECT MIN(waktu) AS w FROM d_device_nms_rekap WHERE device_id = ? AND skala = ?', [$this->id(), DeviceRekapModel::JAM])->getRowArray()['w'] ?? null;
            $w[] = $db->query('SELECT MIN(waktu) AS w FROM d_device_nms_rekap WHERE device_id = ? AND skala = ? AND waktu < ?', [$this->id(), DeviceRekapModel::HARI, date('Y-m-d 00:00:00', strtotime('-31 days'))])->getRowArray()['w'] ?? null;
        }
        $w = array_filter($w);

        return $w ? max(min($w), date('Y-m-d H:i:s', time() - self::RENTANG['365d'][0])) : null;
    }

    /** Nilai mentah tiap kanal dari satu baris d_device_nms_metric. */
    private static function nilaiNms(array $r): array
    {
        return [
            'ping'   => $r['latency_ms'],
            'loss'   => $r['packet_loss'],
            'cpu'    => $r['cpu_usage'],
            'mem'    => $r['memory_usage'] !== null ? 100 - $r['memory_usage'] : null,
            'free'   => $r['memory_total'] !== null && $r['memory_used'] !== null ? $r['memory_total'] - $r['memory_used'] : null,
            'uptime' => $r['uptime_ticks'],
        ];
    }

    private static function nilaiPort($rx, $tx): array
    {
        return $rx === null || $tx === null ? [] : ['rx' => $rx, 'tx' => $tx, 'total' => $rx + $tx];
    }

    /** Ubah ke satuan tampilan, urut sesuai kanal. */
    private function tampil(array $nilai, string $akhiran = ''): array
    {
        $hasil = [];
        foreach (self::KANAL[$this->jenis] as $k => $info) {
            $v       = $nilai[$k . $akhiran] ?? null;
            $hasil[] = $v === null ? null : round($v / $info[4], 4);
        }

        return $hasil;
    }

    /** [terakhir, minimum, maksimum] tiap kanal. */
    private function nilaiKanal(array $total): array
    {
        if ($this->isPort) {
            $akhir = self::nilaiPort($this->if['rx_bps'], $this->if['tx_bps']);
        } else {
            $r     = (new DeviceNmsModel())->where('device_id', $this->id())->orderBy('id', 'DESC')->first();
            $akhir = $r ? self::nilaiNms($r) : [];
        }

        return array_map(null, $this->tampil($akhir), $this->tampil($total, '_min'), $this->tampil($total, '_max'));
    }

    /**
     * Baris tabel + titik grafik satu rentang, terbaru dulu: [waktu (ms), [nilai kanal], downtime %, coverage %, detik data].
     *
     * @param int $sejak khusus live: hanya baris yang lebih baru dari waktu ini (ms)
     *
     * @return array{dari: int, sampai: int, bucket: int, baris: list<array>}
     */
    public function data(string $rentang, int $sejak = 0): array
    {
        [$lama, $bucket] = self::RENTANG[$rentang];
        $now      = time();
        $interval = max(1, (int) $this->d['polling_interval']);
        $deviceId = (int) $this->d['id'];
        $w        = static fn (int $t) => date('Y-m-d H:i:s', $t);

        if ($rentang === 'live') {
            $baris = $this->live($now - $lama, $interval, $sejak);
            $now   = time(); // membaca perangkat bisa makan waktu

            return ['dari' => ($now - $lama) * 1000, 'sampai' => $now * 1000, 'bucket' => 6, 'baris' => $baris];
        }
        if ($rentang === '24h') {
            $sampai = intdiv($now, $bucket) * $bucket; // hanya 5 menit yang sudah selesai
            $dari   = $sampai - $lama;
            $isi    = $this->m->mentah($this->isPort, $this->id(), $w($dari), $w($sampai), $bucket);
            $putus  = $this->isPort && DeviceNmsModel::siap() ? $this->m->mentah(false, $deviceId, $w($dari), $w($sampai), $bucket) : [];
        } else {
            $skala  = $rentang === '30d' ? DeviceRekapModel::JAM : DeviceRekapModel::HARI;
            $sampai = $now;
            $dari   = $now - $lama;
            $isi    = $this->m->rekap($this->isPort, $this->id(), $skala, $w($dari));
            $putus  = $this->isPort ? $this->m->rekap(false, $deviceId, $skala, $w($dari)) : [];
        }

        $mulai = strtotime($this->sejak());
        $putus = array_filter($putus, static fn ($r) => (int) $r['snmp_down'] > 0);
        $waktu = array_unique(array_merge(array_keys($isi), array_keys($putus)));
        rsort($waktu, SORT_NUMERIC);
        $baris = [];
        foreach ($waktu as $t) {
            if ($t + $bucket <= $mulai) {
                continue;
            }
            $r      = $isi[$t] ?? [];
            $nData  = (int) ($r['sampel'] ?? 0);
            $nPutus = (int) ($putus[$t]['snmp_down'] ?? 0);
            $n      = $nData + $nPutus;
            if ($this->isPort && $r) {
                $r['total_avg'] = $r['rx_avg'] + $r['tx_avg'];
            }
            $baris[] = [
                $t * 1000,
                $this->tampil($r, '_avg'),
                round(((int) ($r[$this->kolomDown()] ?? 0) + $nPutus) / $n * 100, 2),
                round(min(100, $n * $interval / $bucket * 100), 2),
                min($bucket, $nData * $interval),
            ];
        }

        return ['dari' => $dari * 1000, 'sampai' => $sampai * 1000, 'bucket' => $bucket, 'baris' => $baris];
    }

    /**
     * Data per detik (dibaca langsung dari perangkat lewat NmsDetik), terbaru dulu. Uptime tetap satu baris per polling.
     * Downtime mengikuti hasil polling terakhir: satu paket yang hilang belum berarti down.
     */
    private function live(int $dari, int $interval, int $sejak): array
    {
        $polling = [];
        if (DeviceNmsModel::siap()) {
            $polling = \Config\Database::connect()->query(
                'SELECT * FROM d_device_nms_metric WHERE device_id = ? AND checked_at >= ? ORDER BY checked_at',
                [(int) $this->d['id'], max(date('Y-m-d H:i:s', $dari - 3 * $interval), $this->sejak())]
            )->getResultArray();
        }
        $status = $baris = []; // status = [waktu (ms), down] tiap polling
        $total  = null;        // RAM terpasang, untuk Available Memory
        foreach ($polling as $r) {
            $t        = strtotime($r['checked_at']) * 1000;
            $down     = $this->jenis === 'ping' ? $r['ping_status'] !== 'Up' : ! (int) $r['snmp_ok'];
            $status[] = [$t, $down];
            $total    = $r['memory_total'] ?? $total;
            if ($this->jenis === 'uptime' || ($down && $this->jenis !== 'ping')) {
                $baris[] = [$t, $down ? [] : self::nilaiNms($r)];
            }
        }

        if ($this->jenis !== 'uptime') {
            $x = NmsDetik::ambil($this->d, $this->if, ! $this->isPort, $sejak);
            foreach ($x[$this->isPort ? 'traffic' : 'metrik'] as $p) {
                if ($this->isPort) {
                    $baris[] = [$p[0], self::nilaiPort($p[1], $p[2])];
                    continue;
                }
                $n = ['ping' => $p[1], 'loss' => $p[2], 'cpu' => $p[3], 'mem' => $p[4] === null ? null : 100 - $p[4]];
                $n['free'] = $n['mem'] === null || $total === null ? null : $total * $n['mem'] / 100;
                if ($this->jenis === 'ping' || $n[$this->jenis === 'cpu' ? 'cpu' : 'mem'] !== null) {
                    $baris[] = [$p[0], $n];
                }
            }
        }
        usort($baris, static fn ($a, $b) => $a[0] <=> $b[0]);

        $hasil = [];
        $lalu  = $sejak ?: null;
        $k     = -1;
        foreach ($baris as [$t, $nilai]) {
            if ($t <= $sejak || $t < $dari * 1000) {
                continue;
            }
            while (isset($status[$k + 1]) && $status[$k + 1][0] <= $t) {
                $k++;
            }
            // volume = kecepatan x jarak ke baris sebelumnya
            $detik   = $lalu ? max(1, min($interval * 3, (int) round(($t - $lalu) / 1000))) : 1;
            $hasil[] = [$t, $this->tampil($nilai), $k >= 0 && $status[$k][1] ? 100 : 0, 100, $detik];
            $lalu    = $t;
        }

        return array_reverse($hasil);
    }
}
