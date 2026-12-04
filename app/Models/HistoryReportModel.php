<?php

namespace App\Models;

use App\Models\BaseModel;

class HistoryReportModel extends BaseModel
{
    protected $table            = 'd_report';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'tanggal',
        'shift',
        'kategori',
        'pic_shift',
        'jam_mulai',
        'jam_selesai',
        'ringkasan',
        'created_at'
    ];

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    // Nonaktifkan updated_at
    protected $updatedField  = '';

    /** Pilihan kategori laporan. */
    public const KATEGORI = ['NOC Corp Dan Retail', 'NOC Alfa Grup'];

    /**
     * Halaman Daily Report per kategori (dropdown Report NOC > Daily Report di sidebar):
     * slug URL (HistoryReport/<slug>) => kategori.
     */
    public const HALAMAN = [
        'alfa-grup'   => 'NOC Alfa Grup',
        'corp-retail' => 'NOC Corp Dan Retail',
    ];

    /** Alamat halaman Daily Report untuk kategori ini (kategori tidak dikenal -> halaman pertama). */
    public static function urlKategori(?string $kategori): string
    {
        $slug = array_search($kategori, self::HALAMAN, true);

        return site_url('HistoryReport/' . ($slug !== false ? $slug : array_key_first(self::HALAMAN)));
    }

    /** Kategori tanpa data Pengiriman (card, tab Shift Handover & teks copy tidak menampilkannya). */
    public const TANPA_PENGIRIMAN = ['NOC Corp Dan Retail'];

    public static function adaPengiriman(?string $kategori): bool
    {
        return ! in_array($kategori, self::TANPA_PENGIRIMAN, true);
    }

    /** Kategori yang Shift Handover-nya punya checkbox Pilih Semua + Hapus Terpilih. */
    public const HAPUS_TERPILIH = ['NOC Corp Dan Retail', 'NOC Alfa Grup'];

    public static function bisaHapusTerpilih(?string $kategori): bool
    {
        return in_array($kategori, self::HAPUS_TERPILIH, true);
    }

    /** Shift laporan => nomor shift di tabel jadwal_noc (Jadwal NOC). */
    public const SHIFT = [
        'Pagi'  => 1,
        'Siang' => 2,
        'Malam' => 3,
    ];
}
