<?php

namespace App\Models;

// Data Toko > Alfamidi: isian sama dengan Rekap Data Toko, datanya di tabel sendiri (database/d_toko.sql)
class TokoMidiModel extends RekapDataTokoModel
{
    protected $table = 'd_toko_midi';

    protected function initialize()
    {
        $this->allowedFields = array_merge($this->allowedFields, ['latitude', 'longitude']);
    }
}
