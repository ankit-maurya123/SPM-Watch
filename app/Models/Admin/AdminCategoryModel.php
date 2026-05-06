<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminCategoryModel extends Model
{
    protected $table         = 'admin_categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'slug', 'description', 'icon', 'color', 'sort_order', 'status'];

    protected $validationRules = [
        'name'   => 'required|max_length[120]',
        'slug'   => 'required|max_length[150]|alpha_dash',
        'status' => 'required|in_list[active,inactive]',
    ];
}
