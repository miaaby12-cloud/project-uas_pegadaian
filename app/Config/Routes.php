<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Auth Routes
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

// Semua peran yang sudah login (admin, kasir, owner)
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('nasabah', 'Nasabah::index');
    $routes->get('nasabah/create', 'Nasabah::create');
    $routes->post('nasabah/store', 'Nasabah::store');
    $routes->get('nasabah/edit/(:num)', 'Nasabah::edit/$1');
    $routes->post('nasabah/update/(:num)', 'Nasabah::update/$1');
    $routes->post('nasabah/delete/(:num)', 'Nasabah::delete/$1');

    $routes->get('gadai', 'Gadai::index');
    $routes->get('gadai/create', 'Gadai::create');
    $routes->post('gadai/store', 'Gadai::store');
    $routes->get('gadai/detail/(:num)', 'Gadai::detail/$1');
    $routes->get('gadai/cetak/(:num)', 'Gadai::cetak/$1');
    $routes->post('gadai/perpanjang/(:num)', 'Gadai::perpanjang/$1');
    $routes->post('gadai/tebus/(:num)', 'Gadai::tebus/$1');
    $routes->get('gadai/kwitansi/(:num)', 'Gadai::kwitansi/$1');

    // Hanya admin dan owner
    $routes->group('', ['filter' => 'auth:admin|owner'], static function ($routes) {

        $routes->post('gadai/delete/(:num)', 'Gadai::delete/$1');

        $routes->get('lelang', 'Lelang::index');
        $routes->get('lelang/create/(:num)', 'Lelang::create/$1');
        $routes->post('lelang/store/(:num)', 'Lelang::store/$1');

        $routes->get('kategori', 'Kategori::index');
        $routes->get('kategori/create', 'Kategori::create');
        $routes->post('kategori/store', 'Kategori::store');
        $routes->get('kategori/edit/(:num)', 'Kategori::edit/$1');
        $routes->post('kategori/update/(:num)', 'Kategori::update/$1');
        $routes->post('kategori/delete/(:num)', 'Kategori::delete/$1');

        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/edit/(:num)', 'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->post('users/delete/(:num)', 'Users::delete/$1');

        $routes->get('laporan', 'Laporan::index');
        $routes->get('laporan/export', 'Laporan::exportExcel');
    });
});
