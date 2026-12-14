<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Landing Page Utama
$routes->get('/', 'Home::index');

// 2. Autentikasi (Login & Logout)
$routes->get('login', 'Auth::index');
$routes->get('auth', 'Auth::index');
$routes->get('auth/login', 'Auth::index');
$routes->post('auth/login_process', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('logout', 'Auth::logout');

// 3. Dashboard Admin
$routes->get('dashboard', 'Dashboard::index');
$routes->post('dashboard/simpan_pengeluaran', 'Dashboard::simpan_pengeluaran');
$routes->get('dashboard/hapus/(:num)', 'Dashboard::hapus/$1');

// 4. Export Laporan (Excel & PDF)
$routes->get('dashboard/export_excel', 'Dashboard::export_excel');
$routes->get('dashboard/export_pdf', 'Dashboard::export_pdf');

// 5. Kelola Item Pengeluaran
$routes->get('pengeluaran', 'Pengeluaran::index');
$routes->post('pengeluaran/simpan', 'Pengeluaran::simpan');
$routes->post('pengeluaran/hapus', 'Pengeluaran::hapus');

// 6. Kelola Data Pesawat Armada
$routes->get('pesawat', 'Pesawat::index');
$routes->post('pesawat/simpan', 'Pesawat::simpan');
$routes->get('pesawat/hapus/(:num)', 'Pesawat::hapus/$1');