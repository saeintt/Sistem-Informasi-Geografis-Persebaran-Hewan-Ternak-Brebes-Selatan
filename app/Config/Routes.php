<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===== PUBLIC =====
$routes->get('/', 'Home::index');

// ===== AUTH =====
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::proses');
$routes->get('/logout', 'Auth::logout');

// ===== ADMIN DASHBOARD =====
$routes->get('/admin', 'Admin\Dashboard::index');

// ===== API =====
$routes->get('/api/geojson','Api::geojson');
$routes->get('/api/populasi', 'Api::populasi');
$routes->get('import-geojson', 'ImportGeoJSON::index');


// ===== POPULASI (CRUD) =====
$routes->get('/populasi', 'Admin\Populasi::index');
$routes->post('/populasi/store', 'Admin\Populasi::store');
$routes->post('/populasi/update/(:num)', 'Admin\Populasi::update/$1');
$routes->get('/populasi/delete/(:num)', 'Admin\Populasi::delete/$1');

// ===== KECAMATAN CRUD =====
$routes->get('/kecamatan', 'Admin\Kecamatan::index');
$routes->post('/kecamatan/store', 'Admin\Kecamatan::store');
$routes->post('/kecamatan/update/(:num)', 'Admin\Kecamatan::update/$1');
$routes->get('/kecamatan/delete/(:num)', 'Admin\Kecamatan::delete/$1');