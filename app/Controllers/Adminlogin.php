<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AdminLogin extends BaseController
{
    public function index()
    {
        return view('admin/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $model = new AdminModel();
        $admin = $model->where('username', $username)->first();

        // Cek langsung password plain text
        if ($admin && $password === $admin['password']) {
            session()->set('admin_logged_in', true);
            return redirect()->to('/admin');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
