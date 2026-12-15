<?php

namespace App\Models;

// Rekap per jam & per hari dari riwayat polling (traffic interface, ping, CPU, memory, uptime) untuk halaman sensor
// (DeviceMonitoring/sensor/{id}/{sensor}) tab 30 days & 365 days. Tabel: database/d_device_sensor_rekap.sql.
// Diisi oleh DeviceMonitoringModel::pollJatuhTempo() begitu satu jam selesai.
// Model biasa (bukan BaseModel): isinya otomatis, tidak dicatat di Change Log.
class DeviceRekapModel extends \CodeIgniter\Model
{
    protected $table      = 'd_device_nms_rekap';
    protected $primaryKey = 'device_id';

    public const JAM  = 1;
    public const HARI = 2;

    /** Lama simpan: skala => hari. */
    private const RETENSI = [self::JAM => 31, self::HARI => 366];

    private const TABEL_IF  = 'd_device_interface_rekap';
    private const TABEL_NMS = 'd_device_nms_rekap';

    private const NMS = ['ping', 'loss', 'cpu', 'mem', 'free', 'uptime'];

    private static ?bool $siap = null;

    public static function siap(): bool
    {
        if (self::$siap === null) {
            $db         = \Config\Database::connect();
            self::$siap = $db->tableExists(self::TABEL_IF) && $db->tableExists(self::TABEL_NMS)
                && DeviceTrafficModel::siap() && DeviceNmsModel::siap()
                && $db->fieldExists('down', DeviceTrafficModel::TABEL_TRAFFIC);
        }

        return self::$siap;
    }

    // ================= PENGISIAN =================

    /** Rekap jam-jam yang sudah selesai dan belum direkap; sisanya dilanjutkan polling berikutnya. */
    public function jalankan(float $batasDetik = 5.0): void
    {
        $jamIni = date('Y-m-d H:00:00');
        $kunci  = 'dm_rekap_' . md5($this->db->getDatabase());
        if (cache($kunci) === $jamIni) {
            return;
        }
        $mulai = microtime(true);
        while (true) {
            $dari = $this->batasRekap() ?? '2000-01-01 00:00:00';
            $ada  = $this->db->query(
                'SELECT MIN(checked_at) AS w FROM d_device_nms_metric WHERE checked_at >= ? AND checked_at < ?',
                [$dari, $jamIni]
            )->getRowArray()['w'] ?? null;
            if (! $ada) {
                break;
            }
            $this->rekapJam(date('Y-m-d H:00:00', strtotime($ada)));
            if (microtime(true) - $mulai > $batasDetik) {
                return;
            }
        }
        foreach (self::RETENSI as $skala => $hari) {
            foreach ([self::TABEL_IF, self::TABEL_NMS] as $t) {
                $this->db->table($t)->where('skala', $skala)->where('waktu <', date('Y-m-d 00:00:00', strtotime('-' . $hari . ' days')))->delete();
            }
        }
        cache()->save($kunci, $jamIni, 3600);
    }

    /** Data mentah sejak waktu ini belum ada di rekap; null = belum pernah direkap. */
    public function batasRekap(): ?string
    {
        if (! self::siap()) {
            return null;
        }
        $w = $this->db->query('SELECT MAX(waktu) AS w FROM ' . self::TABEL_NMS . ' WHERE skala = ?', [self::JAM])->getRowArray()['w'] ?? null;

        return $w ? date('Y-m-d H:i:s', strtotime($w) + 3600) : null;
    }

    private function rekapJam(string $jam): void
    {
        $sampai = date('Y-m-d H:i:s', strtotime($jam) + 3600);
        $hari   = substr($jam, 0, 10) . ' 00:00:00';
        $besok  = date('Y-m-d 00:00:00', strtotime($hari . ' +1 day'));
        $if     = 'sampel, down, rx_avg, tx_avg, rx_min, tx_min, total_min, rx_max, tx_max, total_max';
        $nms    = 'sampel, ping_down, snmp_down';
        foreach (self::NMS as $k) {
            $nms .= ", {$k}_avg, {$k}_min, {$k}_max";
        }

        // interface dulu: rekap NMS menjadi penanda jam ini sudah selesai (batasRekap)
        $this->db->transException(true)->transStart();
        $this->db->query('REPLACE INTO ' . self::TABEL_IF . " (interface_id, skala, waktu, device_id, $if)
            SELECT interface_id, " . self::JAM . ', ?, MAX(device_id), ' . self::kolomIf() . '
            FROM ' . DeviceTrafficModel::TABEL_TRAFFIC . ' WHERE checked_at >= ? AND checked_at < ? GROUP BY interface_id', [$jam, $jam, $sampai]);
        $this->db->query('REPLACE INTO ' . self::TABEL_IF . " (interface_id, skala, waktu, device_id, $if)
            SELECT r.interface_id, " . self::HARI . ', ?, MAX(r.device_id), ' . self::kolomIfGabung() . '
            FROM ' . self::TABEL_IF . ' r WHERE r.skala = ' . self::JAM . ' AND r.waktu >= ? AND r.waktu < ? GROUP BY r.interface_id', [$hari, $hari, $besok]);
        $this->db->query('REPLACE INTO ' . self::TABEL_NMS . " (device_id, skala, waktu, $nms)
            SELECT device_id, " . self::JAM . ', ?, ' . self::kolomNms() . '
            FROM d_device_nms_metric WHERE checked_at >= ? AND checked_at < ? GROUP BY device_id', [$jam, $jam, $sampai]);
        $this->db->query('REPLACE INTO ' . self::TABEL_NMS . " (device_id, skala, waktu, $nms)
            SELECT r.device_id, " . self::HARI . ', ?, ' . self::kolomNmsGabung() . '
            FROM ' . self::TABEL_NMS . ' r WHERE r.skala = ' . self::JAM . ' AND r.waktu >= ? AND r.waktu < ? GROUP BY r.device_id', [$hari, $hari, $besok]);
        $this->db->transComplete();
    }

    /** Hapus rekap satu device (dipakai saat device dihapus). */
    public function hapusDevice(int $deviceId): void
    {
        $this->db->table(self::TABEL_IF)->where('device_id', $deviceId)->delete();
        $this->db->table(self::TABEL_NMS)->where('device_id', $deviceId)->delete();
    }

    // ================= KOLOM AGREGAT =================

    private static function kolomIf(): string
    {
        $down = self::siap() ? 'SUM(down)' : '0';

        return "COUNT(*) AS sampel, $down AS down, ROUND(AVG(rx_bps)) AS rx_avg, ROUND(AVG(tx_bps)) AS tx_avg,
                MIN(rx_bps) AS rx_min, MIN(tx_bps) AS tx_min, MIN(rx_bps + tx_bps) AS total_min,
                MAX(rx_bps) AS rx_max, MAX(tx_bps) AS tx_max, MAX(rx_bps + tx_bps) AS total_max";
    }

    private static function kolomIfGabung(): string
    {
        return 'SUM(r.sampel), SUM(r.down), ROUND(SUM(r.rx_avg * r.sampel) / SUM(r.sampel)), ROUND(SUM(r.tx_avg * r.sampel) / SUM(r.sampel)),
                MIN(r.rx_min), MIN(r.tx_min), MIN(r.total_min), MAX(r.rx_max), MAX(r.tx_max), MAX(r.total_max)';
    }

    private static function kolomNms(): string
    {
        $sumber = [
            'ping'   => 'latency_ms',
            'loss'   => 'packet_loss',
            'cpu'    => 'cpu_usage',
            'mem'    => '(100 - memory_usage)',
            'free'   => '(CAST(memory_total AS SIGNED) - CAST(memory_used AS SIGNED))',
            'uptime' => 'uptime_ticks',
        ];
        $sql = "COUNT(*) AS sampel, SUM(ping_status <> 'Up') AS ping_down, SUM(snmp_ok = 0) AS snmp_down";
        foreach ($sumber as $k => $kolom) {
            $avg = $k === 'uptime' ? "MAX($kolom)" : ($k === 'free' ? "ROUND(AVG($kolom))" : "AVG($kolom)");
            $sql .= ", $avg AS {$k}_avg, MIN($kolom) AS {$k}_min, MAX($kolom) AS {$k}_max";
        }

        return $sql;
    }

    private static function kolomNmsGabung(): string
    {
        $sql = 'SUM(r.sampel), SUM(r.ping_down), SUM(r.snmp_down)';
        foreach (self::NMS as $k) {
            $avg = $k === 'uptime' ? 'MAX(r.uptime_avg)' : "SUM(r.{$k}_avg * r.sampel) / SUM(IF(r.{$k}_avg IS NULL, 0, r.sampel))";
            $sql .= ', ' . ($k === 'free' ? "ROUND($avg)" : $avg) . ", MIN(r.{$k}_min), MAX(r.{$k}_max)";
        }

        return $sql;
    }

    // ================= PEMBACAAN =================

    /**
     * Data mentah diringkas per $bucket detik, dihitung dari $dari: [waktu awal => baris].
     * Tidak memakai UNIX_TIMESTAMP karena zona waktu server database bisa berbeda dengan PHP.
     */
    public function mentah(bool $interface, int $id, string $dari, string $sampai, int $bucket): array
    {
        $baris = $this->db->query(
            'SELECT FLOOR(TIMESTAMPDIFF(SECOND, ?, checked_at) / ?) AS b, ' . ($interface ? self::kolomIf() : self::kolomNms()) . '
             FROM ' . ($interface ? DeviceTrafficModel::TABEL_TRAFFIC . ' WHERE interface_id' : 'd_device_nms_metric WHERE device_id') . ' = ?
             AND checked_at >= ? AND checked_at < ? GROUP BY b',
            [$dari, $bucket, $id, $dari, $sampai]
        )->getResultArray();

        $hasil = [];
        foreach ($baris as $r) {
            $hasil[strtotime($dari) + (int) $r['b'] * $bucket] = $r;
        }

        return $hasil;
    }

    /** Baris rekap satu interface / device: [waktu awal => baris]. */
    public function rekap(bool $interface, int $id, int $skala, string $dari): array
    {
        if (! self::siap()) {
            return [];
        }
        $baris = $this->db->table($interface ? self::TABEL_IF : self::TABEL_NMS)
            ->where($interface ? 'interface_id' : 'device_id', $id)->where('skala', $skala)->where('waktu >=', $dari)
            ->get()->getResultArray();

        $hasil = [];
        foreach ($baris as $r) {
            $hasil[strtotime($r['waktu'])] = $r;
        }

        return $hasil;
    }

    /** Ringkasan seluruh riwayat yang tersimpan sejak $sejak: rekap harian + data mentah yang belum direkap. */
    public function total(bool $interface, int $id, string $sejak): array
    {
        $batas = $this->batasRekap();
        $dari  = $batas !== null && $batas > $sejak ? $batas : $sejak;
        $baris = $this->mentah($interface, $id, $dari, '2999-01-01 00:00:00', 2000000000);
        if ($batas !== null && $batas > $sejak) {
            // hari saat interface pertama muncul ikut dihitung
            $baris = array_merge($baris, $this->rekap($interface, $id, self::HARI, substr($sejak, 0, 10) . ' 00:00:00'));
        }

        $hasil = [];
        foreach ($baris as $r) {
            foreach ($r as $k => $v) {
                if ($v === null || in_array($k, ['b', 'waktu', 'skala', 'device_id', 'interface_id'], true) || str_ends_with($k, '_avg')) {
                    continue;
                }
                $hasil[$k] = match (true) {
                    ! isset($hasil[$k])       => (float) $v,
                    str_ends_with($k, '_min') => min($hasil[$k], (float) $v),
                    str_ends_with($k, '_max') => max($hasil[$k], (float) $v),
                    default                   => $hasil[$k] + (float) $v,
                };
            }
        }

        return $hasil;
    }

    /** Waktu terakhir sensor ini down ($down = true) / up, dari data mentah lalu rekap. $kolom = down, ping_down atau snmp_down. */
    public function terakhir(bool $interface, int $id, string $kolom, bool $down, string $sejak): ?string
    {
        $syarat = match ($kolom) {
            'ping_down' => 'ping_status ' . ($down ? '<>' : '=') . " 'Up'",
            'snmp_down' => 'snmp_ok = ' . ($down ? 0 : 1),
            default     => self::siap() ? 'down = ' . ($down ? 1 : 0) : ($down ? '0' : '1'), // kolom down belum ada
        };
        $w = $this->db->query(
            'SELECT MAX(checked_at) AS w FROM ' . ($interface ? DeviceTrafficModel::TABEL_TRAFFIC . ' WHERE interface_id' : 'd_device_nms_metric WHERE device_id')
            . " = ? AND checked_at >= ? AND $syarat",
            [$id, $sejak]
        )->getRowArray()['w'] ?? null;
        if ($w || ! self::siap()) {
            return $w;
        }

        return $this->db->query(
            'SELECT MAX(waktu) AS w FROM ' . ($interface ? self::TABEL_IF . ' WHERE interface_id' : self::TABEL_NMS . ' WHERE device_id')
            . ' = ? AND waktu >= ? AND ' . ($down ? "$kolom > 0" : "$kolom < sampel"),
            [$id, $sejak]
        )->getRowArray()['w'] ?? null;
    }
}
