<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('is_logged_in') || ! $session->get('user_id')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman pengelola.');
        }

        // Verify user still exists and is active in DB
        $user = (new UserModel())->find($session->get('user_id'));
        if (! $user || (int) $user['is_active'] !== 1) {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif atau telah dihapus.');
        }

        // Keep session role synced with DB in case admin changed it
        if ($session->get('role') !== $user['role']) {
            $session->set('role', $user['role']);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
