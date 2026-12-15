<?php

namespace App\Libraries;

use App\Models\DeviceAlertModel;
use App\Models\DeviceMonitoringModel;
use App\Models\DeviceNmsModel;
use App\Models\DeviceTrafficModel;

/**
 * Tabel sensor satu device di halaman PT (Device Monitoring > PT ...): Ping, uptime, CPU, memory, lalu semua
 * interface (sama dengan dropdown interface di Traffic Monitoring) beserta grafik 24 jam terakhir.
 *
 * Tidak mengambil data baru dari perangkat; semuanya dari hasil polling yang sudah tersimpan.
 */
class SensorDevice
{
    /** Grafik kecil: 24 jam dibagi per 5 menit. */
    public const DETIK  = 86400;
    public const BUCKET = 300;

    /** Interface yang grafiknya boleh diminta sekaligus (satu halaman tabel). */
    public const MAKS_GRAFIK = 100;

    /**
     * Semua sensor device, urut seperti PRTG: sensor sistem dulu lalu interface menurut ifIndex.
     *
     * @param array|null $interface null = semua interface; [] = tanpa interface; baris d_device_interface = interface itu saja
     *
     * @return list<array{jenis: string, id: int, nama: string, status: string, pesan: string, label: string, nilai: string, urut: float}>
     */
    public static function daftar(array $d, ?array $interface = null): array
    {
        $m    = DeviceNmsModel::siap() ? ((new DeviceNmsModel())->where('device_id', $d['id'])->orderBy('id', 'DESC')->first()) : null;
        $port = match (true) {
            $interface !== null        => $interface ? [$interface] : [],
            DeviceTrafficModel::siap() => (new DeviceTrafficModel())->daftar((int) $d['id']),
            default                    => [],
        };
        if (! $d['last_poll'] && ! $m && ! $port) {
            return [];
        }

        $jeda  = DeviceMonitoringModel::statusTampil($d);
        $jeda  = in_array($jeda, ['Up', 'Down', 'Unknown'], true) ? null : $jeda; // Monitoring Off / SNMP Off / v3 Pending
        $batas = max(180, (int) $d['polling_interval'] * 3);
        $segar = static fn ($waktu) => $waktu && strtotime($waktu) >= time() - $batas;
        $hasil = [];
        $tambah = static function (string $jenis, int $id, string $nama, string $status, string $pesan, string $label, string $nilai, float $urut) use (&$hasil, $jeda): void {
            if ($jeda !== null) {
                [$status, $pesan] = ['Paused', $jeda];
            }
            $hasil[] = compact('jenis', 'id', 'nama', 'status', 'pesan', 'label', 'nilai', 'urut');
        };
        $angka = static fn ($v, int $des = 0) => number_format((float) $v, $des, ',', '.');

        $basi = 'Belum ada data baru sejak ';
        $tgl  = static fn ($waktu) => $waktu ? date('d-m-Y H:i:s', strtotime($waktu)) : '-';

        // ===== sensor sistem =====
        if ($m) {
            $ambang = DeviceAlertModel::AMBANG;
            $baru   = $segar($m['checked_at']);
            $ms     = $m['latency_ms'] !== null ? (float) $m['latency_ms'] : null;
            $loss   = (float) $m['packet_loss'];
            [$s, $p] = match (true) {
                ! $baru                          => ['Unknown', $basi . $tgl($m['checked_at'])],
                $m['ping_status'] !== 'Up'       => ['Down', 'Tidak membalas ping'],
                $loss >= $ambang['packet_loss']  => ['Warning', 'Packet loss ' . $angka($loss) . '%'],
                (float) $ms >= $ambang['latency'] => ['Warning', 'Latency tinggi, ' . $angka($ms) . ' ms'],
                default                          => ['Up', 'OK'],
            };
            $tambah('ping', 0, 'Ping', $s, $p, 'Ping Time', $ms !== null ? $angka($ms) . ' msec' : 'No data', (float) $ms);
        }

        $snmpUp  = $d['status'] === 'Up';
        $snmpOk  = $snmpUp && $segar($d['last_poll']);
        $ticks   = $d['sys_uptime'] !== null ? (int) $d['sys_uptime'] : null;
        $snmpMsg = $d['status'] === 'Down' ? ($d['last_error'] ?: 'Tidak membalas SNMP') : $basi . $tgl($d['last_poll']);
        $snmpSt  = $d['status'] === 'Down' ? 'Down' : 'Unknown';
        $tambah('uptime', 0, 'SNMP System Uptime', $snmpOk ? 'Up' : $snmpSt, $snmpOk ? 'OK' : $snmpMsg, 'System Uptime', $snmpUp && $ticks !== null ? self::lama(intdiv($ticks, 100)) : 'No data', (float) $ticks);

        if ($m) {
            $sumber = [
                ['cpu', 'cpu_usage', 'SNMP CPU Load', 'Total', 'CPU tinggi, '],
                ['memory', 'memory_usage', 'Memory: main memory', 'Percent Available', 'Memory hampir penuh, terpakai '],
            ];
            foreach ($sumber as [$jenis, $kolom, $nama, $label, $teks]) {
                if ($m[$kolom] === null) {
                    continue; // perangkat tidak menyediakan datanya
                }
                $v = (float) $m[$kolom];
                [$s, $p] = match (true) {
                    ! $baru                  => ['Unknown', $basi . $tgl($m['checked_at'])],
                    $v >= $ambang[$jenis]    => ['Warning', $teks . $angka($v) . '%'],
                    default                  => ['Up', 'OK'],
                };
                $tampil = $jenis === 'memory' ? 100 - $v : $v;
                $tambah($jenis, 0, $nama, $s, $p, $label, self::persen($tampil), $tampil);
            }
        }

        // ===== interface =====
        $patokan = strtotime((string) ($d['last_up'] ?: $d['last_poll'])) ?: time();
        foreach ($port as $i) {
            [$s, $p] = match (true) {
                ! $snmpOk                                                           => ['Unknown', $d['status'] === 'Down' ? 'Device tidak membalas SNMP' : $snmpMsg],
                ! $i['last_seen'] || strtotime($i['last_seen']) < $patokan - $batas => ['Unknown', 'Sudah tidak ada di perangkat sejak ' . $tgl($i['last_seen'])],
                default => match (DeviceTrafficModel::statusTampil($i)) {
                    'Up'          => ['Up', 'OK'],
                    'Down'        => ['Down', 'Link interface down'],
                    'Disabled'    => ['Paused', 'Interface dinonaktifkan di perangkat'],
                    'Not Present' => ['Unknown', 'Interface tidak terpasang'],
                    default       => ['Unknown', 'Status interface tidak diketahui'],
                },
            };
            $total = $i['rx_bps'] !== null && $i['tx_bps'] !== null ? (int) $i['rx_bps'] + (int) $i['tx_bps'] : null;
            $ada   = $total !== null && $s === 'Up';
            $tambah('port', (int) $i['id'], self::namaPort($i), $s, $p, 'Traffic Total', $ada ? self::mbit($total) : 'No data', $ada ? (float) $total : -1.0);
        }

        return $hasil;
    }

    public static function namaPort(array $i): string
    {
        return 'Port ' . ($i['if_name'] ?: 'ifIndex-' . $i['if_index']) . ($i['if_alias'] ? ' (' . $i['if_alias'] . ')' : '') . ' Traffic';
    }

    /** Nilai di kolom Graph ditulis seperti PRTG: 0,66 Mbit/s, 1.962 Mbit/s, < 0,01 Mbit/s. */
    private static function mbit(int $bps): string
    {
        $v = $bps / 1e6;
        if ($v > 0 && $v < 0.01) {
            return '< 0,01 Mbit/s';
        }

        return number_format($v, $v > 0 && $v < 10 ? 2 : 0, ',', '.') . ' Mbit/s';
    }

    private static function persen(float $v): string
    {
        return match (true) {
            $v > 99 && $v < 100 => '>99 %',
            $v > 0 && $v < 1    => '<1 %',
            default             => number_format($v, 0, ',', '.') . ' %',
        };
    }

    /** 15 d, 7 h, 12 m */
    private static function lama(int $detik): string
    {
        return match (true) {
            $detik >= 86400 => intdiv($detik, 86400) . ' d',
            $detik >= 3600  => intdiv($detik, 3600) . ' h',
            default         => intdiv($detik, 60) . ' m',
        };
    }

    /**
     * Titik grafik 24 jam terakhir: kunci ('ping', 'uptime', 'cpu', 'memory' atau id interface) => [[urutan bucket, nilai], ...].
     * Hanya interface yang diminta (baris yang sedang tampil di tabel).
     *
     * @param list<int> $interface
     */
    public static function grafik(int $deviceId, array $interface, bool $sistem): array
    {
        $db    = \Config\Database::connect();
        $dari  = date('Y-m-d H:i:s', time() - self::DETIK);
        $hasil = [];

        if ($sistem && DeviceNmsModel::siap()) {
            $baris = $db->query(
                'SELECT FLOOR(TIMESTAMPDIFF(SECOND, ?, checked_at) / ?) AS b, AVG(latency_ms) AS ping, AVG(cpu_usage) AS cpu,
                        100 - AVG(memory_usage) AS memory, MAX(uptime_ticks) / 8640000 AS uptime
                 FROM d_device_nms_metric WHERE device_id = ? AND checked_at >= ? GROUP BY b ORDER BY b',
                [$dari, self::BUCKET, $deviceId, $dari]
            )->getResultArray();
            foreach ($baris as $r) {
                foreach (['ping', 'cpu', 'memory', 'uptime'] as $k) {
                    if ($r[$k] !== null) {
                        $hasil[$k][] = [(int) $r['b'], round((float) $r[$k], 2)];
                    }
                }
            }
        }

        if ($interface && DeviceTrafficModel::siap()) {
            // hanya interface milik device ini
            $interface = array_map('intval', array_column($db->table('d_device_interface')->select('id')->where('device_id', $deviceId)
                ->whereIn('id', array_slice($interface, 0, self::MAKS_GRAFIK))->get()->getResultArray(), 'id'));
        }
        if ($interface && DeviceTrafficModel::siap()) {
            // Tabel ini bisa jutaan baris: indeksnya dipaksa & query hanya memakai kolom di dalam indeks
            // (interface_id, checked_at, rx_bps, tx_bps; lihat UPDATE 2026-12-15 di database/d_device_traffic.sql)
            $baris = $db->query(
                'SELECT t.interface_id, FLOOR(TIMESTAMPDIFF(SECOND, ?, t.checked_at) / ?) AS b, ROUND(AVG(t.rx_bps + t.tx_bps)) AS v
                 FROM ' . DeviceTrafficModel::TABEL_TRAFFIC . ' t FORCE INDEX (idx_interface_checked)
                 WHERE t.interface_id IN ? AND t.checked_at >= ? GROUP BY t.interface_id, b ORDER BY t.interface_id, b',
                [$dari, self::BUCKET, $interface, $dari]
            )->getResultArray();
            foreach ($baris as $r) {
                $hasil[(int) $r['interface_id']][] = [(int) $r['b'], (int) $r['v']];
            }
        }

        return $hasil;
    }
}
