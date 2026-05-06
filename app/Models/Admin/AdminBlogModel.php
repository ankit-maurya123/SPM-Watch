<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminBlogModel extends Model
{
    protected $table         = 'admin_blogs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'slug', 'excerpt', 'content', 'image', 'category',
        'mins_read', 'is_featured', 'status', 'published_at',
    ];

    protected $validationRules = [
        'title'  => 'required|max_length[200]',
        'slug'   => 'required|max_length[220]|alpha_dash',
        'status' => 'required|in_list[draft,published]',
    ];
}
