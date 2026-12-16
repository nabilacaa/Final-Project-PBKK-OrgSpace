<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Autentikasi
$routes->get('/', static fn () => redirect()->to('/dashboard'));
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

// Semua role (admin, pengurus, anggota)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('profil', 'Profil::index');
    $routes->post('profil', 'Profil::update');
    $routes->post('profil/password', 'Profil::password');

    $routes->get('proker', 'ProgramKerja::index');
    $routes->get('proker/(:num)', 'ProgramKerja::show/$1');

    $routes->get('rapat', 'Rapat::index');
    $routes->get('rapat/(:num)', 'Rapat::show/$1');
    $routes->post('rapat/(:num)/hadir', 'Rapat::isiPresensi/$1');
});

// Admin & pengurus
$routes->group('', ['filter' => 'role:admin,pengurus'], static function ($routes) {
    $routes->get('anggota', 'Anggota::index');

    $routes->get('proker/new', 'ProgramKerja::new');
    $routes->post('proker', 'ProgramKerja::create');
    $routes->get('proker/(:num)/edit', 'ProgramKerja::edit/$1');
    $routes->post('proker/(:num)', 'ProgramKerja::update/$1');
    $routes->post('proker/(:num)/delete', 'ProgramKerja::delete/$1');

    $routes->get('rapat/new', 'Rapat::new');
    $routes->post('rapat', 'Rapat::create');
    $routes->get('rapat/(:num)/edit', 'Rapat::edit/$1');
    $routes->post('rapat/(:num)', 'Rapat::update/$1');
    $routes->post('rapat/(:num)/delete', 'Rapat::delete/$1');
    $routes->post('rapat/(:num)/toggle', 'Rapat::togglePresensi/$1');
    $routes->post('rapat/(:num)/presensi', 'Rapat::simpanPresensi/$1');
    $routes->post('rapat/(:num)/presensi/(:num)/delete', 'Rapat::hapusPresensi/$1/$2');

    $routes->get('anggaran', 'Anggaran::index');
    $routes->get('anggaran/new', 'Anggaran::new');
    $routes->post('anggaran', 'Anggaran::create');
    $routes->get('anggaran/(:num)/edit', 'Anggaran::edit/$1');
    $routes->post('anggaran/(:num)', 'Anggaran::update/$1');
    $routes->post('anggaran/(:num)/delete', 'Anggaran::delete/$1');

    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/pdf', 'Laporan::generate');
    $routes->get('laporan/presensi/(:num)', 'Laporan::presensi/$1');
});

// Khusus admin
$routes->group('', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('anggota/new', 'Anggota::new');
    $routes->post('anggota', 'Anggota::create');
    $routes->get('anggota/(:num)/edit', 'Anggota::edit/$1');
    $routes->post('anggota/(:num)', 'Anggota::update/$1');
    $routes->post('anggota/(:num)/delete', 'Anggota::delete/$1');

    $routes->get('departemen', 'Departemen::index');
    $routes->get('departemen/new', 'Departemen::new');
    $routes->post('departemen', 'Departemen::create');
    $routes->get('departemen/(:num)/edit', 'Departemen::edit/$1');
    $routes->post('departemen/(:num)', 'Departemen::update/$1');
    $routes->post('departemen/(:num)/delete', 'Departemen::delete/$1');
});
