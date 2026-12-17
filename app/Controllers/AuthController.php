<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\SchoolData;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        $shared = SchoolData::getSharedData();
        return view('auth/login', [
            'title'    => 'Masuk Pengelola - ' . ($shared['settings']['school_name'] ?? 'SMA NEGERI 20 BALIKPAPAN'),
            'settings' => $shared['settings'],
        ]);
    }

    public function attemptLogin()
    {
        // Brute-force / rate limit protection: max 5 attempts per minute per IP
        $throttler = service('throttler');
        $ipKey     = 'login_' . md5((string) $this->request->getIPAddress());
        if ($throttler->check($ipKey, 5, MINUTE) === false) {
            AuditLogger::log('LOGIN_RATE_LIMIT', 'Terlalu banyak percobaan login dari IP ini.');
            return $this->response
                ->setStatusCode(429)
                ->setBody(view('auth/login', [
                    'title'    => 'Terlalu Banyak Percobaan',
                    'settings' => SchoolData::getSharedData()['settings'],
                    'error'    => 'Terlalu banyak percobaan login. Silakan tunggu 1 menit sebelum mencoba kembali.',
                ]));
        }

        $rules = [
            'identity' => 'required|min_length[3]|max_length[120]',
            'password' => 'required|min_length[6]|max_length[128]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username/Email dan kata sandi wajib diisi dengan benar.');
        }

        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->groupStart()
            ->where('username', $identity)
            ->orWhere('email', $identity)
            ->groupEnd()
            ->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            AuditLogger::log('LOGIN_FAILED', 'Gagal login untuk identitas: ' . $identity, null, $identity);
            return redirect()->back()->withInput()->with('error', 'Username/Email atau kata sandi salah.');
        }

        if ((int) $user['is_active'] !== 1) {
            AuditLogger::log('LOGIN_INACTIVE', 'Akun nonaktif mencoba login: ' . $user['username'], (int) $user['id'], $user['username']);
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Administrator.');
        }

        // Prevent session fixation
        session()->regenerate(true);
        session()->set([
            'is_logged_in' => true,
            'user_id'      => (int) $user['id'],
            'username'     => $user['username'],
            'full_name'    => $user['full_name'],
            'email'        => $user['email'],
            'role'         => $user['role'],
        ]);

        $userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        AuditLogger::log('LOGIN_SUCCESS', 'Login berhasil sebagai ' . $user['role'], (int) $user['id'], $user['username']);

        return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $user['full_name'] . '!');
    }

    public function logout()
    {
        if (session()->get('is_logged_in')) {
            AuditLogger::log('LOGOUT', 'Pengguna keluar dari sistem.');
        }
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}
