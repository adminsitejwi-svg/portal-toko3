<?php

namespace App\Models;

// Link di dalam Judul / Sub Judul
class LinkGdocModel extends LinkGdocBaseModel
{
    protected $table         = 'd_link_gdoc';
    protected $allowedFields = ['judul_id', 'subjudul_id', 'nama', 'link', 'keterangan', 'gambar'];
}
