<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/profile', 'ProfileController::index');
    $routes->post('/profile/update-password', 'ProfileController::updatePassword');

    $routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('dashboard', function () {
            return '<h1>Ini Dashboard Admin</h1><a href="/logout">Logout</a><br><a href="/admin/users">Manajemen User</a>';
        });

        $routes->get('users', 'Admin\UserController::index');
        $routes->get('users/create', 'Admin\UserController::create');
        $routes->post('users/store', 'Admin\UserController::store');
        $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1');
        $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
        $routes->get('users/delete/(:num)', 'Admin\UserController::delete/$1');
    });


    $routes->group('approval', ['filter' => 'role:admin,approval'], function ($routes) {
        $routes->get('dashboard', 'ApprovalController::index');
        $routes->post('approve/(:num)', 'ApprovalController::approve/$1');
        $routes->post('reject/(:num)', 'ApprovalController::reject/$1');
    });

    $routes->group('unit', ['filter' => 'role:admin,unit'], function ($routes) {
        $routes->get('dashboard', 'UnitController::index');
        $routes->get('harga/new', 'UnitController::create');
        $routes->post('harga/store', 'UnitController::store');
    });
});

$routes->get('/', function () {
    return redirect()->to('/login');
});
