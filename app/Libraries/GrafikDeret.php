<?php

namespace App\Libraries;

use App\Models\DeviceNmsModel;
use App\Models\DeviceRekapModel;
use App\Models\DeviceTrafficModel;

// Deret waktu untuk grafik (assets/theme/nms-grafik.js): satu slot per bucket dari awal sampai akhir rentang.
// Slot tanpa data tetap ada (nilainya null) supaya jam yang kosong terlihat kosong di grafik, bukan dirapatkan.
class GrafikDeret
{
    /**
     * @param array $baris baris berkolom waktu ('Y-m-d H:i:s')
     *
     * @return array{0: list<string>, 1: list<array|null>} label & baris per slot; kosong kalau tidak ada data sama sekali
     */
    public static function slot(array $baris, int $dari, int $sampai, int $bucket, string $format): array
    {
        if (! $baris) {
            return [[], []];
        }
        $isi = [];
        foreach ($baris as $r) { // dihitung ulang dari waktu: zona waktu server MySQL boleh berbeda dengan PHP
            $isi[intdiv(strtotime($r['waktu']), $bucket)] = $r;
        }
        $label = $slot = [];
        $akhir = intdiv(max($dari, min($sampai, time())), $bucket);
        for ($b = intdiv($dari, $bucket); $b <= $akhir; $b++) {
            $r       = $isi[$b] ?? null;
            $label[] = date($format, $r ? strtotime($r['waktu']) : max($dari, $b * $bucket));
            $slot[]  = $r;
        }

        return [$label, $slot];
    }

    /** Nilai satu kolom per slot; null = tidak ada data. */
    public static function kolom(array $slot, string $k, int $desimal = 2): array
    {
        return array_map(static fn ($r) => isset($r[$k]) ? round((float) $r[$k], $desimal) : null, $slot);
    }

    /**
     * Traffic satu interface per slot (rata-rata bps) + downtime (%): interface down, atau device tidak membalas SNMP.
     *
     * @return array{label: list<string>, rx: list, tx: list, down: list}
     */
    public static function traffic(int $interfaceId, string $dari, string $sampai, int $bucket, string $format): array
    {
        $db    = \Config\Database::connect();
        $down  = DeviceRekapModel::siap() ? 'SUM(down)' : '0';
        $baris = array_column($db->query(
            'SELECT FLOOR(UNIX_TIMESTAMP(checked_at) / ?) AS b, MIN(checked_at) AS waktu, COUNT(*) AS n, ' . $down . ' AS putus,
                    AVG(rx_bps) AS rx, AVG(tx_bps) AS tx
             FROM ' . DeviceTrafficModel::TABEL_TRAFFIC . '
             WHERE interface_id = ? AND checked_at >= ? AND checked_at < ?
             GROUP BY b ORDER BY b',
            [$bucket, $interfaceId, $dari, $sampai]
        )->getResultArray(), null, 'b');

        // device tidak membalas: baris traffic-nya tidak ada, jadi diambil dari riwayat device (sejak interface terdaftar)
        $if = DeviceNmsModel::siap() ? (new DeviceTrafficModel())->find($interfaceId) : null;
        if ($if) {
            $gagal = $db->query(
                'SELECT FLOOR(UNIX_TIMESTAMP(checked_at) / ?) AS b, MIN(checked_at) AS waktu, COUNT(*) AS n
                 FROM d_device_nms_metric WHERE device_id = ? AND checked_at >= ? AND checked_at < ? AND snmp_ok = 0
                 GROUP BY b',
                [$bucket, (int) $if['device_id'], max($dari, (string) ($if['created_at'] ?? '')), $sampai]
            )->getResultArray();
            foreach ($gagal as $g) {
                $r = $baris[$g['b']] ?? ['b' => $g['b'], 'waktu' => $g['waktu'], 'n' => 0, 'putus' => 0, 'rx' => null, 'tx' => null];
                $r['n'] += $g['n'];
                $r['putus'] += $g['n'];
                $baris[$g['b']] = $r;
            }
        }
        foreach ($baris as &$r) {
            $r['down'] = $r['putus'] / $r['n'] * 100;
        }
        unset($r);

        [$label, $slot] = self::slot(array_values($baris), strtotime($dari), strtotime($sampai), $bucket, $format);

        return [
            'label' => $label,
            'rx'    => self::kolom($slot, 'rx', 0),
            'tx'    => self::kolom($slot, 'tx', 0),
            'down'  => self::kolom($slot, 'down'),
        ];
    }
}
