<?php

// Grup rute untuk area admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    // Dashboard
    $routes->get('/', 'DashboardAdmin::index');
    $routes->get('dashboard', 'DashboardAdmin::index'); 

    // Kegiatan
    $routes->get('kegiatan', 'DashboardAdmin::kegiatanIndex'); 
    $routes->get('kegiatan/create', 'DashboardAdmin::createKegiatan');
    $routes->post('kegiatan/save', 'DashboardAdmin::saveKegiatan');
    $routes->get('kegiatan/edit/(:num)', 'DashboardAdmin::editKegiatan/$1');
    $routes->put('kegiatan/update/(:num)', 'DashboardAdmin::updateKegiatan/$1'); 
    $routes->get('kegiatan/hapus/(:num)', 'DashboardAdmin::hapusKegiatan/$1'); 
    $routes->delete('kegiatan/delete/(:num)', 'DashboardAdmin::deleteKegiatan/$1'); 

    // Dokumentasi
    $routes->get('dokumentasi', 'DashboardAdmin::dokumentasiIndex');
    $routes->get('dokumentasi/upload', 'DashboardAdmin::uploadDokumentasiForm'); 
    $routes->post('dokumentasi/upload_process', 'DashboardAdmin::uploadDokumentasiProcess'); 

    // --- Rute Pendaftaran Relawan (TAMBAHKAN INI) ---
    $routes->put('relawan/approve/(:num)', 'DashboardAdmin::approveRelawan/$1');
    $routes->put('relawan/reject/(:num)', 'DashboardAdmin::rejectRelawan/$1');

    // --- Rute BARU untuk Edit dan Update Dokumentasi ---
    $routes->get('dokumentasi/edit/(:num)', 'DashboardAdmin::editDokumentasi/$1'); // Menampilkan form edit
    $routes->put('dokumentasi/update/(:num)', 'DashboardAdmin::updateDokumentasi/$1'); // Memproses update (menggunakan PUT)
    $routes->delete('dokumentasi/delete/(:num)', 'DashboardAdmin::deleteDokumentasi/$1'); // Memproses hapus (menggunakan DELETE)

    // Donasi
    $routes->put('donasi/update_status/(:num)', 'DashboardAdmin::updateStatus/$1');
    $routes->get('donasi', 'DashboardAdmin::donasiIndex');
    $routes->post('donasi/update_status/(:num)', 'DashboardAdmin::updateStatus/$1');

    // Pengguna
    $routes->get('users', 'DashboardAdmin::penggunaIndex');
    $routes->get('users/create', 'DashboardAdmin::createPengguna'); 

    // Login & Logout Admin
    $routes->get('login', 'DashboardAdmin::loginForm');
    $routes->post('login', 'DashboardAdmin::login');
    $routes->get('logout', 'DashboardAdmin::logout');

    // Profil Admin
    $routes->get('profile', 'DashboardAdmin::profileIndex');
    $routes->get('profile/edit', 'DashboardAdmin::editProfile'); 
    $routes->post('profile/update', 'DashboardAdmin::updateProfile'); 
    $routes->get('profile/change-password', 'DashboardAdmin::changePasswordForm'); 
    $routes->post('profile/change-password-process', 'DashboardAdmin::changePasswordProcess');
});

// Rute untuk halaman utama (user biasa)
$routes->get('/', 'Home::index'); // Jangan dihapus bop

// Kegiatan user (non-admin)
$routes->get('kegiatan-lainnya', 'Kegiatan::index');
$routes->get('kegiatan/(:segment)', 'Kegiatan::detail/$1');

// Autentikasi user
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::processLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::processRegister');
$routes->get('logout', 'Auth::logout');

// Dashboard user (butuh login)
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth_filter']);

// Donasi user
$routes->get('donasi', 'Donasi::index', ['filter' => 'auth_filter']);
$routes->post('donasi/submit', 'Donasi::submit'); 

// Relawan user
$routes->get('relawan', 'Relawan::index', ['filter' => 'auth_filter']);
$routes->get('relawan/(:segment)', 'Relawan::index/$1', ['filter' => 'auth_filter']);
$routes->post('relawan/submit', 'Relawan::submit');