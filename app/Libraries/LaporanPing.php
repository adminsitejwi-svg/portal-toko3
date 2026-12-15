<?php

namespace App\Libraries;

use App\Models\DeviceJudulModel;
use App\Models\DeviceNmsModel;

/**
 * Laporan Ping satu device (NMS Management > History Monitoring & Export PDF), mengikuti "Report for Ping" PRTG:
 * kepala laporan, satu baris per rentang waktu (ping rata-rata, minimum, maximum, packet loss, downtime, coverage)
 * dan riwayat status Up / Down / Unknown. Digambar oleh Views/Nms/_laporan_ping.php.
 */
class LaporanPing
{
    /** Lama periode (detik, paling lama) => lama satu baris (detik). Lebih dari itu = per hari. */
    private const BUCKET = [300 => 10, 600 => 20, 3600 => 300, 21600 => 900, 43200 => 1800, 86400 => 3600, 604800 => 10800];

    /** Riwayat status yang dikirim (terbaru); selebihnya hanya dihitung. */
    private const MAKS_STATUS = 100;

    /** $interface (baris d_device_interface) hanya acuan di kepala laporan & judul grafik; data ping milik device. */
    public static function buat(array $device, string $dari, string $sampai, int $detik, ?array $interface = null): array
    {
        $interval = max(1, (int) $device['polling_interval']);
        $perDetik = NmsDetik::perDetik($detik);

        $bucket = 86400;
        foreach (self::BUCKET as $batas => $b) {
            if ($detik <= $batas) {
                $bucket = $b;
                break;
            }
        }

        // baris selalu mulai di jam / menit bulat (dihitung dari tengah malam)
        $kini  = time();
        $akhir = min(strtotime($sampai), $kini);
        $awal  = strtotime($dari);
        $malam = strtotime(date('Y-m-d 00:00:00', $awal));
        $awal  = $malam + intdiv($awal - $malam, $bucket) * $bucket;

        $baris = [];
        for ($t = $awal; $t < $akhir; $t += $bucket) {
            $baris[] = ['n' => 0, 'jml' => 0.0, 'ada' => 0, 'min' => null, 'maks' => null, 'loss' => 0.0, 'nLoss' => 0, 'down' => 0, 'tutup' => 0];
        }

        $sampel = $perDetik
            ? NmsDetik::sampelPing((int) $device['id'], $akhir - $awal)
            : (new DeviceNmsModel())->sampelPing((int) $device['id'], date('Y-m-d H:i:s', $awal), date('Y-m-d H:i:s', $akhir));

        // satu sampel dianggap mewakili waktu sampai sampel berikutnya, paling lama $tahan detik (dasar Coverage);
        // jeda lebih dari $putus detik = status tidak diketahui
        $tahan = $perDetik ? 10 : (int) ceil($interval * 1.5);
        $putus = max(180, $interval * 3);

        $status = [];
        $lama   = ['Up' => 0, 'Down' => 0, 'Unknown' => 0];
        $segmen = static function (string $s, int $a, int $b) use (&$status, &$lama): void {
            if ($b <= $a) {
                return;
            }
            $lama[$s] += $b - $a;
            $k = count($status) - 1;
            if ($k >= 0 && $status[$k][0] === $s) {
                $status[$k][2] = $b;
            } else {
                $status[] = [$s, $a, $b];
            }
        };

        $baik   = $gagal = $adaPing = 0;
        $jmlAll = 0.0;
        $jumlah = count($sampel);
        foreach ($sampel as $i => [$t, $up, $ms, $loss]) {
            $k = intdiv($t - $awal, $bucket);
            if ($t < $awal || ! isset($baris[$k])) {
                continue;
            }
            $r = &$baris[$k];
            $r['n']++;
            if ($ms !== null) {
                $r['jml'] += $ms;
                $r['ada']++;
                $r['min']  = $r['min'] === null ? $ms : min($r['min'], $ms);
                $r['maks'] = $r['maks'] === null ? $ms : max($r['maks'], $ms);
                $jmlAll += $ms;
                $adaPing++;
            }
            if ($loss !== null) {
                $r['loss'] += $loss;
                $r['nLoss']++;
            }
            $r['down'] += $up ? 0 : 1;
            unset($r);
            $up ? $baik++ : $gagal++;

            $lanjut = $i + 1 < $jumlah ? $sampel[$i + 1][0] : $akhir;
            for ($a = $t, $b = min($lanjut, $t + $tahan, $akhir); $a < $b; $a = $ujung) { // dibagi ke baris yang dilewati
                $j     = intdiv($a - $awal, $bucket);
                $ujung = min($b, $awal + ($j + 1) * $bucket);
                $baris[$j]['tutup'] += $ujung - $a;
            }

            $s = $up ? 'Up' : 'Down';
            if ($lanjut - $t > $putus) {
                $segmen($s, $t, $t + $interval);
                $segmen('Unknown', $t + $interval, $lanjut);
            } else {
                $segmen($s, $t, $lanjut);
            }
        }

        $hasil = [];
        foreach ($baris as $k => $r) {
            $a       = $awal + $k * $bucket;
            $b       = min($a + $bucket, $akhir);
            $hasil[] = [
                $a,
                $b,
                $r['ada'] ? round($r['jml'] / $r['ada'], 3) : null,
                $r['min'],
                $r['maks'],
                $r['nLoss'] ? round($r['loss'] / $r['nLoss'], 4) : null,
                $r['n'] ? round($r['down'] / $r['n'] * 100, 4) : null,
                $r['n'] ? min(100, round($r['tutup'] / ($b - $a) * 100, 2)) : 0,
            ];
        }

        $rerata = static function (int $k) use ($hasil): ?float {
            $x = array_filter(array_column($hasil, $k), static fn ($v) => $v !== null);

            return $x ? round(array_sum($x) / count($x), 4) : null;
        };
        $persen = static fn ($a, $b) => $a + $b > 0 ? round($a / ($a + $b) * 100, 2) : null;

        // PT > Judul > Sub Judul > device (halaman Device Monitoring per PT); belum ditempatkan = grup device
        $pt    = $device['pt'] ?? null;
        $jalur = DeviceJudulModel::siap() && $pt ? ((new DeviceJudulModel())->pohon($pt)[(int) ($device['judul_id'] ?? 0)]['jalur'] ?? null) : null;
        $induk = $jalur !== null ? explode(' › ', $jalur) : array_filter([(string) ($device['device_group'] ?? '')], 'strlen');

        $namaIf = $interface ? $interface['if_name'] . ($interface['if_alias'] ? ' (' . $interface['if_alias'] . ')' : '') : null;

        return [
            'id'       => (int) $device['id'],
            'zona'     => (int) date('Z'), // jam ditampilkan dalam WIB, bukan zona waktu komputer pembaca
            'waktu'    => $kini,
            'dari'     => $awal,
            'sampai'   => max($awal, $akhir),
            'bucket'   => $bucket,
            'tipe'     => 'Ping (' . $interval . ' s Interval)',
            'jalur'    => implode(' > ', array_merge(array_filter([DeviceJudulModel::PT[$pt] ?? null]), $induk, [$device['hostname']])),
            'judul'    => $namaIf ?? $device['hostname'], // judul grafik = interface acuan
            'interface' => $namaIf,
            'up'       => [$persen($lama['Up'], $lama['Down']), $lama['Up']],
            'down'     => [$persen($lama['Down'], $lama['Up']), $lama['Down']],
            'good'     => [$persen($baik, $gagal), $baik],
            'failed'   => [$persen($gagal, $baik), $gagal],
            'rata'     => $adaPing ? round($jmlAll / $adaPing, 3) : null,
            'baris'    => $hasil, // [dari, sampai, ping, min, maks, loss %, downtime %, coverage %]
            'nilai'    => count(array_filter($baris, static fn ($r) => $r['n'] > 0)),
            'rerata'   => array_map($rerata, range(2, 7)),
            'status'   => array_slice($status, -self::MAKS_STATUS),
            'nStatus'  => count($status),
        ];
    }
}
