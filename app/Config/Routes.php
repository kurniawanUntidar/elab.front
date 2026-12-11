<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Landing::index');
$routes->match(['GET', 'POST'], '/login', 'Login::index');
$routes->get('/logout', 'Login::logout');

$routes->group('admin', ['filter' => 'role:1'], function($routes) {
    $routes->get('/', 'Home::index'); // Placeholder admin
});

$routes->group('mahasiswa', ['filter' => 'role:2'], function($routes) {
    $routes->get('/', 'Home::index'); // Placeholder mhs
});

$routes->group('laboran', ['filter' => 'role:3'], function($routes) {
    $routes->get('/', 'Home::index'); // Placeholder laboran
});

$routes->group('external', ['filter' => 'role:4'], function($routes) {
    $routes->get('/', 'Home::index'); // Placeholder external
});

$routes->get('dashboard', 'Home::index', ['filter' => 'role']);
