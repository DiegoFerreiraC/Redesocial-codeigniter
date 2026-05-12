<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Página inicial
$routes->get('/', 'AuthController::loginForm');

// LOGIN
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');

// CADASTRO
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');

// LOGOUT
$routes->get('logout', 'AuthController::logout');


// ROTAS PROTEGIDAS
$routes->group('', ['filter' => 'auth'], function($routes) {

    $routes->get('feed', 'FeedController::index');

    $routes->get('perfil', 'ProfileController::index');

    $routes->get('dashboard', 'DashboardController::index');

    $routes->get('post/create', 'PostController::create');

    $routes->get('post/edit/(:num)', 'PostController::edit/$1');
});