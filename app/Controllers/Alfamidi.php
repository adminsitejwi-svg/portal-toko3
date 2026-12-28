<?php

namespace App\Controllers;

use App\Models\TokoMidiModel;

// Data Toko > Alfamidi (fitur di DataToko & RekapDataMidi)
class Alfamidi extends DataToko
{
    protected string $modelClass = TokoMidiModel::class;
    protected string $tabel      = 'd_toko_midi';
    protected string $route      = 'Alfamidi';
    protected string $judul      = 'Data Toko Alfamidi';
    protected ?string $toko      = 'Midi';
    protected $uploadPath        = 'uploads/toko_midi/';
}
