<?php

namespace App\Controllers;

use App\Models\ShopUserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('shopper')) return redirect()->to(base_url('account'));
        return view('public/auth_login', ['active' => 'login']);
    }

    public function loginPost()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $pass  = (string) $this->request->getPost('password');

        if ($email === '' || $pass === '') {
            return redirect()->back()->withInput()->with('error', 'Email and password are required.');
        }

        $user = (new ShopUserModel())->where('email', $email)->first();
        if (!$user || !password_verify($pass, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }
        if ($user['status'] !== 'active') {
            return redirect()->back()->with('error', 'Your account is not active. Please contact support.');
        }

        session()->set('shopper', [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
        ]);

        return redirect()->to(base_url('account'))->with('success', 'Welcome back, ' . esc(explode(' ', $user['name'])[0]) . '!');
    }

    public function register()
    {
        if (session()->get('shopper')) return redirect()->to(base_url('account'));
        return view('public/auth_register', ['active' => 'login']);
    }

    public function registerPost()
    {
        $name    = trim((string) $this->request->getPost('name'));
        $email   = strtolower(trim((string) $this->request->getPost('email')));
        $phone   = trim((string) $this->request->getPost('phone'));
        $pass    = (string) $this->request->getPost('password');
        $confirm = (string) $this->request->getPost('password_confirm');

        if ($name === '' || $email === '' || $pass === '') {
            return redirect()->back()->withInput()->with('error', 'Name, email and password are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Please enter a valid email address.');
        }
        if (strlen($pass) < 6) {
            return redirect()->back()->withInput()->with('error', 'Password must be at least 6 characters.');
        }
        if ($pass !== $confirm) {
            return redirect()->back()->withInput()->with('error', 'Passwords do not match.');
        }

        $userM = new ShopUserModel();
        if ($userM->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'An account with this email already exists. Try logging in.');
        }

        $userId = $userM->insert([
            'name'          => $name,
            'email'         => $email,
            'phone'         => $phone ?: null,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'status'        => 'active',
        ], true);

        session()->set('shopper', [
            'id'    => (int) $userId,
            'name'  => $name,
            'email' => $email,
        ]);

        return redirect()->to(base_url('account'))->with('success', 'Welcome to SPM Watch, ' . esc(explode(' ', $name)[0]) . '!');
    }

    public function logout()
    {
        session()->remove('shopper');
        return redirect()->to(base_url('/'))->with('success', 'You have been logged out.');
    }
}
