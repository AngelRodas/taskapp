<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Configuración base
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// Rutas principales
$routes->get('/', 'Home::index');         
$routes->get('home', 'Home::index');      
$routes->get('home/index', 'Home::index');

// Rutas para Tasks
$routes->get('tasks', 'Tasks::index');
$routes->get('tasks/index', 'Tasks::index');
$routes->get('migrate', 'Migrate::index');
$routes->get('tasks/show/(:num)', 'Tasks::show/$1');
$routes->get('tasks/new', 'Tasks::new');
$routes->post('tasks/create', 'Tasks::create');
$routes->get('tasks/edit/(:num)', 'Tasks::edit/$1');
$routes->post('tasks/update/(:num)', 'Tasks::update/$1');






