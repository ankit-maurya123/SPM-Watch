<?php
namespace App\Models;
use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table         = 'testimonials';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['couple','city','photo','quote','is_active','sort_order','created_at'];
}
