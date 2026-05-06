<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminMetaTagModel extends Model
{
    protected $table         = 'admin_meta_tags';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'page_key', 'page_title', 'page_url', 'meta_title', 'meta_description',
        'meta_keywords', 'og_image', 'canonical_url', 'robots', 'status',
    ];

    protected $validationRules = [
        'page_key'   => 'required|max_length[80]|alpha_dash',
        'page_title' => 'required|max_length[200]',
        'page_url'   => 'required|max_length[255]',
        'meta_title' => 'required|max_length[200]',
    ];
}
