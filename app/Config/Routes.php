<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Beli::index');

$routes->get('beli', 'Beli::index');
$routes->post('beli/cetak', 'Beli::cetak');

$routes->get('jual', 'Jual::index');
$routes->post('jual/cetak', 'Jual::cetak');
