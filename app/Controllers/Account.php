<?php

namespace App\Controllers;

use App\Models\ShopUserModel;
use App\Models\ShopOrderModel;
use App\Models\ShopOrderItemModel;

class Account extends BaseController
{
    private function requireLogin()
    {
        $shopper = session()->get('shopper');
        if (!$shopper) {
            session()->setFlashdata('error', 'Please login to continue.');
            return redirect()->to(base_url('login'));
        }
        return null;
    }

    public function index()
    {
        if ($r = $this->requireLogin()) return $r;
        $shopper = session()->get('shopper');
        $user = (new ShopUserModel())->find($shopper['id']);
        if (!$user) { session()->remove('shopper'); return redirect()->to(base_url('login')); }

        $recentOrders = (new ShopOrderModel())
            ->where('user_id', $user['id'])
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        return view('public/account_dashboard', [
            'active'       => 'account',
            'user'         => $user,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function orders()
    {
        if ($r = $this->requireLogin()) return $r;
        $shopper = session()->get('shopper');
        $orders = (new ShopOrderModel())
            ->where('user_id', $shopper['id'])
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('public/account_orders', [
            'active' => 'account',
            'orders' => $orders,
        ]);
    }

    public function orderShow(int $id)
    {
        if ($r = $this->requireLogin()) return $r;
        $shopper = session()->get('shopper');
        $order = (new ShopOrderModel())
            ->where('id', $id)
            ->where('user_id', $shopper['id'])
            ->first();
        if (!$order) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $items = (new ShopOrderItemModel())->where('order_id', $order['id'])->findAll();

        return view('public/account_order_detail', [
            'active' => 'account',
            'order'  => $order,
            'items'  => $items,
        ]);
    }

    public function profileUpdate()
    {
        if ($r = $this->requireLogin()) return $r;
        $shopper = session()->get('shopper');

        $name    = trim((string) $this->request->getPost('name'));
        $phone   = trim((string) $this->request->getPost('phone'));
        $address = trim((string) $this->request->getPost('address'));
        $city    = trim((string) $this->request->getPost('city'));
        $pincode = trim((string) $this->request->getPost('pincode'));

        if ($name === '') {
            return redirect()->back()->with('error', 'Name is required.');
        }

        (new ShopUserModel())->update($shopper['id'], [
            'name'    => $name,
            'phone'   => $phone ?: null,
            'address' => $address ?: null,
            'city'    => $city ?: null,
            'pincode' => $pincode ?: null,
        ]);

        // Refresh session name
        $shopper['name'] = $name;
        session()->set('shopper', $shopper);

        return redirect()->to(base_url('account'))->with('success', 'Profile updated.');
    }
}
