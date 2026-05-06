<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ============ Public site ============
$routes->get('/',                   'Home::index');
$routes->get('about',               'Pages::about');
$routes->get('services',            'Pages::services');
$routes->get('contact',             'Pages::contact');
$routes->post('contact',            'Pages::contactSave');

// Store + product detail
$routes->get('store',               'Store::index');
$routes->get('product/(:segment)',  'Store::product/$1');

// Cart
$routes->get('cart',                'Cart::index');
$routes->post('cart/add',           'Cart::add');
$routes->post('cart/update',        'Cart::update');
$routes->post('cart/remove',        'Cart::remove');
$routes->post('cart/clear',         'Cart::clear');

// Checkout
$routes->get('checkout',            'Cart::checkout');
$routes->post('checkout',           'Cart::placeOrder');
$routes->get('checkout/success/(:segment)', 'Cart::success/$1');

// Auth (shopper)
$routes->get('login',               'Auth::login');
$routes->post('login',              'Auth::loginPost');
$routes->get('register',            'Auth::register');
$routes->post('register',           'Auth::registerPost');
$routes->get('logout',              'Auth::logout');

// Account dashboard
$routes->get('account',             'Account::index');
$routes->get('account/orders',      'Account::orders');
$routes->get('account/orders/(:num)', 'Account::orderShow/$1');
$routes->post('account/profile',    'Account::profileUpdate');

// Legal pages
$routes->get('privacy',             'Pages::privacy');
$routes->get('terms',               'Pages::terms');
$routes->get('return-policy',       'Pages::returnPolicy');

// ============ Admin Panel (e-commerce) ============
$routes->group('admin', static function ($routes) {
    // Public auth
    $routes->get('login',  'Admin::login');
    $routes->post('login', 'Admin::loginPost');
    $routes->get('logout', 'Admin::logout');

    // Authenticated
    $routes->group('', ['filter' => 'adminAuth'], static function ($routes) {
        $routes->get('',          'Admin::dashboard');
        $routes->get('dashboard', 'Admin::dashboard');

        // Products
        $routes->get('products',                 'Admin::products');
        $routes->get('products/create',          'Admin::productForm');
        $routes->post('products/create',         'Admin::productSave');
        $routes->get('products/edit/(:num)',     'Admin::productForm/$1');
        $routes->post('products/edit/(:num)',    'Admin::productSave/$1');
        $routes->post('products/delete/(:num)',  'Admin::productDelete/$1');

        // Orders
        $routes->get('orders',                   'Admin::orders');
        $routes->get('orders/show/(:num)',       'Admin::orderShow/$1');
        $routes->post('orders/status/(:num)',    'Admin::orderStatus/$1');
        $routes->post('orders/delete/(:num)',    'Admin::orderDelete/$1');

        // Brands
        $routes->get('brands',                   'Admin::brands');
        $routes->get('brands/create',            'Admin::brandForm');
        $routes->post('brands/create',           'Admin::brandSave');
        $routes->get('brands/edit/(:num)',       'Admin::brandForm/$1');
        $routes->post('brands/edit/(:num)',      'Admin::brandSave/$1');
        $routes->post('brands/delete/(:num)',    'Admin::brandDelete/$1');

        // Customers
        $routes->get('customers',                'Admin::customers');
        $routes->post('customers/status/(:num)', 'Admin::customerStatus/$1');

        // Settings
        $routes->get('settings',                 'Admin::settings');
        $routes->post('settings',                'Admin::settingsSave');
    });
});
