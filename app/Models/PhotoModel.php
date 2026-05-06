<?php
namespace App\Models;
use CodeIgniter\Model;

class PhotoModel extends Model
{
    protected $table         = 'photos';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['user_id','file_path','is_primary','is_approved','created_at'];

    public function primaryFor(int $userId): ?array
    {
        return $this->where('user_id', $userId)->where('is_primary', 1)->first();
    }
}
