<?php

namespace App\Commands;

use App\Libraries\WikiData;
use App\Libraries\WikiSinkron;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Sinkron Wiki NOC dari wiki.jwi.id lewat Task Scheduler / cron. Token di .env, lihat App\Libraries\WikiSinkron.
 *
 *   php spark wiki:sinkron
 *
 * Contoh cron tiap 10 menit di hosting:
 *   0-59/10 * * * * cd /path/portal-toko3 && php spark wiki:sinkron >/dev/null 2>&1
 * Lokal (Windows): sync-wiki.bat / sync-wiki.vbs lewat Task Scheduler.
 */
class WikiSinkronkan extends BaseCommand
{
    protected $group       = 'Wiki NOC';
    protected $name        = 'wiki:sinkron';
    protected $description = 'Ambil isi baru / berubah dari wiki.jwi.id ke Wiki NOC.';

    public function run(array $params)
    {
        date_default_timezone_set('Asia/Jakarta');
        set_time_limit(0);
        if (! WikiData::siap() || ! WikiSinkron::siap()) {
            CLI::error('Tabel belum ada. Jalankan database/d_wiki.sql dulu.');

            return EXIT_ERROR;
        }
        try {
            $h = (new WikiSinkron(new WikiData(0, true), static fn (string $s) => CLI::write($s)))->jalankan();
        } catch (\Throwable $e) {
            CLI::error($e->getMessage());

            return EXIT_ERROR;
        }
        foreach ($h['peringatan'] as $p) {
            CLI::write($p, 'yellow');
        }
        CLI::write("Selesai: {$h['baru']} baru, {$h['ubah']} diperbarui, {$h['hapus']} dihapus, {$h['bentrok']} bentrok.", 'green');

        return EXIT_SUCCESS;
    }
}
