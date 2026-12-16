<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('user')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt()
    {
        $rules = [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email'],
            'password' => ['label' => 'Password', 'rules' => 'required|min_length[6]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors();
        }

        // Batasi percobaan login: maksimal 5 kali per menit untuk tiap kombinasi IP + email
        $key = 'login-' . md5($this->request->getIPAddress() . '|' . strtolower((string) $this->request->getPost('email')));
        if (service('throttler')->check($key, 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.');
        }

        $user = (new UserModel())->where('email', strtolower((string) $this->request->getPost('email')))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if ($user['status'] !== 'aktif') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang nonaktif. Hubungi admin.');
        }

        session()->regenerate();
        session()->set('user', [
            'id'            => $user['id'],
            'nama'          => $user['nama'],
            'email'         => $user['email'],
            'role'          => $user['role'],
            'departemen_id' => $user['departemen_id'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        session()->remove('user');
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
