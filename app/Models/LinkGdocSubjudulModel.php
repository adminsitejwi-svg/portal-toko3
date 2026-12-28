<?php

namespace App\Models;

// Sub Judul Link GDOC (bertingkat lewat parent_id)
class LinkGdocSubjudulModel extends LinkGdocBaseModel
{
    protected $table         = 'md_link_gdoc_subjudul';
    protected $allowedFields = ['judul_id', 'parent_id', 'sub_judul'];
}
