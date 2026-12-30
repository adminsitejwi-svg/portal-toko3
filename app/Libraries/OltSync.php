<?php

namespace App\Libraries;

use App\Controllers\NetmonZte;
use App\Models\DeviceMonitoringModel;
use App\Models\OltSshModel;
use Config\NetmonZte as NetmonZteConfig;
use RuntimeException;

/**
 * Penyimpanan & sinkron data ONU NetMon ZTE.
 *
 *  - Snapshot ONU (Rx power, Nama/No. Pelanggan, SN) di tabel d_olt_onu, riwayat Rx di d_olt_onu_rx_log,
 *    status sinkron per OLT di d_olt_sync (database/d_olt_onu.sql).
 *  - Bila tabel belum ada (SQL belum dijalankan), nama tetap disimpan di cache file 5 menit seperti
 *    sebelumnya, jadi halaman tetap jalan tanpa fitur sinkron.
 *  - Sinkron (php spark netmonzte:sync): satu sesi SSH per OLT, baca semua PON (show gpon onu state),
 *    Rx power tiap PON, lalu nama ONU yang baru / sudah lama, sebatas waktu yang tersedia.
 */
class OltSync
{
    private static ?bool $siap = null;

    public static function siap(): bool
    {
        if (self::$siap === null) {
            $db         = \Config\Database::connect();
            self::$siap = $db->tableExists('d_olt_onu') && $db->tableExists('d_olt_onu_rx_log') && $db->tableExists('d_olt_sync');
        }

        return self::$siap;
    }

    private static function cfg(): NetmonZteConfig
    {
        return config('NetmonZte');
    }

    /** Login SSH ke OLT memakai akun tersimpan; lempar RuntimeException bila gagal. */
    public static function login(array $dv, array $akun): TerminalSsh
    {
        $host = $akun['ssh_host'] ?: $dv['ip_address'];
        $ssh  = new TerminalSsh($host, (int) $akun['ssh_port'], $akun['ssh_user'], OltSshModel::dekripsi($akun['ssh_password']));
        $ssh->login((string) $akun['host_key']);

        return $ssh;
    }

    // ================= SNAPSHOT =================

    /**
     * Simpan hasil "show pon power onu-rx" satu PON. ONU yang tidak ada lagi di PON itu dihapus
     * (hanya bila daftar tidak kosong, agar output gagal terbaca tidak menghapus semua).
     *
     * @param list<array{onu:int, rx:float|null, teks:string}> $parsed hasil OltGpon::parseRxPower
     */
    public static function simpanRx(int $deviceId, string $pon, array $parsed, bool $catatRiwayat): void
    {
        if (! self::siap() || ! $parsed) {
            return;
        }
        $db   = \Config\Database::connect();
        $kini = date('Y-m-d H:i:s');
        $rows = [];
        $log  = [];
        foreach ($parsed as $r) {
            $onu    = $pon . ':' . $r['onu'];
            $rows[] = [
                'device_id' => $deviceId,
                'pon'       => $pon,
                'onu'       => $onu,
                'rx'        => $r['rx'],
                'rx_teks'   => mb_substr((string) $r['teks'], 0, 30),
                'rx_at'     => $kini,
            ];
            if ($catatRiwayat) {
                $log[] = ['device_id' => $deviceId, 'onu' => $onu, 'rx' => $r['rx'], 'created_at' => $kini];
            }
        }
        $db->table('d_olt_onu')->upsertBatch($rows);
        $db->table('d_olt_onu')->where('device_id', $deviceId)->where('pon', $pon)
            ->whereNotIn('onu', array_column($rows, 'onu'))->delete();
        if ($log) {
            $db->table('d_olt_onu_rx_log')->insertBatch($log);
        }
    }

    /** Buang satu ONU dari snapshot setelah dihapus di OLT. Riwayat Rx-nya habis sendiri sesuai simpanRiwayatHari. */
    public static function hapusOnu(int $deviceId, string $onu): void
    {
        if (self::siap()) {
            \Config\Database::connect()->table('d_olt_onu')->where('device_id', $deviceId)->where('onu', $onu)->delete();
        }
        cache()->delete(self::kunciCache($deviceId, $onu));
    }

    /**
     * Snapshot satu PON dari database.
     *
     * @return array{rows: list<array>, waktu: ?string} waktu = rx_at terlama (paling basi)
     */
    public static function ambilPon(int $deviceId, string $pon): array
    {
        if (! self::siap()) {
            return ['rows' => [], 'waktu' => null];
        }
        $rows = \Config\Database::connect()->table('d_olt_onu')
            ->where('device_id', $deviceId)->where('pon', $pon)->get()->getResultArray();
        usort($rows, static fn ($a, $b) => (int) substr(strrchr($a['onu'], ':'), 1) <=> (int) substr(strrchr($b['onu'], ':'), 1));
        $waktu = $rows ? min(array_column($rows, 'rx_at')) : null;

        return ['rows' => $rows, 'waktu' => $waktu];
    }

    /**
     * Ringkasan per PON untuk dropdown gpon_olt, urut 1/1/1, 1/1/2 ... 1/2/1 ...
     * Daftar port = gabungan interface gpon_olt-x/y/z di Traffic Monitoring (d_device_interface, hasil SNMP,
     * termasuk port tanpa ONU) + PON hasil sinkron (d_olt_onu). Batas mutu sama dengan OltGpon::mutuRx.
     *
     * @return list<array{pon:string, adaData:bool, onu:int, normal:int, lemah:int, sangat:int, kuat:int, na:int, oper:?int}>
     *               adaData = jumlah ONU diketahui (sinkron sudah jalan); oper = 1 up / 2 down (SNMP), null = tidak ada
     */
    public static function ringkasPon(int $deviceId): array
    {
        $db    = \Config\Database::connect();
        $hasil = [];
        $kosong = static fn (string $pon, bool $ada) => [
            'pon' => $pon, 'adaData' => $ada, 'onu' => 0, 'normal' => 0, 'lemah' => 0, 'sangat' => 0, 'kuat' => 0, 'na' => 0, 'oper' => null,
        ];

        if (self::siap()) {
            $rows = $db->query(
                'SELECT pon, COUNT(*) onu,
                    SUM(rx IS NULL) na,
                    SUM(rx >= -8) kuat,
                    SUM(rx < -8 AND rx >= -25) normal,
                    SUM(rx < -25 AND rx >= -28) lemah,
                    SUM(rx < -28) sangat
                 FROM d_olt_onu WHERE device_id = ? GROUP BY pon',
                [$deviceId]
            )->getResultArray();
            foreach ($rows as $r) {
                $hasil[$r['pon']] = [
                    'pon' => $r['pon'], 'adaData' => true, 'onu' => (int) $r['onu'], 'normal' => (int) $r['normal'], 'lemah' => (int) $r['lemah'],
                    'sangat' => (int) $r['sangat'], 'kuat' => (int) $r['kuat'], 'na' => (int) $r['na'], 'oper' => null,
                ];
            }
        }
        $adaSinkron = $hasil !== [];

        // port gpon_olt dari Traffic Monitoring (SNMP IF-MIB), termasuk yang belum ada ONU-nya
        if ($db->tableExists('d_device_interface')) {
            $ports = $db->table('d_device_interface')->select('if_name, oper_status')
                ->where('device_id', $deviceId)->like('if_name', 'gpon_olt-', 'after')->get()->getResultArray();
            foreach ($ports as $p) {
                $pon = substr((string) $p['if_name'], strlen('gpon_olt-'));
                if (! OltGpon::portValid($pon)) {
                    continue;
                }
                $hasil[$pon] ??= $kosong($pon, $adaSinkron); // sinkron sudah jalan & tak ada ONU = 0 ONU
                $hasil[$pon]['oper'] = $p['oper_status'] !== null ? (int) $p['oper_status'] : null;
            }
        }

        $hasil = array_values($hasil);
        usort($hasil, static fn ($a, $b) => strnatcmp($a['pon'], $b['pon']));

        return $hasil;
    }

    // ================= NAMA =================

    private static function kunciCache(int $deviceId, string $onu): string
    {
        return 'nzte_nama_' . $deviceId . '_' . preg_replace('/[^0-9A-Za-z_]/', '_', $onu);
    }

    /**
     * Nama tersimpan beberapa ONU.
     *
     * @param list<string> $onus
     *
     * @return array<string, array{name:string, sn:string, at:int}> at = unix time nama dibaca
     */
    public static function namaUntuk(int $deviceId, array $onus): array
    {
        $hasil = [];
        if (! $onus) {
            return $hasil;
        }
        if (self::siap()) {
            $rows = \Config\Database::connect()->table('d_olt_onu')->select('onu, nama, sn, nama_at')
                ->where('device_id', $deviceId)->whereIn('onu', $onus)->where('nama_at IS NOT NULL', null, false)
                ->get()->getResultArray();
            foreach ($rows as $r) {
                $hasil[$r['onu']] = ['name' => (string) $r['nama'], 'sn' => (string) $r['sn'], 'at' => strtotime($r['nama_at'])];
            }

            return $hasil;
        }
        foreach ($onus as $o) {
            $c = cache(self::kunciCache($deviceId, $o));
            if (is_array($c)) {
                $hasil[$o] = ['name' => (string) ($c['name'] ?? ''), 'sn' => (string) ($c['sn'] ?? ''), 'at' => (int) ($c['at'] ?? time())];
            }
        }

        return $hasil;
    }

    /** @param array<string, array{name:string, sn:string}> $data onu => nama/sn hasil detail-info */
    public static function simpanNama(int $deviceId, array $data): void
    {
        if (! $data) {
            return;
        }
        $kini = time();
        if (self::siap()) {
            // hanya memperbarui ONU yang sudah ada di snapshot (update, bukan upsert): ONU yang baru saja hilang
            // dari PON tidak muncul lagi sebagai baris 'hantu' tanpa Rx.
            $db = \Config\Database::connect();
            foreach ($data as $onu => $d) {
                $db->table('d_olt_onu')->where('device_id', $deviceId)->where('onu', $onu)->update([
                    'nama'    => mb_substr($d['name'], 0, 255),
                    'sn'      => mb_substr($d['sn'], 0, 64),
                    'nama_at' => date('Y-m-d H:i:s', $kini),
                ]);
            }

            return;
        }
        $detik = self::cfg()->namaSegarMenit * 60;
        foreach ($data as $onu => $d) {
            cache()->save(self::kunciCache($deviceId, $onu), $d + ['at' => $kini], $detik);
        }
    }

    /**
     * Baca nama beberapa ONU lewat sesi SSH yang sudah login (detail-info per ONU, berhenti di prompt).
     *
     * @param list<string> $onus
     *
     * @return array<string, array{name:string, sn:string}> hanya yang terbaca
     */
    public static function bacaNama(TerminalSsh $ssh, array $onus, float $batasDetik): array
    {
        $out   = $ssh->shellBanyak(array_map([OltGpon::class, 'cmdDetail'], $onus), $batasDetik);
        $hasil = [];
        foreach ($onus as $i => $o) {
            if (! isset($out[$i])) {
                continue;
            }
            $info = OltGpon::parseDetail($out[$i]);
            if (($info['name'] ?? '') === '' && ($info['sn'] ?? '') === '' && ! preg_match('/detail-info/i', $out[$i])) {
                continue; // output tidak jelas (bukan hasil perintah), jangan disimpan
            }
            $hasil[$o] = ['name' => (string) ($info['name'] ?? ''), 'sn' => (string) ($info['sn'] ?? '')];
        }

        return $hasil;
    }

    // ================= RIWAYAT =================

    /** Rentang grafik riwayat Rx (kode => [label, detik]), tampilan sama dengan Traffic Monitoring */
    public const RENTANG_RIWAYAT = [
        '5m'  => ['5 Menit', 300], // live: dibaca langsung dari OLT tiap +-2 detik (NetmonZte::onuLive)
        '1h'  => ['1 Jam', 3600],
        '6h'  => ['6 Jam', 21600],
        '24h' => ['24 Jam', 86400],
        '7d'  => ['7 Hari', 604800],
        '30d' => ['30 Hari', 2592000],
    ];

    /**
     * Riwayat Rx satu ONU pada rentang $detik: rata-rata per bucket (maks. +-360 titik) agar grafik 30 hari tetap ringan.
     *
     * @return list<array{t:string, rx:?float}>
     */
    public static function riwayat(int $deviceId, string $onu, int $detik): array
    {
        if (! self::siap()) {
            return [];
        }
        $bucket = max(300, (int) ceil($detik / 360));
        $rows   = \Config\Database::connect()->query(
            'SELECT FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / ?) * ?) t, AVG(rx) rx
             FROM d_olt_onu_rx_log
             WHERE device_id = ? AND onu = ? AND created_at >= ?
             GROUP BY 1 ORDER BY 1',
            [$bucket, $bucket, $deviceId, $onu, date('Y-m-d H:i:s', time() - $detik)]
        )->getResultArray();

        return array_map(static fn ($r) => ['t' => (string) $r['t'], 'rx' => $r['rx'] !== null ? round((float) $r['rx'], 2) : null], $rows);
    }

    /** @return array<string, mixed>|null */
    public static function statusSync(int $deviceId): ?array
    {
        if (! self::siap()) {
            return null;
        }

        return \Config\Database::connect()->table('d_olt_sync')->where('device_id', $deviceId)->get()->getRowArray() ?: null;
    }

    // ================= SINKRON (cron) =================

    /**
     * Sinkron semua OLT yang punya akun SSH dan sudah jatuh tempo.
     *
     * @param callable(string):void $tulis pencatat progres (CLI)
     *
     * @return int jumlah OLT yang disinkron
     */
    public static function sinkronSemua(bool $paksa, ?int $hanyaDevice, callable $tulis): int
    {
        if (! self::siap()) {
            throw new RuntimeException('Tabel sinkron belum ada. Jalankan database/d_olt_onu.sql.');
        }
        $db = \Config\Database::connect();
        if (! $db->tableExists('d_olt_ssh')) {
            throw new RuntimeException('Tabel d_olt_ssh belum ada. Jalankan database/d_olt_ssh.sql.');
        }
        $cfg   = self::cfg();
        $batas = microtime(true) + $cfg->batasDetikSync;
        $model = new OltSshModel();
        $n     = 0;

        foreach ((new DeviceMonitoringModel())->orderBy('hostname', 'ASC')->findAll() as $dv) {
            if (! NetmonZte::isOlt($dv) || ($hanyaDevice !== null && (int) $dv['id'] !== $hanyaDevice)) {
                continue;
            }
            $akun = $model->untukDevice((int) $dv['id']);
            if (! $akun) {
                continue;
            }
            $st = self::statusSync((int) $dv['id']);
            // Jarak diukur dari waktu MULAI sinkron sebelumnya (bukan selesai): sinkron makan +-85 detik, jadi bila
            // diukur dari selesai, jadwal tiap 5 menit selalu dianggap belum waktunya dan sinkron jadi tiap 10 menit.
            // Toleransi 60 detik untuk jadwal cron/Task Scheduler yang meleset beberapa detik.
            if (! $paksa && $st && $st['mulai'] && strtotime($st['mulai']) > time() - $cfg->intervalSyncMenit * 60 + 60) {
                $tulis($dv['hostname'] . ': belum waktunya (terakhir mulai ' . $st['mulai'] . ').');
                continue;
            }
            if (microtime(true) > $batas - 15) {
                $tulis('Waktu habis, OLT berikutnya disinkron pada cron selanjutnya.');
                break;
            }
            self::sinkronDevice($dv, $akun, $batas, $tulis);
            $n++;
        }

        // buang riwayat lama
        $db->table('d_olt_onu_rx_log')->where('created_at <', date('Y-m-d H:i:s', time() - $cfg->simpanRiwayatHari * 86400))->delete();

        return $n;
    }

    /** Diagnosa: tampilkan output mentah perintah daftar PON tiap OLT dan PON yang terdeteksi. */
    public static function cekPon(?int $hanyaDevice, callable $tulis): void
    {
        $model = new OltSshModel();
        foreach ((new DeviceMonitoringModel())->findAll() as $dv) {
            if (! NetmonZte::isOlt($dv) || ($hanyaDevice !== null && (int) $dv['id'] !== $hanyaDevice)) {
                continue;
            }
            $akun = $model->untukDevice((int) $dv['id']);
            if (! $akun) {
                continue;
            }
            $ssh = self::login($dv, $akun);
            $out = $ssh->shellBanyak([OltGpon::cmdPorts()], 60.0)[0] ?? '';
            $ssh->tutup();
            $tulis('=== ' . $dv['hostname'] . ' | perintah: ' . OltGpon::cmdPorts() . ' | ' . strlen($out) . ' byte');
            $tulis(mb_substr($out, 0, 3000));
            $tulis('PON terdeteksi: ' . implode(', ', OltGpon::parsePorts($out)));
        }
    }

    /** Sinkron satu OLT: semua PON + nama baru/lama, sebatas $batas (microtime). */
    public static function sinkronDevice(array $dv, array $akun, float $batas, callable $tulis): void
    {
        $db    = \Config\Database::connect();
        $id    = (int) $dv['id'];
        $mulai = microtime(true);
        $db->table('d_olt_sync')->upsert(['device_id' => $id, 'mulai' => date('Y-m-d H:i:s'), 'ok' => 0, 'pesan' => 'Sedang sinkron...']);

        $jPon = $jOnu = $jNama = 0;
        $ok   = true;
        $pesan = '';
        try {
            $ssh = self::login($dv, $akun);

            // 1. daftar PON dari OLT; cadangan: PON yang sudah pernah tersimpan / dibuka
            $ports = OltGpon::parsePorts($ssh->shellBanyak([OltGpon::cmdPorts()], max(5.0, $batas - microtime(true)))[0] ?? '');
            if (! $ports) {
                $ports = array_column($db->table('d_olt_onu')->distinct()->select('pon')->where('device_id', $id)->get()->getResultArray(), 'pon');
                if (! $ports && $akun['pon_default']) {
                    $ports = [$akun['pon_default']];
                }
            }

            // 2. Rx power tiap PON
            foreach ($ports as $pon) {
                if (! OltGpon::portValid($pon) || microtime(true) > $batas - 5) {
                    continue;
                }
                $out    = $ssh->shellBanyak([OltGpon::cmdRxPower($pon)], max(5.0, $batas - microtime(true)))[0] ?? '';
                $parsed = OltGpon::parseRxPower($out);
                self::simpanRx($id, $pon, $parsed, true);
                $jPon++;
                $jOnu += count($parsed);
            }

            // 3. nama ONU baru (belum pernah) dulu, lalu yang lebih tua dari namaSyncMenit
            $perlu = $db->table('d_olt_onu')->select('onu')->where('device_id', $id)
                ->groupStart()->where('nama_at IS NULL', null, false)
                ->orWhere('nama_at <', date('Y-m-d H:i:s', time() - self::cfg()->namaSyncMenit * 60))->groupEnd()
                ->orderBy('nama_at IS NULL', 'DESC', false)->orderBy('nama_at', 'ASC')
                ->get()->getResultArray();
            foreach (array_chunk(array_column($perlu, 'onu'), 50) as $part) {
                $sisa = $batas - microtime(true) - 3;
                if ($sisa < 5) {
                    $pesan = 'Sebagian nama dibaca pada sinkron berikutnya (batas waktu).';
                    break;
                }
                $nama = self::bacaNama($ssh, $part, $sisa);
                self::simpanNama($id, $nama);
                $jNama += count($nama);
            }
            $ssh->tutup();
        } catch (\Throwable $e) {
            $ok    = false;
            $pesan = mb_substr($e->getMessage(), 0, 480);
        }

        $durasi = round(microtime(true) - $mulai, 1);
        $db->table('d_olt_sync')->upsert([
            'device_id'    => $id,
            'selesai'      => date('Y-m-d H:i:s'),
            'ok'           => $ok ? 1 : 0,
            'pesan'        => $pesan !== '' ? $pesan : null,
            'jumlah_pon'   => $jPon,
            'jumlah_onu'   => $jOnu,
            'nama_dibaca'  => $jNama,
            'durasi_detik' => $durasi,
        ]);
        $tulis(sprintf('%s: %s, %d PON, %d ONU, %d nama dibaca, %.1f detik%s',
            $dv['hostname'], $ok ? 'OK' : 'GAGAL', $jPon, $jOnu, $jNama, $durasi, $pesan !== '' ? ' (' . $pesan . ')' : ''));
    }
}
