<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopOrderItemModel extends Model
{
    protected $table         = 'shop_order_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['order_id','product_id','product_name','product_image','qty','unit_price','line_total'];
}
