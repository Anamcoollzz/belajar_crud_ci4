<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->resource('students');
$routes->post('students/create', 'Students::create');
$routes->post('students/update/(:num)', 'Students::update/$1');
