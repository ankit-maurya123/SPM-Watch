<?php

namespace App\Controllers;

use App\Models\Admin\AdminSettingModel;
use App\Models\Admin\AdminUserModel;
use App\Models\ShopProductModel;
use App\Models\ShopBrandModel;
use App\Models\ShopUserModel;
use App\Models\ShopOrderModel;
use App\Models\ShopOrderItemModel;

class Admin extends BaseController
{
    // ============================================================
    // AUTH
    // ============================================================

    public function login()
    {
        if (session()->get('admin_user_id')) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        return view('admin/auth/login');
    }

    public function loginPost()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Email and password are required.');
        }

        $user = (new AdminUserModel())->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid credentials.');
        }

        session()->set([
            'admin_user_id'    => $user['id'],
            'admin_user_name'  => $user['name'],
            'admin_user_email' => $user['email'],
            'admin_user_role'  => $user['role'],
        ]);
        (new AdminUserModel())->touchLogin((int) $user['id']);

        return redirect()->to(base_url('admin/dashboard'))->with('success', 'Welcome back, ' . $user['name'] . '.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('admin/login'))->with('success', 'You have been signed out.');
    }

    // ============================================================
    // DASHBOARD
    // ============================================================

    public function dashboard()
    {
        $productM = new ShopProductModel();
        $orderM   = new ShopOrderModel();
        $userM    = new ShopUserModel();
        $brandM   = new ShopBrandModel();
        $db = \Config\Database::connect();

        $startOfMonth = date('Y-m-01 00:00:00');

        $revenueRow = $db->table('shop_orders')
            ->selectSum('total', 'total_revenue')
            ->where('status !=', 'cancelled')
            ->where('created_at >=', $startOfMonth)
            ->get()->getRowArray();

        $stats = [
            'products'       => $productM->countAllResults(),
            'productsActive' => $productM->where('status', 'active')->countAllResults(),
            'lowStock'       => $productM->where('stock <=', 5)->where('status', 'active')->countAllResults(),
            'orders'         => $orderM->countAllResults(),
            'ordersPending'  => $orderM->where('status', 'pending')->countAllResults(),
            'customers'      => $userM->countAllResults(),
            'brands'         => $brandM->countAllResults(),
            'revenueMonth'   => (float) ($revenueRow['total_revenue'] ?? 0),
        ];

        $recentOrders = $orderM->orderBy('created_at', 'DESC')->findAll(8);
        $lowStockProducts = $productM->where('stock <=', 5)->where('status', 'active')
            ->orderBy('stock', 'ASC')->findAll(5);

        return view('admin/dashboard', [
            'pageTitle'        => 'Dashboard',
            'active'           => 'dashboard',
            'stats'            => $stats,
            'recentOrders'     => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }

    // ============================================================
    // PRODUCTS · CRUD
    // ============================================================

    public function products()
    {
        $q       = trim((string) $this->request->getGet('q'));
        $brand   = (string) $this->request->getGet('brand');
        $status  = (string) $this->request->getGet('status');

        $productM = new ShopProductModel();
        $query = $productM->orderBy('id', 'DESC');
        if ($q !== '')      $query->groupStart()->like('name', $q)->orLike('sku', $q)->orLike('slug', $q)->groupEnd();
        if ($brand !== '')  $query->where('brand_slug', $brand);
        if ($status !== '') $query->where('status', $status);

        $products = $query->findAll();
        $brands = (new ShopBrandModel())->orderBy('sort_order')->findAll();

        return view('admin/products/index', [
            'pageTitle' => 'Products',
            'active'    => 'products',
            'products'  => $products,
            'brands'    => $brands,
            'q'         => $q,
            'brand'     => $brand,
            'status'    => $status,
        ]);
    }

    public function productForm($id = null)
    {
        $productM = new ShopProductModel();
        $product  = null;
        if ($id !== null) {
            $product = $productM->find((int) $id);
            if (!$product) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $brands = (new ShopBrandModel())->orderBy('sort_order')->findAll();
        $categories = ['luxury' => 'Luxury', 'sport' => 'Sport', 'smart' => 'Smart', 'classic' => 'Classic', 'limited' => 'Limited Edition', 'womens' => "Women's"];

        return view('admin/products/form', [
            'pageTitle'  => $product ? 'Edit Product' : 'New Product',
            'active'     => 'products',
            'product'    => $product,
            'brands'     => $brands,
            'categories' => $categories,
            'gallery'    => $product ? $productM->gallery($product) : [],
            'specs'      => $product ? $productM->specs($product) : [],
        ]);
    }

    public function productSave($id = null)
    {
        $productM = new ShopProductModel();

        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') return redirect()->back()->withInput()->with('error', 'Name is required.');

        $slug = trim((string) $this->request->getPost('slug'));
        if ($slug === '') $slug = $this->slugify($name);

        $exists = $productM->where('slug', $slug);
        if ($id) $exists->where('id !=', (int) $id);
        if ($exists->first()) $slug .= '-' . substr(md5((string) microtime(true)), 0, 5);

        $galleryRaw = (string) $this->request->getPost('gallery');
        $galleryArr = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $galleryRaw))));

        $specsRaw = (string) $this->request->getPost('specs');
        $specsArr = [];
        foreach (preg_split('/\r?\n/', $specsRaw) as $line) {
            if (strpos($line, ':') === false) continue;
            [$k, $v] = array_map('trim', explode(':', $line, 2));
            if ($k !== '') $specsArr[$k] = $v;
        }

        $payload = [
            'name'              => $name,
            'slug'              => $slug,
            'brand_slug'        => trim((string) $this->request->getPost('brand_slug')) ?: null,
            'category_slug'     => trim((string) $this->request->getPost('category_slug')) ?: null,
            'sku'               => trim((string) $this->request->getPost('sku')) ?: null,
            'price'             => (float) $this->request->getPost('price'),
            'sale_price'        => $this->request->getPost('sale_price') !== '' ? (float) $this->request->getPost('sale_price') : null,
            'short_description' => trim((string) $this->request->getPost('short_description')) ?: null,
            'description'       => trim((string) $this->request->getPost('description')) ?: null,
            'image'             => trim((string) $this->request->getPost('image')) ?: ($galleryArr[0] ?? null),
            'gallery'           => $galleryArr ? json_encode($galleryArr) : null,
            'specs_json'        => $specsArr ? json_encode($specsArr) : null,
            'stock'             => max(0, (int) $this->request->getPost('stock')),
            'is_featured'       => $this->request->getPost('is_featured') ? 1 : 0,
            'is_new'            => $this->request->getPost('is_new') ? 1 : 0,
            'status'            => $this->request->getPost('status') === 'inactive' ? 'inactive' : 'active',
        ];

        if ($id) {
            $productM->update((int) $id, $payload);
            return redirect()->to(base_url('admin/products'))->with('success', 'Product updated.');
        }

        $productM->insert($payload);
        return redirect()->to(base_url('admin/products'))->with('success', 'Product created.');
    }

    public function productDelete(int $id)
    {
        (new ShopProductModel())->delete($id);
        return redirect()->to(base_url('admin/products'))->with('success', 'Product deleted.');
    }

    // ============================================================
    // ORDERS
    // ============================================================

    public function orders()
    {
        $status = (string) $this->request->getGet('status');
        $q      = trim((string) $this->request->getGet('q'));

        $orderM = new ShopOrderModel();
        $query  = $orderM->orderBy('created_at', 'DESC');
        if ($status !== '') $query->where('status', $status);
        if ($q !== '')      $query->groupStart()->like('order_number', $q)->orLike('customer_name', $q)->orLike('customer_email', $q)->orLike('customer_phone', $q)->groupEnd();

        $orders = $query->findAll();

        $statusCounts = [];
        $db = \Config\Database::connect();
        $rows = $db->table('shop_orders')->select('status, COUNT(*) AS c')->groupBy('status')->get()->getResultArray();
        foreach ($rows as $r) $statusCounts[$r['status']] = (int) $r['c'];

        return view('admin/orders/index', [
            'pageTitle'    => 'Orders',
            'active'       => 'orders',
            'orders'       => $orders,
            'status'       => $status,
            'q'            => $q,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function orderShow(int $id)
    {
        $order = (new ShopOrderModel())->find($id);
        if (!$order) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $items = (new ShopOrderItemModel())->where('order_id', $id)->findAll();

        return view('admin/orders/show', [
            'pageTitle' => 'Order #' . $order['order_number'],
            'active'    => 'orders',
            'order'     => $order,
            'items'     => $items,
        ]);
    }

    public function orderStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        $allowed = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return redirect()->back()->with('error', 'Invalid status.');
        }
        (new ShopOrderModel())->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Order status updated to ' . esc($status) . '.');
    }

    public function orderDelete(int $id)
    {
        (new ShopOrderItemModel())->where('order_id', $id)->delete();
        (new ShopOrderModel())->delete($id);
        return redirect()->to(base_url('admin/orders'))->with('success', 'Order deleted.');
    }

    // ============================================================
    // BRANDS
    // ============================================================

    public function brands()
    {
        $brands = (new ShopBrandModel())->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll();
        $db = \Config\Database::connect();
        $countRows = $db->table('shop_products')->select('brand_slug, COUNT(*) AS c')->groupBy('brand_slug')->get()->getResultArray();
        $countsBySlug = [];
        foreach ($countRows as $r) $countsBySlug[$r['brand_slug']] = (int) $r['c'];
        foreach ($brands as &$b) $b['product_count'] = $countsBySlug[$b['slug']] ?? 0;
        unset($b);

        return view('admin/brands/index', [
            'pageTitle' => 'Brands',
            'active'    => 'brands',
            'brands'    => $brands,
        ]);
    }

    public function brandForm($id = null)
    {
        $brand = null;
        if ($id !== null) {
            $brand = (new ShopBrandModel())->find((int) $id);
            if (!$brand) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('admin/brands/form', [
            'pageTitle' => $brand ? 'Edit Brand' : 'New Brand',
            'active'    => 'brands',
            'brand'     => $brand,
        ]);
    }

    public function brandSave($id = null)
    {
        $brandM = new ShopBrandModel();
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') return redirect()->back()->withInput()->with('error', 'Name is required.');
        $slug = trim((string) $this->request->getPost('slug')) ?: $this->slugify($name);

        $exists = $brandM->where('slug', $slug);
        if ($id) $exists->where('id !=', (int) $id);
        if ($exists->first()) $slug .= '-' . substr(md5((string) microtime(true)), 0, 5);

        $payload = [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'logo'        => trim((string) $this->request->getPost('logo')) ?: null,
            'sort_order'  => (int) $this->request->getPost('sort_order'),
            'status'      => $this->request->getPost('status') === 'inactive' ? 'inactive' : 'active',
        ];
        if ($id) {
            $brandM->update((int) $id, $payload);
            return redirect()->to(base_url('admin/brands'))->with('success', 'Brand updated.');
        }
        $brandM->insert($payload);
        return redirect()->to(base_url('admin/brands'))->with('success', 'Brand created.');
    }

    public function brandDelete(int $id)
    {
        (new ShopBrandModel())->delete($id);
        return redirect()->to(base_url('admin/brands'))->with('success', 'Brand deleted.');
    }

    // ============================================================
    // CUSTOMERS
    // ============================================================

    public function customers()
    {
        $q = trim((string) $this->request->getGet('q'));
        $userM = new ShopUserModel();
        $query = $userM->orderBy('id', 'DESC');
        if ($q !== '') $query->groupStart()->like('name', $q)->orLike('email', $q)->orLike('phone', $q)->groupEnd();
        $customers = $query->findAll();

        $db = \Config\Database::connect();
        $countRows = $db->table('shop_orders')->select('user_id, COUNT(*) AS c, SUM(total) AS t')->where('user_id IS NOT NULL')->groupBy('user_id')->get()->getResultArray();
        $countsByUser = [];
        foreach ($countRows as $r) $countsByUser[(int) $r['user_id']] = ['orders' => (int) $r['c'], 'spent' => (float) $r['t']];
        foreach ($customers as &$c) {
            $c['order_count'] = $countsByUser[(int) $c['id']]['orders'] ?? 0;
            $c['total_spent'] = $countsByUser[(int) $c['id']]['spent'] ?? 0;
        }
        unset($c);

        return view('admin/customers/index', [
            'pageTitle' => 'Customers',
            'active'    => 'customers',
            'customers' => $customers,
            'q'         => $q,
        ]);
    }

    public function customerStatus(int $id)
    {
        $status = $this->request->getPost('status') === 'blocked' ? 'blocked' : 'active';
        (new ShopUserModel())->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Customer status updated.');
    }

    // ============================================================
    // SETTINGS
    // ============================================================

    public function settings()
    {
        $settingsM = new AdminSettingModel();
        $settings = [];
        foreach ($settingsM->findAll() as $row) $settings[$row['setting_key']] = $row['setting_value'];

        return view('admin/settings/index', [
            'pageTitle' => 'Settings',
            'active'    => 'settings',
            'settings'  => $settings,
        ]);
    }

    public function settingsSave()
    {
        $settingsM = new AdminSettingModel();
        $allowed = ['site_name','tagline','phone','whatsapp','email','address','instagram','facebook','twitter','telegram','seo_description','seo_keywords'];
        foreach ($allowed as $k) {
            $val = (string) $this->request->getPost($k);
            $existing = $settingsM->where('setting_key', $k)->first();
            if ($existing) {
                $settingsM->update($existing['id'], ['setting_value' => $val]);
            } else {
                $settingsM->insert(['setting_key' => $k, 'setting_value' => $val, 'type' => 'string', 'group_name' => 'general']);
            }
        }
        return redirect()->to(base_url('admin/settings'))->with('success', 'Settings saved.');
    }

    // ============================================================
    // HELPERS
    // ============================================================

    private function slugify(string $s): string
    {
        $s = strtolower(trim($s));
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim($s, '-');
    }
}
