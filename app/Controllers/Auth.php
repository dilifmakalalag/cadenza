<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AuthModel;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    protected $authModel;

    public function __construct()
    {
        $this->authModel = new AuthModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return redirect()->to('/login');
    }

    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Login - Admin Cadenza Music',
            'validation' => \Config\Services::validation()
        ];

        return view('login', $data);
    }

    public function processLogin()
    {
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required|min_length[3]',
            'password' => 'required|min_length[3]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan username
        $user = $this->authModel->where('username', $username)->first();

        if ($user) {
            // Verifikasi password (asumsi password disimpan dengan hash)
            if (password_verify($password, $user['password'])) {
                // Set session data
                $sessionData = [
                    'user_id' => $user['id'],
                    'nama' => $user['nama'],
                    'username' => $user['username'],
                    'logged_in' => true
                ];
                session()->set($sessionData);

                return redirect()->to('/dashboard')->with('success', 'Selamat datang ' . $user['nama']);
            }
        }

        // Jika login gagal
        return redirect()->back()->withInput()->with('error', 'Username atau password salah');
    }

    public function logout()
    {
        // Hapus semua data session
        session()->destroy();
        
        // Redirect ke halaman login
        return redirect()->to('/login')->with('success', 'Anda telah logout');
    }
}