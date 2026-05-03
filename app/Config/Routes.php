<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ROUTE TAMU (GUEST) - Halaman Login
$routes->get('login', 'AuthController::index');
$routes->post('loginProcess', 'AuthController::loginProcess');

// ROUTE ADMIN (LOGIN REQUIRED) - Soal 01 & 02
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Home::index');
    $routes->get('tentang', 'Tentang::index');
    $routes->get('layanan', 'Layanan::index');
    $routes->get('logout', 'AuthController::logout');
});