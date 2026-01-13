<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// PUBLIC ROUTES (tidak perlu filter)
$routes->get('/', 'Home::index');
$routes->get('profile.html', 'Student::index');
$routes->get('/login', 'Auth::login');
$routes->post('/auth/process', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');

$routes->get('/unauthorized', 'Unauthorized::index');
$routes->get('/unauthorized/not-logged-in', 'Unauthorized::notLoggedIn');
$routes->get('/unauthorized/session-expired', 'Unauthorized::sessionExpired');

// PROTECTED ROUTES dengan filter 'auth'
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Dashboard
    $routes->get('/dashboard', 'Admin::index');
    
    // Data Galeri
    $routes->get('/galeri', 'Admin::galeriIndex');
    $routes->get('/galeri/create', 'Admin::galeriCreate');
    $routes->post('/galeri/store', 'Admin::galeriStore');
    $routes->get('/galeri/edit/(:num)', 'Admin::galeriEdit/$1');
    $routes->put('/galeri/update/(:num)', 'Admin::galeriUpdate/$1');
    $routes->delete('/galeri/delete/(:num)', 'Admin::galeriDelete/$1');
    $routes->post('/galeri/toggle-status/(:num)', 'Admin::galeriToggleStatus/$1');
    
    // Data Paket
    $routes->get('/paket', 'Admin::paketIndex');
    $routes->get('/paket/create', 'Admin::paketCreate');
    $routes->post('/paket/store', 'Admin::paketStore');
    $routes->get('/paket/edit/(:num)', 'Admin::paketEdit/$1');
    $routes->put('/paket/update/(:num)', 'Admin::paketUpdate/$1');
    $routes->delete('/paket/delete/(:num)', 'Admin::paketDelete/$1');
    
    // Data Testimoni
    $routes->get('/testimoni', 'Admin::testimoniIndex');
    $routes->get('/testimoni/create', 'Admin::testimoniCreate');
    $routes->post('/testimoni/store', 'Admin::testimoniStore');
    $routes->get('/testimoni/edit/(:num)', 'Admin::testimoniEdit/$1');
    $routes->put('/testimoni/update/(:num)', 'Admin::testimoniUpdate/$1');
    $routes->delete('/testimoni/delete/(:num)', 'Admin::testimoniDelete/$1');
    $routes->post('/testimoni/toggle-status/(:num)', 'Admin::testimoniToggleStatus/$1');
    
    // Data Siswa
    $routes->get('/siswa', 'Admin::siswaIndex');
    $routes->get('/siswa/create', 'Admin::siswaCreate');
    $routes->post('/siswa/store', 'Admin::siswaStore');
    $routes->get('/siswa/edit/(:num)', 'Admin::siswaEdit/$1');
    $routes->put('/siswa/update/(:num)', 'Admin::siswaUpdate/$1');
    $routes->delete('/siswa/delete/(:num)', 'Admin::siswaDelete/$1');
    
    // Data Instruktur
    $routes->get('/instruktur', 'Admin::instrukturIndex');
    $routes->get('/instruktur/create', 'Admin::instrukturCreate');
    $routes->post('/instruktur/store', 'Admin::instrukturStore');
    $routes->get('/instruktur/edit/(:num)', 'Admin::instrukturEdit/$1');
    $routes->put('/instruktur/update/(:num)', 'Admin::instrukturUpdate/$1');
    $routes->delete('/instruktur/delete/(:num)', 'Admin::instrukturDelete/$1');
    
    // Data Nilai
    $routes->get('/nilai', 'Admin::nilaiIndex');
    $routes->get('/nilai/create', 'Admin::nilaiCreate');
    $routes->post('/nilai/store', 'Admin::nilaiStore');
    $routes->get('/nilai/edit/(:num)', 'Admin::nilaiEdit/$1');
    $routes->put('/nilai/update/(:num)', 'Admin::nilaiUpdate/$1');
    $routes->delete('/nilai/delete/(:num)', 'Admin::nilaiDelete/$1');
});