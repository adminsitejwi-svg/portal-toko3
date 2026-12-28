<?php

namespace App\Models;

use App\Models\BaseModel;

class MaintenanceReportModel extends BaseModel
{
    use StatusBerantaiTrait;

    // Kolom yang ikut disamakan ke data asalnya (hasil duplikat) saat salinannya diubah
    protected array $kolomBerantai = ['status', 'waktu_resolved'];

    protected $table            = 'd_maintenance_report';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'tanggal_report',
        'nama',
        'id_pelanggan',
        'nama_pelanggan',
        'alamat',
        'odp_port',
        'waktu_kendala',
        'maintenance',
        'perpindahan_perangkat',
        'gangguan',
        'kendala',
        'no_tiket',
        'action',
        'status',
        'waktu_resolved',
        'asal_id',
        'created_at'
    ];

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    // Nonaktifkan updated_at
    protected $updatedField  = '';

    /** Pilihan status => class badge di halaman. */
    public const STATUS = [
        'On Progress' => 'badge-service',
        'Monitoring'  => 'badge-due',
        'Pending'     => 'badge-pending',
        'Resolved'    => 'badge-paid',
    ];

    /**
     * "Status Maintenance Report" di Beranda: jumlah report per bulan (Tanggal Report) dan status.
     * Hasil Duplikat adalah report yang sama, jadi hanya salinan terakhirnya yang dihitung.
     *
     * @return array<string, array<string, int>> ['2026-12' => [status => jumlah]], bulan terbaru dulu
     */
    public function statusPerBulan(): array
    {
        $b = $this->db->table($this->table . ' t')
            ->select("DATE_FORMAT(COALESCE(t.tanggal_report, t.created_at), '%Y-%m') AS bulan, t.status, COUNT(*) AS jumlah", false);
        if ($this->db->fieldExists('asal_id', $this->table)) {
            $b->where("NOT EXISTS (SELECT 1 FROM {$this->table} s WHERE s.asal_id = t.id)", null, false);
        }

        $out = [];
        foreach ($b->groupBy('bulan, t.status')->orderBy('bulan', 'DESC')->get()->getResultArray() as $r) {
            $out[(string) $r['bulan']][$r['status']] = (int) $r['jumlah'];
        }

        return $out;
    }
}
