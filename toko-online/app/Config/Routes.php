<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Publik
$routes->get('/', 'Home::index');
$routes->get('alat/(:num)', 'Home::detail/$1');

// Autentikasi
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('daftar', 'Auth::register');
$routes->post('daftar', 'Auth::store');
$routes->get('logout', 'Auth::logout');

// Penyewa (harus login sebagai penyewa)
$routes->group('', ['filter' => 'auth:penyewa'], static function ($routes) {
    $routes->get('keranjang', 'Keranjang::index');
    $routes->post('keranjang/tambah', 'Keranjang::tambah');
    $routes->post('keranjang/ubah', 'Keranjang::ubah');
    $routes->post('keranjang/hapus/(:num)', 'Keranjang::hapus/$1');

    $routes->get('sewa', 'Sewa::riwayat');
    $routes->get('sewa/checkout', 'Sewa::checkout');
    $routes->post('sewa', 'Sewa::store');
    $routes->get('sewa/(:num)', 'Sewa::detail/$1');
    $routes->post('sewa/(:num)/bukti', 'Sewa::bukti/$1');
    $routes->post('sewa/(:num)/batal', 'Sewa::batal/$1');
});

// Admin (harus login sebagai admin)
$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    $routes->get('alat', 'Admin\Alat::index');
    $routes->get('alat/tambah', 'Admin\Alat::create');
    $routes->post('alat', 'Admin\Alat::store');
    $routes->get('alat/(:num)/ubah', 'Admin\Alat::edit/$1');
    $routes->post('alat/(:num)', 'Admin\Alat::update/$1');
    $routes->post('alat/(:num)/hapus', 'Admin\Alat::delete/$1');

    $routes->get('sewa', 'Admin\Sewa::index');
    $routes->get('sewa/(:num)', 'Admin\Sewa::detail/$1');
    $routes->post('sewa/(:num)/status', 'Admin\Sewa::status/$1');
});
