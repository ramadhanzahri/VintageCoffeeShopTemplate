<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Coffee::index');
$routes->get('/home', 'Coffee::index');
$routes->get('/catalog', 'Coffee::catalog');
$routes->get('/product/(:segment)', 'Coffee::productDetail/$1');
$routes->get('/cart', 'Coffee::cart');
$routes->get('/checkout', 'Coffee::checkout');
$routes->get('/order-success', 'Coffee::orderSuccess');
$routes->get('/about', 'Coffee::about');
$routes->get('/contact', 'Coffee::contact');
$routes->get('/blog', 'Coffee::blog');
$routes->get('/faq', 'Coffee::faq');
