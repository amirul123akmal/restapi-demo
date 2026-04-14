<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('token', 'UsageController::index');
$routes->post('token', 'UsageController::store');
$routes->get('trail', 'UsageController::trail');

// API routes — protected by AuthFilter
$routes->group('api', ['filter' => 'authfilter'], function ($routes) {
    $routes->get('electric-usage',          'ElectricUsageController::index');
    $routes->get('electric-usage/(:num)',   'ElectricUsageController::show/$1');
    $routes->post('electric-usage',         'ElectricUsageController::store');
    $routes->put('electric-usage/(:num)',   'ElectricUsageController::update/$1');
    $routes->delete('electric-usage/(:num)','ElectricUsageController::destroy/$1');
});
