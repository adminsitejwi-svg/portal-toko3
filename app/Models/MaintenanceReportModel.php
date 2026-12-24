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
}
