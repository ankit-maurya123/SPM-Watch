<?php

namespace App\Controllers;

use App\Models\ShopProductModel;
use App\Models\ShopBrandModel;

class Store extends BaseController
{
    public function index()
    {
        $productM = new ShopProductModel();

        $brand    = (string) $this->request->getGet('brand');
        $category = (string) $this->request->getGet('category');
        $sort     = (string) $this->request->getGet('sort');
        $perPage  = 12;
        $page     = max(1, (int) $this->request->getGet('page'));

        $q = $productM->where('status', 'active');
        if ($brand)    $q = $q->where('brand_slug', $brand);
        if ($category) $q = $q->where('category_slug', $category);

        $totalRows  = $q->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        switch ($sort) {
            case 'price_asc':  $q->orderBy('COALESCE(sale_price, price)', 'ASC'); break;
            case 'price_desc': $q->orderBy('COALESCE(sale_price, price)', 'DESC'); break;
            case 'rating':     $q->orderBy('rating', 'DESC')->orderBy('review_count', 'DESC'); break;
            case 'newest':     $q->orderBy('is_new', 'DESC')->orderBy('created_at', 'DESC'); break;
            default:           $q->orderBy('is_featured', 'DESC')->orderBy('rating', 'DESC')->orderBy('id', 'DESC');
        }

        $products = $q->findAll($perPage, $offset);

        $brands = (new ShopBrandModel())->where('status', 'active')->orderBy('sort_order', 'ASC')->findAll();
        $categories = [
            'luxury'  => 'Luxury',
            'sport'   => 'Sport',
            'smart'   => 'Smart',
            'classic' => 'Classic',
            'limited' => 'Limited Edition',
            'womens'  => 'Women\'s',
        ];

        return view('public/store', [
            'active'       => 'store',
            'products'     => $products,
            'brands'       => $brands,
            'categories'   => $categories,
            'currentBrand' => $brand,
            'currentCategory' => $category,
            'currentSort'  => $sort,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'totalRows'    => $totalRows,
            'perPage'      => $perPage,
        ]);
    }

    public function product(string $slug)
    {
        $productM = new ShopProductModel();
        $product = $productM->where('slug', $slug)->where('status', 'active')->first();
        if (!$product) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // Increment views
        $productM->set('views', 'views+1', false)->where('id', (int) $product['id'])->update();

        $gallery = $productM->gallery($product);
        $specs   = $productM->specs($product);

        $related = $productM
            ->where('status', 'active')
            ->where('id !=', $product['id'])
            ->groupStart()
                ->where('brand_slug', $product['brand_slug'])
                ->orWhere('category_slug', $product['category_slug'])
            ->groupEnd()
            ->orderBy('rating', 'DESC')
            ->findAll(4);

        $brand = $product['brand_slug']
            ? (new ShopBrandModel())->where('slug', $product['brand_slug'])->first()
            : null;

        $seo = [
            'title'       => esc($product['name']) . ' · SPM Watch',
            'description' => mb_substr(strip_tags($product['short_description'] ?: $product['description'] ?: ''), 0, 160),
            'canonical'   => current_url(),
            'image'       => $product['image'] ?: ($gallery[0] ?? null),
            'og_type'     => 'product',
        ];

        return view('public/product_detail', [
            'active'  => 'store',
            'product' => $product,
            'gallery' => $gallery,
            'specs'   => $specs,
            'related' => $related,
            'brand'   => $brand,
            'seo'     => $seo,
        ]);
    }
}
