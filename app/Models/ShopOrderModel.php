<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopOrderModel extends Model
{
    protected $table         = 'shop_orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'order_number','user_id','customer_name','customer_email','customer_phone',
        'shipping_address','shipping_city','shipping_pincode',
        'subtotal','shipping_fee','total','payment_method','status','notes','created_at',
    ];
}
