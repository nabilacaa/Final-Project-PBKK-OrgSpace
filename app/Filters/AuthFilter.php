<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Memastikan user sudah login. Data user dicek ulang ke database di setiap request,
 * sehingga akun yang dihapus/dinonaktifkan langsung keluar dan perubahan role langsung berlaku.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session('user');
        if (! $session) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = (new UserModel())->find($session['id']);
        if (! $user || $user['status'] !== 'aktif') {
            session()->remove('user');

            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif. Hubungi admin.');
        }

        session()->set('user', [
            'id'            => $user['id'],
            'nama'          => $user['nama'],
            'email'         => $user['email'],
            'role'          => $user['role'],
            'departemen_id' => $user['departemen_id'],
        ]);

        if ($arguments && ! in_array($user['role'], $arguments, true)) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
