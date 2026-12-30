<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

/**
 * Foto latar kartu Link GDOC. Gambar selalu digambar ulang (GD) sebelum disimpan, jadi isi lain di dalam berkas
 * (skrip, lokasi GPS) tidak ikut. Disimpan di luar folder public dan hanya dikirim lewat LinkGdoc::gambar().
 */
class GambarKartu
{
    private const DIR        = WRITEPATH . 'uploads/link-gdoc/';
    private const MAKS_BYTE  = 10 * 1024 * 1024;
    private const MAKS_PIXEL = 25000000;
    private const LEBAR      = 1200;

    /** Simpan unggahan; mengembalikan nama berkasnya. Pesan RuntimeException aman ditampilkan ke user. */
    public static function simpan(UploadedFile $f): string
    {
        if (! $f->isValid()) {
            throw new RuntimeException(in_array($f->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? 'Foto terlalu besar, maksimal 10 MB.' : 'Foto gagal diunggah, coba lagi.');
        }
        if ($f->getSize() > self::MAKS_BYTE) {
            throw new RuntimeException('Foto terlalu besar, maksimal 10 MB.');
        }
        $info = @getimagesize($f->getTempName());
        $buka = [IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng', IMAGETYPE_WEBP => 'imagecreatefromwebp', IMAGETYPE_GIF => 'imagecreatefromgif'][$info[2] ?? 0] ?? '';
        if ($buka === '' || ! function_exists($buka)) {
            throw new RuntimeException('Foto harus berupa gambar JPG, PNG, WEBP, atau GIF.');
        }
        if ($info[0] * $info[1] > self::MAKS_PIXEL) {
            throw new RuntimeException('Ukuran foto terlalu besar, maksimal 25 megapiksel.');
        }
        $g = @$buka($f->getTempName());
        if (! $g) {
            throw new RuntimeException('Foto rusak atau tidak bisa dibaca.');
        }

        // kanvas putih: bagian transparan menjadi putih
        $lebar  = min(self::LEBAR, $info[0]);
        $tinggi = max(1, (int) round($info[1] * $lebar / $info[0]));
        $hasil  = imagecreatetruecolor($lebar, $tinggi);
        imagefill($hasil, 0, 0, imagecolorallocate($hasil, 255, 255, 255));
        imagecopyresampled($hasil, $g, 0, 0, 0, 0, $lebar, $tinggi, $info[0], $info[1]);

        if (! is_dir(self::DIR)) {
            @mkdir(self::DIR, 0755, true);
        }
        $nama = bin2hex(random_bytes(16)) . '.jpg';
        if (! @imagejpeg($hasil, self::DIR . $nama, 84)) {
            throw new RuntimeException('Foto gagal disimpan di server.');
        }

        return $nama;
    }

    public static function path(?string $nama): ?string
    {
        return preg_match('/^[0-9a-f]{32}\.jpg$/D', (string) $nama) && is_file(self::DIR . $nama) ? self::DIR . $nama : null;
    }

    public static function hapus(?string $nama): void
    {
        if ($p = self::path($nama)) {
            @unlink($p);
        }
    }
}
