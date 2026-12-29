<?php

namespace App\Models;

/** Kolom buatan pengguna di satu sheet Akses Perangkat (tabel d_akses_kolom). Isinya di d_akses_perangkat.tambahan. */
class AksesKolomModel extends BaseModel
{
    protected $table         = 'd_akses_kolom';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['jenis', 'nama'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Nama kolom di halaman dan di d_akses_perangkat.tambahan */
    public static function kunci($id): string
    {
        return 'k' . $id;
    }
}
