<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'profile_code','name','email','phone','password_hash','gender','dob',
        'profile_for','religion','caste','mother_tongue','marital_status',
        'city','state','country','is_verified','is_premium','is_active','last_login_at',
    ];

    public function findByEmail(string $email)
    {
        return $this->where('email', strtolower($email))->first();
    }

    public function age($dob): int
    {
        if (!$dob) return 0;
        return (int) date_diff(date_create($dob), date_create('today'))->y;
    }
}
