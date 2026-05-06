<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class AdminLocationModel extends Model
{
    protected $table         = 'admin_locations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'slug', 'zone', 'sort_order', 'status'];

    protected $validationRules = [
        'name'   => 'required|max_length[120]',
        'slug'   => 'required|max_length[150]|alpha_dash',
        'zone'   => 'required|in_list[north,south,east,west,central]',
        'status' => 'required|in_list[active,inactive]',
    ];
}
