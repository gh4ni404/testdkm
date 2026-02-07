<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Dashboard
$routes->get('/', 'DashboardController::index');

// Pasien Routes
$routes->group('pasien', function($routes) {
    $routes->get('/', 'PasienController::index');
    $routes->get('create', 'PasienController::create');
    $routes->post('store', 'PasienController::store');
    $routes->get('edit/(:segment)', 'PasienController::edit/$1');
    $routes->post('update/(:segment)', 'PasienController::update/$1');
    $routes->get('delete/(:segment)', 'PasienController::delete/$1');
});

// Poli Routes
$routes->group('poli', function($routes) {
    $routes->get('/', 'PoliController::index');
    $routes->get('create', 'PoliController::create');
    $routes->post('store', 'PoliController::store');
    $routes->get('edit/(:segment)', 'PoliController::edit/$1');
    $routes->post('update/(:segment)', 'PoliController::update/$1');
    $routes->get('delete/(:segment)', 'PoliController::delete/$1');
});

// Dokter Routes
$routes->group('dokter', function($routes) {
    $routes->get('/', 'DokterController::index');
    $routes->get('create', 'DokterController::create');
    $routes->post('store', 'DokterController::store');
    $routes->get('edit/(:segment)', 'DokterController::edit/$1');
    $routes->post('update/(:segment)', 'DokterController::update/$1');
    $routes->get('delete/(:segment)', 'DokterController::delete/$1');
});

// Registrasi Routes
$routes->group('registrasi', function($routes) {
    $routes->get('/', 'RegistrasiController::index');
    $routes->get('create', 'RegistrasiController::create');
    $routes->post('store', 'RegistrasiController::store');
    $routes->get('delete/(:segment)', 'RegistrasiController::delete/$1');
});

// Periksa Pasien Routes
$routes->group('periksa', function($routes) {
    $routes->get('/', 'PeriksaController::index');
    $routes->get('statistik', 'PeriksaController::statistik');
    $routes->get('create', 'PeriksaController::create');
    $routes->post('store', 'PeriksaController::store');
    $routes->get('delete/(:segment)', 'PeriksaController::delete/$1');
});

// REST API Routes
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    $routes->resource('pasien', ['controller' => 'PasienController']);
    $routes->get('pasien/statistik-dokter', 'PasienController::statistikDokter');
});

// Test Algoritma
$routes->get('test-algoritma', 'TestAlgoritmaController::index');
