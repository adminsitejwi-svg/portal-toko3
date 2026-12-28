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
     * "Status Maintenance Report" di Beranda: jumlah report bulan ini (Tanggal Report) per status.
     * Hasil Duplikat adalah tiket yang sama, jadi hanya salinan terakhirnya yang dihitung.
     *
     * @return array<string, int> [status => jumlah], semua status selalu ada
     */
    public function statusBulanIni(): array
    {
        $kini = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta'));

        $b = $this->db->table($this->table . ' t')->select('t.status, COUNT(*) AS jumlah')
            ->where('COALESCE(t.tanggal_report, DATE(t.created_at)) >=', $kini->format('Y-m-01'))
            ->where('COALESCE(t.tanggal_report, DATE(t.created_at)) <=', $kini->format('Y-m-t'));
        if ($this->db->fieldExists('asal_id', $this->table)) {
            $b->where("NOT EXISTS (SELECT 1 FROM {$this->table} s WHERE s.asal_id = t.id)", null, false);
        }

        $jumlah = array_fill_keys(array_keys(self::STATUS), 0);
        foreach ($b->groupBy('t.status')->get()->getResultArray() as $r) {
            $jumlah[$r['status']] = (int) $r['jumlah'];
        }

        return $jumlah;
    }
}
