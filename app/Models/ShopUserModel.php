<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopUserModel extends Model
{
    protected $table         = 'shop_users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = ['name','email','password_hash','phone','address','city','pincode','status'];
}
