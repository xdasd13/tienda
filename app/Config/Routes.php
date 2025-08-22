<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// ===============================
// Rutas: PRODUCTOS (LIBROS)
// ===============================
$routes->get('/productos', 'ProductoController::index');                  
$routes->get('/productos/crear', 'ProductoController::crear');            
$routes->get('/productos/editar/(:num)', 'ProductoController::editar/$1');

$routes->post('/productos/guardar', 'ProductoController::guardar');       
$routes->post('/productos/actualizar', 'ProductoController::actualizar'); 

$routes->get('/productos/borrar/(:num)', 'ProductoController::borrar/$1');
