<?php

namespace App\Controllers;

use App\Models\ShopProductModel;
use App\Models\ShopBrandModel;

class Home extends BaseController
{
    public function index()
    {
        $productM = new ShopProductModel();

        $featured = $productM->where('status', 'active')
            ->where('is_featured', 1)
            ->orderBy('rating', 'DESC')
            ->orderBy('review_count', 'DESC')
            ->findAll(8);

        $newArrivals = $productM->where('status', 'active')
            ->where('is_new', 1)
            ->orderBy('created_at', 'DESC')
            ->findAll(4);

        $brands = (new ShopBrandModel())->where('status', 'active')->orderBy('sort_order', 'ASC')->findAll();

        // Hero composition — pick 4 featured products for the showcase + thumb switcher
        $heroProducts = $productM->where('status', 'active')
            ->where('is_featured', 1)
            ->orderBy('rating', 'DESC')
            ->orderBy('views', 'DESC')
            ->findAll(4);

        return view('public/home', [
            'active'       => 'home',
            'featured'     => $featured,
            'newArrivals'  => $newArrivals,
            'brands'       => $brands,
            'heroProducts' => $heroProducts,
        ]);
    }
}
