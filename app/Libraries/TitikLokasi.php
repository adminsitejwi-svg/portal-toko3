<?php

namespace App\Libraries;

/** Membaca titik koordinat [lat, lng] dari teks koordinat atau link Google Maps (termasuk link pendek). */
class TitikLokasi
{
    // Batas wilayah Indonesia, supaya angka yang salah ketik / tertukar tidak ikut tersimpan
    private const LAT = [-11.5, 6.5];
    private const LNG = [94.0, 142.0];

    /** Koordinat yang tertulis di teks: "-6.2001, 106.8166" atau link Maps panjang. Tidak ada -> null. */
    public static function dariTeks(string $teks): ?array
    {
        // !3d..!4d.. = titik tempatnya. "@lat,lng" hanya posisi tengah layar (bisa meleset ratusan meter), jadi diabaikan.
        if (! preg_match('/!3d(-?\d{1,2}\.\d{3,})!4d(\d{2,3}\.\d{3,})/', $teks, $m)) {
            $teks = preg_replace('/@-?\d+\.\d+,-?\d+\.\d+/', '', $teks);
            if (! preg_match('/(?<![\d.])(-?\d{1,2}\.\d{3,})(?:\s*(?:,|%2C)\s*(?:\+|%20)?|\s+)(\d{2,3}\.\d{3,})/i', $teks, $m)) {
                return null;
            }
        }
        $lat = round((float) $m[1], 7);
        $lng = round((float) $m[2], 7);

        return $lat >= self::LAT[0] && $lat <= self::LAT[1] && $lng >= self::LNG[0] && $lng <= self::LNG[1] ? [$lat, $lng] : null;
    }

    /** Isian form: hanya angka "lat, lng". Link atau teks lain -> null. */
    public static function dariAngka(string $teks): ?array
    {
        return preg_match('/^\s*-?\d{1,2}\.\d+(?:\s*,\s*|\s+)\d{2,3}\.\d+\s*$/', $teks) ? self::dariTeks($teks) : null;
    }

    /**
     * Banyak teks sekaligus (import Excel); link pendek dibuka paralel, paling lama $batasDetik.
     *
     * @param array<int|string, string> $daftar
     *
     * @return array<int|string, array|null> kunci sama dengan $daftar
     */
    public static function cariBanyak(array $daftar, int $batasDetik = 25): array
    {
        $hasil = [];
        $link  = []; // url => daftar kunci
        foreach ($daftar as $k => $teks) {
            $hasil[$k] = self::dariTeks($teks);
            // hanya alamat link pendek Google Maps yang boleh dibuka server
            if ($hasil[$k] === null && preg_match('~https://(?:maps\.app\.goo\.gl|goo\.gl/maps)/[A-Za-z0-9_-]+~', $teks, $m)) {
                $link[$m[0]][] = $k;
            }
        }
        if (! $link || ! function_exists('curl_multi_init')) {
            return $hasil;
        }

        $selesai = microtime(true) + $batasDetik;
        $multi   = curl_multi_init();
        curl_multi_setopt($multi, CURLMOPT_MAX_TOTAL_CONNECTIONS, 10);
        $semua = [];
        foreach (array_keys($link) as $url) {
            $c = curl_init($url);
            curl_setopt_array($c, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false, // cukup baca alamat tujuannya
                CURLOPT_CONNECTTIMEOUT => $batasDetik,
                CURLOPT_TIMEOUT        => $batasDetik,
            ]);
            curl_multi_add_handle($multi, $c);
            $semua[$url] = $c;
        }
        do {
            curl_multi_exec($multi, $jalan);
            if ($jalan) {
                curl_multi_select($multi, 0.5);
            }
        } while ($jalan && microtime(true) < $selesai);

        foreach ($semua as $url => $c) {
            $titik = self::dariTeks((string) curl_getinfo($c, CURLINFO_REDIRECT_URL));
            foreach ($link[$url] as $k) {
                $hasil[$k] = $titik;
            }
            curl_multi_remove_handle($multi, $c);
        }
        curl_multi_close($multi);

        return $hasil;
    }
}
