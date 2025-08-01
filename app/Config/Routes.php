<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tentang', 'Home::tentang');
$routes->get('/kontak', 'Home::kontak');
$routes->get('/upload-berita', 'Berita::form');
$routes->post('/upload-berita', 'Berita::save');
$routes->get('/admin', 'Berita::admin');
$routes->get('/admin/acc/(:num)', 'Berita::acc/$1');
$routes->get('berita/(:segment)', 'Berita::detail/$1');

$routes->get('/admin/login', 'AdminLogin::index');
$routes->post('/admin/login', 'AdminLogin::login');
$routes->get('/admin/logout', 'AdminLogin::logout');

// Lindungi route /admin agar hanya bisa diakses jika login
$routes->get('/admin', 'Admin::index', ['filter' => 'auth']);
$routes->get('/admin/acc/(:num)', 'Admin::acc/$1', ['filter' => 'auth']);



