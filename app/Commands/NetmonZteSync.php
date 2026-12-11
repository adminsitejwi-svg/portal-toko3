<?php

namespace App\Commands;

use App\Libraries\OltSync;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Sinkron otomatis NetMon ZTE dari cron / Task Scheduler (tanpa perlu membuka halaman).
 *
 *   php spark netmonzte:sync              OLT yang sudah jatuh tempo (intervalSyncMenit)
 *   php spark netmonzte:sync --paksa      semua OLT sekarang juga
 *   php spark netmonzte:sync --device 3   hanya device id 3
 *   php spark netmonzte:sync --cek-pon    tampilkan output mentah perintah daftar PON (diagnosa)
 *
 * Contoh cron tiap 5 menit di hosting:
 *   0-59/5 * * * * cd /path/portal-toko3 && php spark netmonzte:sync >/dev/null 2>&1
 * Lokal (Windows): sync-netmon-zte.bat lewat Task Scheduler.
 *
 * Membaca semua PON tiap OLT (Rx power) + nama ONU baru / lama ke tabel d_olt_onu,
 * riwayat Rx ke d_olt_onu_rx_log, status ke d_olt_sync (database/d_olt_onu.sql).
 */
class NetmonZteSync extends BaseCommand
{
    protected $group       = 'NetMon ZTE';
    protected $name        = 'netmonzte:sync';
    protected $description = 'Sinkron ONU & redaman semua OLT ZTE lewat SSH ke database.';
    protected $usage       = 'netmonzte:sync [--paksa] [--device ID]';
    protected $options     = [
        '--paksa'  => 'Sinkron sekarang walau belum jatuh tempo.',
        '--device' => 'Hanya device id tertentu.',
        '--cek-pon' => 'Tampilkan output mentah perintah daftar PON tiap OLT (tanpa menyimpan).',
    ];

    public function run(array $params)
    {
        date_default_timezone_set('Asia/Jakarta');
        set_time_limit(0);

        // cegah dua sinkron berjalan bersamaan (cron berikutnya datang saat yang lama belum selesai)
        $kunci = fopen(WRITEPATH . 'netmonzte-sync.lock', 'c');
        if (! $kunci || ! flock($kunci, LOCK_EX | LOCK_NB)) {
            CLI::write('Sinkron sebelumnya masih berjalan, dilewati.', 'yellow');

            return EXIT_SUCCESS;
        }

        $paksa  = array_key_exists('paksa', $params) || CLI::getOption('paksa') !== null;
        $device = CLI::getOption('device');
        $device = $device !== null && $device !== true && ctype_digit((string) $device) ? (int) $device : null;

        try {
            if (CLI::getOption('cek-pon') !== null) {
                OltSync::cekPon($device, static fn (string $s) => CLI::write($s));

                return EXIT_SUCCESS;
            }
            $n = OltSync::sinkronSemua($paksa, $device, static fn (string $s) => CLI::write($s));
            CLI::write('OLT disinkron: ' . $n, 'green');
        } catch (\Throwable $e) {
            CLI::error($e->getMessage());

            return EXIT_ERROR;
        } finally {
            flock($kunci, LOCK_UN);
            fclose($kunci);
        }

        return EXIT_SUCCESS;
    }
}
