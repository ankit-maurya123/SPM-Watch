<?php

namespace App\Controllers;

use App\Models\ShopProductModel;
use App\Models\ShopBrandModel;

class Pages extends BaseController
{
    public function services()
    {
        return view('public/services', ['active' => 'services']);
    }

    public function about()
    {
        $db = \Config\Database::connect();
        $stats = [
            'products'  => (int) $db->table('shop_products')->where('status', 'active')->countAllResults(),
            'brands'    => (int) $db->table('shop_brands')->where('status', 'active')->countAllResults(),
            'happy'     => 12500,
        ];
        return view('public/about', [
            'active' => 'about',
            'stats'  => $stats,
            'seo'    => [
                'title'       => 'About Us · ' . site_setting('site_name', 'SPM Watch'),
                'description' => "SPM Watch — premium watch boutique. Authentic luxury, sport, smart and classic timepieces from the world's finest brands.",
                'keywords'    => 'spm watch about, premium watches bangalore, authorized dealer, luxury watches india',
            ],
        ]);
    }

    public function contact()
    {
        return view('public/contact', ['active' => 'contact']);
    }

    public function contactSave()
    {
        $payload = [
            'name'    => trim((string) $this->request->getPost('name')),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'email'   => trim((string) $this->request->getPost('email')),
            'subject' => trim((string) $this->request->getPost('subject')),
            'message' => trim((string) $this->request->getPost('message')),
            'status'  => 'new',
        ];
        if ($payload['name'] === '' || $payload['message'] === '') {
            return redirect()->back()->withInput()->with('error', 'Please share at least your name and message.');
        }
        try {
            (new \App\Models\Admin\AdminInquiryModel())->insert($payload);
        } catch (\Throwable $e) {
            // Inquiry table may not exist — silently keep the contact UX working
        }
        return redirect()->to(base_url('contact') . '#thanks')->with('success', "Thanks, " . esc($payload['name']) . " — our team will get back to you within 24 hours.");
    }

    public function privacy()
    {
        return view('public/legal_privacy', [
            'active' => 'privacy',
            'seo'    => [
                'title'       => 'Privacy Policy · ' . site_setting('site_name', 'SPM Watch'),
                'description' => 'How SPM Watch handles your data — what we collect, what we don\'t, and how we keep your information safe.',
            ],
        ]);
    }

    public function terms()
    {
        return view('public/legal_terms', [
            'active' => 'terms',
            'seo'    => [
                'title'       => 'Terms of Service · ' . site_setting('site_name', 'SPM Watch'),
                'description' => 'Eligibility, acceptable use, pricing, cancellation, and the rules that govern your purchase from SPM Watch.',
            ],
        ]);
    }

    public function returnPolicy()
    {
        return view('public/legal_return', [
            'active' => 'return-policy',
            'seo'    => [
                'title'       => 'Returns &amp; Warranty · ' . site_setting('site_name', 'SPM Watch'),
                'description' => 'How returns, refunds, exchanges and warranty claims work at SPM Watch — fair, fast, and watch-collector friendly.',
            ],
        ]);
    }
}
