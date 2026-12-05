<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------- Login (tanpa filter) ----------
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// ---------- Semua peran yang sudah login ----------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('profil', 'Profil::index');
    $routes->post('profil/foto', 'Profil::foto');
    $routes->post('profil/kontak', 'Profil::kontak');
    $routes->post('profil/password', 'Profil::password');
});

// ---------- Khusus admin ----------
$routes->group('admin', ['filter' => 'auth:admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    // URL => nama controller
    $modul = ['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'matakuliah' => 'Matakuliah'];

    foreach ($modul as $url => $controller) {
        $routes->get($url, $controller . '::index');
        $routes->get($url . '/tambah', $controller . '::create');
        $routes->post($url . '/simpan', $controller . '::store');
        $routes->get($url . '/edit/(:num)', $controller . '::edit/$1');
        $routes->post($url . '/update/(:num)', $controller . '::update/$1');
        $routes->post($url . '/hapus/(:num)', $controller . '::delete/$1');
    }
});

// ---------- Khusus dosen ----------
$routes->group('dosen', ['filter' => 'auth:dosen', 'namespace' => 'App\Controllers\Dosen'], static function ($routes) {
    $routes->get('nilai', 'Nilai::index');
    $routes->get('nilai/(:num)', 'Nilai::form/$1');
    $routes->post('nilai/(:num)', 'Nilai::simpan/$1');
});

// ---------- Khusus mahasiswa ----------
$routes->group('mahasiswa', ['filter' => 'auth:mahasiswa', 'namespace' => 'App\Controllers\Mahasiswa'], static function ($routes) {
    $routes->get('krs', 'Krs::index');
    $routes->post('krs/ambil', 'Krs::ambil');
    $routes->post('krs/batal/(:num)', 'Krs::batal/$1');
    $routes->get('transkrip', 'Transkrip::index');
});
