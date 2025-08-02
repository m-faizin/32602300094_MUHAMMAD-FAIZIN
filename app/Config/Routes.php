<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/latihanview', 'HelloWorld::index');
$routes->get('/layout', 'Profil::index');
$routes->get('/profil', 'Profil::profil');
$routes->get('/skill', 'Profil::skill');
$routes->get('/crud', 'Crud::index');
$routes->get('/crud/tambah', 'Crud::tambah');
$routes->post('/crud/tambah', 'Crud::tambah');
$routes->get('/crud/edit', 'Crud::edit');
$routes->get('/crud/edit/(:segment)', 'Crud::edit/$1');
$routes->get('/crud/editan', 'Crud::editan');
$routes->post('/crud/editan', 'Crud::editan');
$routes->get('/crud/hapus/(:segment)', 'Crud::hapus/$1');
