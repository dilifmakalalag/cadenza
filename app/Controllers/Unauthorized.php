<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Unauthorized extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Akses Ditolak - Cadenza Music',
            'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini.',
            'code' => 403
        ];

        // Set HTTP status code
        $this->response->setStatusCode(403);
        
        return view('errors/unauthorized', $data);
    }
    
    public function notLoggedIn()
    {
        $data = [
            'title' => 'Login Diperlukan - Cadenza Music',
            'message' => 'Anda harus login terlebih dahulu untuk mengakses halaman ini.',
            'code' => 401,
            'showLoginButton' => true
        ];

        // Set HTTP status code
        $this->response->setStatusCode(401);
        
        return view('errors/unauthorized', $data);
    }
    
    public function sessionExpired()
    {
        $data = [
            'title' => 'Sesi Berakhir - Cadenza Music',
            'message' => 'Sesi login Anda telah berakhir. Silakan login kembali.',
            'code' => 401,
            'showLoginButton' => true
        ];

        // Set HTTP status code
        $this->response->setStatusCode(401);
        
        return view('errors/unauthorized', $data);
    }
}