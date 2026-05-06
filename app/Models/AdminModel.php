<?php
namespace App\Models;
use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table         = 'admins';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['name','email','password_hash','role','is_active','last_login_at','created_at'];

    public function findByEmail(string $email)
    {
        return $this->where('email', strtolower($email))->first();
    }
}
