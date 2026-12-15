<?php

namespace App\Models;

// Judul & Sub Judul Device Monitoring per PT (menu NMS JWI Group > Device Monitoring > PT ...).
// Satu tabel untuk semua tingkat: parent_id NULL = Judul, selain itu Sub Judul (kedalaman tidak dibatasi).
class DeviceJudulModel extends BaseModel
{
    protected $table      = 'md_device_judul';
    protected $primaryKey = 'id';

    protected $allowedFields = ['pt', 'parent_id', 'nama'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Halaman PT: slug di URL (DeviceMonitoring/pt/{slug}) => nama. Slug juga disimpan di database.
     * Menambah PT: tambahkan di sini, di sidebar (semua view) & ikonnya di ruang.js (IKON_HALAMAN).
     */
    public const PT = [
        'juragan-wifi-indonesia'         => 'PT Juragan Wifi Indonesia',
        'genezis-mitra-technology'       => 'PT Genezis Mitra Technology',
        'norlec-telekomunikasi-indonesia' => 'PT Norlec Telekomunikasi Indonesia',
    ];

    /** SQL database/d_device_judul.sql sudah dijalankan? */
    public static function siap(): bool
    {
        $db = \Config\Database::connect();

        return $db->tableExists('md_device_judul') && $db->fieldExists('judul_id', 'd_device_monitoring');
    }

    /**
     * Judul + semua sub judul, urut seperti pohon (induk lalu anak-anaknya, urut nama).
     * Tambahan per baris: tingkat (0 = Judul), jalur (nama lengkap "A › B › C"), leluhur (id induk dari atas).
     *
     * @return array<int, array> id => baris
     */
    public function pohon(string $pt): array
    {
        $anak = [];
        foreach ($this->where('pt', $pt)->findAll() as $j) {
            $anak[(int) $j['parent_id']][] = $j;
        }

        foreach ($anak as &$list) {
            usort($list, static fn ($a, $b) => strnatcasecmp($a['nama'], $b['nama']));
        }
        unset($list);

        $hasil   = [];
        $telusur = static function (int $induk, int $tingkat, string $jalur, array $leluhur) use (&$telusur, &$hasil, $anak): void {
            foreach ($anak[$induk] ?? [] as $j) {
                $id         = (int) $j['id'];
                $hasil[$id] = [
                    'id'        => $id,
                    'parent_id' => $j['parent_id'] !== null ? (int) $j['parent_id'] : null,
                    'nama'      => $j['nama'],
                    'tingkat'   => $tingkat,
                    'jalur'     => $jalur . $j['nama'],
                    'leluhur'   => $leluhur,
                    'punyaAnak' => isset($anak[$id]),
                ];
                $telusur($id, $tingkat + 1, $jalur . $j['nama'] . ' › ', array_merge($leluhur, [$id]));
            }
        };
        $telusur(0, 0, '', []);

        return $hasil;
    }

    /** Pohon judul semua PT: slug => hasil pohon(). */
    public function semuaPohon(): array
    {
        $hasil = [];
        foreach (array_keys(self::PT) as $slug) {
            $hasil[$slug] = $this->pohon($slug);
        }

        return $hasil;
    }
}
