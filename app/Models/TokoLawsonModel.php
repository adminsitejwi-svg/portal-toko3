<?php

namespace App\Models;

// Data Toko > Lawson: isian sama dengan Rekap Data Toko, datanya di tabel sendiri (database/d_toko.sql)
class TokoLawsonModel extends RekapDataTokoModel
{
    protected $table = 'd_toko_lawson';

    protected function initialize()
    {
        $this->allowedFields = array_merge($this->allowedFields, ['latitude', 'longitude']);
    }
}
