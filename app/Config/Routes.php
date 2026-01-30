<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Monumentos;
use App\Controllers\Distritos;

/**
 * @var RouteCollection $routes
 */

$routes->setAutoRoute(false);

$routes->get('/', [Monumentos::class, 'index']);
$routes->get('monumentos', [Monumentos::class, 'index']);

$routes->get('monumentos/new', [Monumentos::class, 'new']);
$routes->post('insert_monumentos', [Monumentos::class, 'create']);

$routes->get('monumentos/(:segment)', [Monumentos::class, 'show']);

$routes->get('monumentos/del/(:segment)', [Monumentos::class, 'delete']);

$routes->post('monumentos/update/updated/(:num)', [Monumentos::class, 'updatedItem']); 

$routes->get('monumentos/update/(:num)', [Monumentos::class, 'update']);