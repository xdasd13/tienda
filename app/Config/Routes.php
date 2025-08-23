<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// ===============================
// Rutas: PRODUCTOS 
// ===============================
$routes->get('/productos', 'ProductoController::index');                  
$routes->get('/productos/crear', 'ProductoController::crear');            
$routes->get('/productos/editar/(:num)', 'ProductoController::editar/$1');
$routes->post('/productos/guardar', 'ProductoController::guardar');       
$routes->post('/productos/actualizar', 'ProductoController::actualizar'); 
$routes->get('/productos/borrar/(:num)', 'ProductoController::borrar/$1');

// ===============================
// Rutas: REPORTES
// ===============================
$routes->get('/reportes', 'ReporteController::index');
$routes->post('/reportes/generar', 'ReporteController::generar');
$routes->get('/reportes/descargar/(:num)', 'ReporteController::descargar/$1');
$routes->get('/reportes/ver/(:num)', 'ReporteController::ver/$1');
$routes->get('/reportes/eliminar/(:num)', 'ReporteController::eliminar/$1');