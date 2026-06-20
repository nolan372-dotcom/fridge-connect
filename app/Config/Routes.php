<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public: status board
$routes->get('/', 'Home::index');

// Shield auth routes (login + logout only — registration disabled)
service('auth')->routes($routes, ['except' => ['register', 'magic-link']]);

// Protected coordinator routes — require active session
$routes->group('', ['filter' => 'session'], static function (RouteCollection $routes): void {

    // Fridges
    $routes->get('fridges',                    'Fridges::index');
    $routes->get('fridges/new',                'Fridges::new');
    $routes->post('fridges/create',            'Fridges::create');
    $routes->get('fridges/(:num)/edit',        'Fridges::edit/$1');
    $routes->post('fridges/(:num)/update',     'Fridges::update/$1');
    $routes->post('fridges/(:num)/deactivate', 'Fridges::deactivate/$1');
    $routes->get('fridges/(:num)/status',      'Fridges::statusForm/$1');
    $routes->post('fridges/(:num)/status',     'Fridges::updateStatus/$1');

    // Volunteers
    $routes->get('volunteers',                 'Volunteers::index');
    $routes->get('volunteers/new',             'Volunteers::new');
    $routes->post('volunteers/create',         'Volunteers::create');
    $routes->get('volunteers/(:num)/edit',     'Volunteers::edit/$1');
    $routes->post('volunteers/(:num)/update',  'Volunteers::update/$1');

    // Tasks
    $routes->get('tasks',                      'Tasks::index');
    $routes->get('tasks/new',                  'Tasks::new');
    $routes->post('tasks/create',              'Tasks::create');
    $routes->get('tasks/(:num)/claim',         'Tasks::claimForm/$1');
    $routes->post('tasks/(:num)/claim',        'Tasks::claim/$1');
    $routes->post('tasks/(:num)/complete',     'Tasks::complete/$1');

    // Pickups
    $routes->get('pickups',                    'Pickups::index');
    $routes->get('pickups/new',                'Pickups::new');
    $routes->post('pickups/create',            'Pickups::create');
    $routes->get('pickups/(:num)/claim',       'Pickups::claimForm/$1');
    $routes->post('pickups/(:num)/claim',      'Pickups::claim/$1');
    $routes->get('pickups/(:num)/deliver',     'Pickups::deliverForm/$1');
    $routes->post('pickups/(:num)/deliver',    'Pickups::deliver/$1');
});
