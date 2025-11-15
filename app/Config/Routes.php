<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/resume', 'Home::resume');
$routes->get('/resume/education', 'Home::education');
$routes->get('/resume/experience', 'Home::experience');
$routes->get('/resume/portfolio', 'Home::portfolio');
