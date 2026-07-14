<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogModel;

class AuthController extends BaseController
{
    public function login()
    {
        // If already logged in, redirect to dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $userModel = new UserModel();
        $logModel = new LogModel();

        $identity = $this->request->getPost('identity');
        $password = $this->request->getPost('password');

        if (empty($identity) || empty($password)) {
            return redirect()->back()->withInput()->with('error', 'Semua kolom wajib diisi.');
        }

        // Find user by email OR NIDN/NIM
        $user = $userModel->where('email', $identity)
                          ->orWhere('nidn_nim', $identity)
                          ->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email/NIDN/NIM tidak terdaftar.');
        }

        // Check if user is active
        if ((int)$user['active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi admin.');
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah.');
        }

        // Set session data
        $sessionData = [
            'id'        => $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'nidn_nim'  => $user['nidn_nim'],
            'role'      => $user['role'],
            'logged_in' => true,
        ];
        $session->set($sessionData);

        // Log login activity
        $logModel->logActivity($user['id'], 'Login', 'User successfully logged into the system.');

        // Redirect based on role
        return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function logout()
    {
        $session = session();
        $logModel = new LogModel();

        if ($session->get('logged_in')) {
            $logModel->logActivity($session->get('id'), 'Logout', 'User logged out from the system.');
        }

        $session->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
