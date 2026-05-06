<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopBrandModel extends Model
{
    protected $table         = 'shop_brands';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['name','slug','logo','description','status','sort_order'];
}
