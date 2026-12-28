<?php

namespace App\Controllers;

use App\Models\TokoLawsonModel;

// Data Toko > Lawson (fitur di DataToko & RekapDataMidi)
class Lawson extends DataToko
{
    protected string $modelClass = TokoLawsonModel::class;
    protected string $tabel      = 'd_toko_lawson';
    protected string $route      = 'Lawson';
    protected string $judul      = 'Data Toko Lawson';
    protected ?string $toko      = 'Lawson';
    protected $uploadPath        = 'uploads/toko_lawson/';
}
