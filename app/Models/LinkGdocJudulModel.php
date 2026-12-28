<?php

namespace App\Models;

// Judul Link GDOC; user_id = pemilik, publik = dibuat Administrator
class LinkGdocJudulModel extends LinkGdocBaseModel
{
    protected $table         = 'md_link_gdoc_judul';
    protected $allowedFields = ['user_id', 'publik', 'judul'];
}
