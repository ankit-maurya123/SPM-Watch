<?php

namespace App\Controllers;

use App\Models\ShopProductModel;
use App\Models\ShopOrderModel;
use App\Models\ShopOrderItemModel;

class Cart extends BaseController
{
    private const SHIPPING_FREE_OVER = 5000; // free shipping above this
    private const SHIPPING_FEE       = 200;

    public function index()
    {
        $cart = $this->getCart();
        return view('public/cart', [
            'active'      => 'cart',
            'cart'        => $cart,
            'subtotal'    => $this->subtotal($cart),
            'shippingFee' => $this->shippingFee($this->subtotal($cart)),
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty       = max(1, (int) $this->request->getPost('qty'));

        $product = (new ShopProductModel())->where('status', 'active')->find($productId);
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }
        if ($product['stock'] < $qty) {
            return redirect()->back()->with('error', 'Not enough stock available.');
        }

        $cart = session()->get('cart') ?? [];
        $key = (string) $productId;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = min($cart[$key]['qty'] + $qty, (int) $product['stock']);
        } else {
            $cart[$key] = [
                'product_id' => (int) $product['id'],
                'name'       => $product['name'],
                'slug'       => $product['slug'],
                'image'      => $product['image'],
                'price'      => (float) ($product['sale_price'] ?: $product['price']),
                'qty'        => $qty,
                'stock'      => (int) $product['stock'],
            ];
        }

        session()->set('cart', $cart);
        return redirect()->to(base_url('cart'))->with('success', 'Added to cart: ' . esc($product['name']));
    }

    public function update()
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty       = max(0, (int) $this->request->getPost('qty'));
        $cart = session()->get('cart') ?? [];
        $key = (string) $productId;

        if (!isset($cart[$key])) return redirect()->to(base_url('cart'));

        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = min($qty, (int) ($cart[$key]['stock'] ?? 999));
        }
        session()->set('cart', $cart);
        return redirect()->to(base_url('cart'));
    }

    public function remove()
    {
        $productId = (int) $this->request->getPost('product_id');
        $cart = session()->get('cart') ?? [];
        unset($cart[(string) $productId]);
        session()->set('cart', $cart);
        return redirect()->to(base_url('cart'))->with('success', 'Removed from cart.');
    }

    public function clear()
    {
        session()->remove('cart');
        return redirect()->to(base_url('cart'));
    }

    public function checkout()
    {
        $cart = $this->getCart();
        if (empty($cart)) {
            return redirect()->to(base_url('cart'))->with('error', 'Your cart is empty.');
        }
        $shopper = session()->get('shopper');
        return view('public/checkout', [
            'active'      => 'cart',
            'cart'        => $cart,
            'subtotal'    => $this->subtotal($cart),
            'shippingFee' => $this->shippingFee($this->subtotal($cart)),
            'shopper'     => $shopper,
        ]);
    }

    public function placeOrder()
    {
        $cart = $this->getCart();
        if (empty($cart)) {
            return redirect()->to(base_url('cart'))->with('error', 'Your cart is empty.');
        }

        $name    = trim((string) $this->request->getPost('customer_name'));
        $email   = trim((string) $this->request->getPost('customer_email'));
        $phone   = trim((string) $this->request->getPost('customer_phone'));
        $address = trim((string) $this->request->getPost('shipping_address'));
        $city    = trim((string) $this->request->getPost('shipping_city'));
        $pincode = trim((string) $this->request->getPost('shipping_pincode'));
        $notes   = trim((string) $this->request->getPost('notes'));

        if ($name === '' || $email === '' || $phone === '' || $address === '') {
            return redirect()->back()->withInput()->with('error', 'Please fill all required fields.');
        }

        $subtotal = $this->subtotal($cart);
        $shipping = $this->shippingFee($subtotal);
        $total    = $subtotal + $shipping;

        $orderNumber = 'SPM-' . date('Ymd') . '-' . strtoupper(substr(md5((string) microtime(true)), 0, 5));

        $shopper = session()->get('shopper');

        $orderId = (new ShopOrderModel())->insert([
            'order_number'      => $orderNumber,
            'user_id'           => $shopper['id'] ?? null,
            'customer_name'     => $name,
            'customer_email'    => $email,
            'customer_phone'    => $phone,
            'shipping_address'  => $address,
            'shipping_city'     => $city,
            'shipping_pincode'  => $pincode,
            'subtotal'          => $subtotal,
            'shipping_fee'      => $shipping,
            'total'             => $total,
            'payment_method'    => 'cod',
            'status'            => 'pending',
            'notes'             => $notes ?: null,
            'created_at'        => date('Y-m-d H:i:s'),
        ], true);

        $itemModel = new ShopOrderItemModel();
        $productModel = new ShopProductModel();
        foreach ($cart as $row) {
            $itemModel->insert([
                'order_id'      => $orderId,
                'product_id'    => $row['product_id'],
                'product_name'  => $row['name'],
                'product_image' => $row['image'],
                'qty'           => $row['qty'],
                'unit_price'    => $row['price'],
                'line_total'    => $row['price'] * $row['qty'],
            ]);
            // Decrement stock
            $productModel->set('stock', 'GREATEST(stock - ' . (int) $row['qty'] . ', 0)', false)
                ->where('id', $row['product_id'])->update();
        }

        session()->remove('cart');

        return redirect()->to(base_url('checkout/success/' . $orderNumber));
    }

    public function success(string $orderNumber)
    {
        $order = (new ShopOrderModel())->where('order_number', $orderNumber)->first();
        if (!$order) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $items = (new ShopOrderItemModel())->where('order_id', $order['id'])->findAll();

        return view('public/order_success', [
            'active' => 'cart',
            'order'  => $order,
            'items'  => $items,
        ]);
    }

    private function getCart(): array
    {
        $cart = session()->get('cart') ?? [];
        // Re-sync with DB to remove deleted products and refresh stock
        if ($cart) {
            $ids = array_map(fn($r) => (int) $r['product_id'], $cart);
            $live = (new ShopProductModel())->whereIn('id', $ids)->findAll();
            $liveBy = [];
            foreach ($live as $p) $liveBy[(int) $p['id']] = $p;
            foreach ($cart as $key => $row) {
                $p = $liveBy[(int) $row['product_id']] ?? null;
                if (!$p || $p['status'] !== 'active') {
                    unset($cart[$key]);
                    continue;
                }
                $cart[$key]['stock'] = (int) $p['stock'];
                $cart[$key]['price'] = (float) ($p['sale_price'] ?: $p['price']);
                if ($cart[$key]['qty'] > $cart[$key]['stock']) {
                    $cart[$key]['qty'] = max(1, $cart[$key]['stock']);
                }
            }
            session()->set('cart', $cart);
        }
        return $cart;
    }

    private function subtotal(array $cart): float
    {
        $sum = 0.0;
        foreach ($cart as $r) $sum += $r['price'] * $r['qty'];
        return $sum;
    }

    private function shippingFee(float $subtotal): float
    {
        if ($subtotal <= 0) return 0;
        return $subtotal >= self::SHIPPING_FREE_OVER ? 0 : self::SHIPPING_FEE;
    }
}
