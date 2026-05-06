<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopProductModel extends Model
{
    protected $table         = 'shop_products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = [
        'name','slug','brand_slug','category_slug','sku','price','sale_price',
        'short_description','description','image','gallery','stock',
        'is_featured','is_new','status','views','rating','review_count','specs_json',
    ];

    public function gallery(array $row): array
    {
        $g = [];
        if (!empty($row['gallery'])) {
            $tmp = json_decode($row['gallery'], true);
            if (is_array($tmp)) $g = array_values(array_filter($tmp));
        }
        if (!$g && !empty($row['image'])) $g = [$row['image']];
        return $g;
    }

    public function specs(array $row): array
    {
        if (empty($row['specs_json'])) return [];
        $tmp = json_decode($row['specs_json'], true);
        return is_array($tmp) ? $tmp : [];
    }
}
