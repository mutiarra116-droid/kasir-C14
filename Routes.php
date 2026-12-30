<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');

$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('produk', 'Produk::index');
    $routes->get('transaksi', 'Transaksi::index');
    $routes->match(['get', 'post'], 'transaksi/create', 'Transaksi::create');
    $routes->get('transaksi/delete/(:num)', 'Transaksi::delete/$1');
});

$routes->group('produk', ['filter' => 'admin'], static function ($routes) {
    $routes->match(['get', 'post'], 'create', 'Produk::create');
    $routes->match(['get', 'post'], 'edit/(:num)', 'Produk::edit/$1');
    $routes->get('delete/(:num)', 'Produk::delete/$1');
});