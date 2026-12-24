<?php

namespace App\Commands;

use App\Libraries\WikiData;
use App\Libraries\WikiImpor;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Impor banyak ZIP BookStack sekaligus ke Wiki NOC (tanpa batas ukuran upload browser).
 *
 *   php spark wiki:impor C:\folder-zip --user 1
 */
class WikiImporZip extends BaseCommand
{
    protected $group       = 'Wiki NOC';
    protected $name        = 'wiki:impor';
    protected $description = 'Impor semua file ZIP (ekspor BookStack / Wiki NOC) dari sebuah folder.';
    protected $usage       = 'wiki:impor <folder> --user <id akun pemilik>';
    protected $arguments   = ['folder' => 'Folder berisi file .zip buku'];
    protected $options     = ['--user' => 'ID akun portal yang jadi pemilik isi.'];

    public function run(array $params)
    {
        date_default_timezone_set('Asia/Jakarta');
        $folder = rtrim((string) ($params[0] ?? ''), '/\\');
        $user   = (int) ($params['user'] ?? CLI::getOption('user'));
        if ($folder === '' || ! is_dir($folder) || ! $user) {
            CLI::error('Pakai: php spark ' . $this->usage);

            return EXIT_ERROR;
        }
        if (! WikiData::siap()) {
            CLI::error('Jalankan database/d_wiki.sql dulu.');

            return EXIT_ERROR;
        }
        foreach (glob($folder . '/*.zip') as $f) {
            try {
                $im   = new WikiImpor(new WikiData($user, true));
                $item = $im->jalankan($f);
                CLI::write(basename($f) . ' -> ' . $item['judul'] . ' (' . $im->jumlah . ' halaman)', 'green');
                foreach ($im->peringatan as $p) {
                    CLI::write('  ! ' . $p, 'yellow');
                }
            } catch (\Throwable $e) {
                CLI::error(basename($f) . ': ' . $e->getMessage());
            }
        }

        return EXIT_SUCCESS;
    }
}
