<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Cek apakah user sudah login
        if (!$session->get('logged_in')) {
            // Cek jika session expired atau tidak ada session sama sekali
            $sessionExpired = $session->has('user_id') && !$session->get('logged_in');
            
            // Jika request AJAX/JSON, kembalikan status 401 JSON
            $accept = $request->getHeaderLine('Accept');
            $isAjax = $request->hasHeader('X-Requested-With') && strtolower($request->getHeaderLine('X-Requested-With')) === 'xmlhttprequest';
            $wantsJson = strpos($accept, 'application/json') !== false;
            
            if ($isAjax || $wantsJson) {
                $response = service('response');
                $response->setStatusCode(401);
                $response->setJSON([
                    'error' => 'Unauthorized',
                    'message' => $sessionExpired ? 'Sesi telah berakhir' : 'Login diperlukan',
                    'redirect' => $sessionExpired ? '/unauthorized/session-expired' : '/unauthorized/not-logged-in'
                ]);
                return $response;
            }
            
            // Redirect ke halaman unauthorized yang sesuai
            if ($sessionExpired) {
                // Session expired - redirect ke halaman session expired
                return redirect()->to('/unauthorized/session-expired');
            } else {
                // Belum login sama sekali - redirect ke halaman not logged in
                return redirect()->to('/unauthorized/not-logged-in');
            }
        }
        
        // Optional: Cek role/permission jika diperlukan
        if (isset($arguments)) {
            $userRole = session()->get('role');
            
            // Jika role tidak diizinkan, redirect ke halaman 403
            if (!in_array($userRole, $arguments)) {
                // Untuk AJAX/JSON request
                $accept = $request->getHeaderLine('Accept');
                $isAjax = $request->hasHeader('X-Requested-With') && strtolower($request->getHeaderLine('X-Requested-With')) === 'xmlhttprequest';
                $wantsJson = strpos($accept, 'application/json') !== false;
                
                if ($isAjax || $wantsJson) {
                    $response = service('response');
                    $response->setStatusCode(403);
                    $response->setJSON([
                        'error' => 'Forbidden',
                        'message' => 'Anda tidak memiliki izin untuk mengakses resource ini'
                    ]);
                    return $response;
                }
                
                // Redirect ke halaman 403 unauthorized
                return redirect()->to('/unauthorized');
            }
        }
        
        // Jika sudah login dan memiliki permission -> lanjut
        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here if needed
    }
}