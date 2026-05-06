<?php
namespace App\Models;
use CodeIgniter\Model;

class PlanModel extends Model
{
    protected $table         = 'plans';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['name','price','duration_days','features','is_popular','is_active','sort_order','created_at'];
}
