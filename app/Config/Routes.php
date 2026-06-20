<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Fridges
$routes->get('fridges',                  'Fridges::index');
$routes->get('fridges/new',              'Fridges::new');
$routes->post('fridges/create',          'Fridges::create');
$routes->get('fridges/(:num)/edit',      'Fridges::edit/$1');
$routes->post('fridges/(:num)/update',   'Fridges::update/$1');
$routes->post('fridges/(:num)/deactivate', 'Fridges::deactivate/$1');
$routes->get('fridges/(:num)/status',    'Fridges::statusForm/$1');
$routes->post('fridges/(:num)/status',   'Fridges::updateStatus/$1');
