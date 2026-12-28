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

    /** Isi Shift Handover (kunci tab) => nama di dropdown "Aktivitas terbaru" (Beranda). */
    public const HANDOVER = [
        'gangguan'    => 'Gangguan',
        'followup'    => 'Follow Up',
        'pengiriman'  => 'Pengiriman',
        'maintenance' => 'Maintenance',
        'catatan'     => 'Catatan',
        'aktivasi'    => 'Aktivasi',
    ];

    /**
     * "Aktivitas terbaru" di Beranda: data Shift Handover terbaru dari kategori yang diminta.
     * Hasil duplikat antar shift adalah data yang sama, jadi hanya salinan terakhirnya yang tampil.
     *
     * @param list<string> $kategori
     * @param int          $batas    jumlah data per kategori & isi handover
     *
     * @return list<array{tab: string, report_id: int, kategori: string, shift: string, judul: string, isi: string, selesai: bool, waktu: string}>
     */
    public function aktivitas(array $kategori, int $batas = 20): array
    {
        $tabel = [
            'gangguan'    => 'd_gangguan',
            'followup'    => 'd_follow_up',
            'pengiriman'  => 'd_pengiriman',
            'maintenance' => 'd_maintenance',
            'catatan'     => 'd_catatan',
            'aktivasi'    => 'd_aktivasi',
        ];
        $tgl = static fn ($v) => $v ? date('d/m/Y', strtotime($v)) : '';

        $out = [];
        foreach ($kategori as $k) {
            foreach ($tabel as $tab => $t) {
                if ($tab === 'pengiriman' && ! self::adaPengiriman($k)) {
                    continue;
                }
                $b = $this->db->table($t . ' t')->select('t.*, r.shift')
                    ->join('d_report r', 'r.id = t.report_id')
                    ->where('r.kategori', $k);
                if ($this->db->fieldExists('asal_id', $t)) {
                    $b->where("NOT EXISTS (SELECT 1 FROM {$t} s WHERE s.asal_id = t.id)", null, false);
                }

                foreach ($b->orderBy('t.created_at', 'DESC')->orderBy('t.id', 'DESC')->limit($batas)->get()->getResultArray() as $r) {
                    [$judul, $isi] = match ($tab) {
                        'gangguan'    => ['Gangguan ' . $r['customer_site'], [$r['gangguan']]],
                        'followup'    => ['Follow up ' . $r['customer_site'], [$r['issue']]],
                        'pengiriman'  => ['Pengiriman ' . $r['device'] . ' ke ' . $r['customer'], [$r['tracking_resi'] ? 'Resi ' . $r['tracking_resi'] : '']],
                        'maintenance' => ['Maintenance ' . $r['site'], ['Jadwal ' . $tgl($r['schedule']), $r['issue']]],
                        'catatan'     => [$r['judul'], [implode('; ', array_map(static fn ($v) => is_scalar($v) ? (string) $v : '', CatatanModel::poin($r['catatan'])))]],
                        'aktivasi'    => ['Aktivasi ' . $r['nama_pelanggan'], [$r['kapasitas_mbps'] . ' Mbps', $tgl($r['tanggal_aktivasi'])]],
                    };
                    $out[] = [
                        'tab'       => $tab,
                        'report_id' => (int) $r['report_id'],
                        'kategori'  => $k,
                        'shift'     => $r['shift'],
                        'judul'     => $judul,
                        'isi'       => implode(' · ', array_filter(array_merge([$r['status'] ?? ''], $isi), static fn ($v) => trim((string) $v) !== '')),
                        'selesai'   => $tab === 'aktivasi' || in_array($r['status'] ?? '', ['Resolved', 'Done', 'Received', 'Installed', 'Closed'], true),
                        'waktu'     => (string) $r['created_at'],
                    ];
                }
            }
        }
        usort($out, static fn ($a, $b) => $b['waktu'] <=> $a['waktu']);

        return $out;
    }

    /** "baru saja", "12 menit yang lalu", "3 jam yang lalu", "2 hari yang lalu"; lebih dari 7 hari: tanggal. */
    public static function waktuLalu(string $waktu): string
    {
        $zona  = new \DateTimeZone('Asia/Jakarta');
        $w     = new \DateTimeImmutable($waktu, $zona);
        $menit = intdiv(max(time() - $w->getTimestamp(), 0), 60);

        return match (true) {
            $menit < 1     => 'baru saja',
            $menit < 60    => $menit . ' menit yang lalu',
            $menit < 1440  => intdiv($menit, 60) . ' jam yang lalu',
            $menit < 11520 => intdiv($menit, 1440) . ' hari yang lalu',
            default        => $w->format('d/m/Y'),
        };
    }
}
