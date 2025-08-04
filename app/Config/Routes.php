<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API Routes dla kolejek górskich
$routes->group('api', ['namespace' => 'App\Controllers'], function($routes) {
    // Kolejki górskie
    $routes->post('coasters', 'Coasters::create');
    $routes->get('coasters', 'Coasters::index');
    $routes->get('coasters/(:segment)', 'Coasters::show/$1');
    $routes->put('coasters/(:segment)', 'Coasters::update/$1');
    
    // Wagony
    $routes->post('coasters/(:segment)/wagons', 'Wagons::create/$1');
    $routes->get('coasters/(:segment)/wagons', 'Wagons::index/$1');
    $routes->delete('coasters/(:segment)/wagons/(:segment)', 'Wagons::delete/$1/$2');
});
