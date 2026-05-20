<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        // If already logged in, go to admin dashboard
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        $data = [
            'title' => 'Login Admin | SIPAGI',
            'page'  => 'login'
        ];
        return view('pages/login', $data);
    }

    public function process()
{
    $userModel = new UserModel();
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $user = $userModel->where('username', $username)->first();

   if ($user) {
    // Check if the password matches
    if (password_verify($password, $user->password)) {
        $params = [
            'id_user'   => $user->kd_admin, // Use kd_admin here
            'username'  => $user->username,
            'nama_admin'=> $user->nama,     // You can also store the real name
            'logged_in' => TRUE
        ];
        session()->set($params);
        return redirect()->to('/admin/dashboard');;
    } else {
        session()->setFlashdata('error', 'Password salah.');
        return redirect()->to(base_url('login'));
    }
}
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}