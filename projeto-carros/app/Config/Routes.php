<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('carros/(:num)', 'Home::detalhes/$1');

$routes->match(['get', 'post'], 'login', 'Login::index');

$restrita = ['filter' => 'admin'];
$routes->get('admin', 'Anuncios::index', $restrita);
$routes->match(['get', 'post'], 'admin/anuncios/novo', 'Anuncios::inserir', $restrita);
$routes->match(['get', 'post'], 'admin/anuncios/editar/(:num)', 'Anuncios::editar/$1', $restrita);
$routes->post('admin/anuncios/excluir/(:num)', 'Anuncios::excluir/$1', $restrita);
$routes->post('admin/sair', 'Login::sair', $restrita);
