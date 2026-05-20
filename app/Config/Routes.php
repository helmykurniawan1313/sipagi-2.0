<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
// Add this to your Routes.php
$routes->get('konsultasi', 'Konsultasi::index'); // The form
$routes->post('konsultasi/act', 'Konsultasi::act'); // Process biodata
$routes->post('konsultasi/nextPertanyaan/(:any)/(:any)', 'Konsultasi::nextPertanyaan/$1/$2'); // Process answers
$routes->get('konsultasi/hasil/(:any)', 'Konsultasi::tampil_hasil/$1'); // Results

$routes->get('/AdminPages/home', 'AdminPages::home', ['filter' => 'auth']);
$routes->get('/Pages/about', 'Pages::about');

$routes->get('login', 'Login::index');
$routes->post('login/process', 'Login::process');
$routes->get('logout', 'Login::logout');

$routes->get('admin/dashboard', 'Admin::index');
// This matches the form action: /AdminPenyakit/ID
$routes->delete('AdminPenyakit/(:num)', 'AdminPenyakit::delete/$1');
// Use (:num) for IDs. Use (:any) if your IDs have letters.
$routes->delete('AdminGejala/(:num)', 'AdminGejala::delete/$1');
// $routes->get('/AdminPages/home', 'AdminPages::home', ['filter' => 'auth']);
// $routes->get('/AdminPages/penyakit', 'AdminPages::penyakit', ['filter' => 'auth']);
// $routes->get('/AdminGejala/gejala', 'AdminGejala::gejala', ['filter' => 'auth']);
// $routes->delete('/AdminGejala/(:any)', 'AdminGejala::delete/$1', ['filter' => 'auth']);
// $routes->get('/AdminGejala/delete/(:any)', 'AdminGejala::gejala', ['filter' => 'auth']);
// $routes->get('/AdminGejala/edit/(:any)', 'AdminGejala::edit/$1', ['filter' => 'auth']);
// $routes->delete('/AdminPenyakit/(:any)', 'AdminPenyakit::delete/$1', ['filter' => 'auth']);
// $routes->get('/AdminRulebase/rulebase', 'AdminRulebase::rulebase', ['filter' => 'auth']);
// $routes->get('/AdminRulebase/edit/(:any)', 'AdminRulebase::edit/$1', ['filter' => 'auth']);
// $routes->delete('/AdminUser/(:any)', 'AdminUser::delete/$1', ['filter' => 'auth']);
// $routes->get('/Konsultasi/tampil_hasil/(:any)', 'Konsultasi::tampil_hasil/$1');
// $routes->post('/Konsultasi/nextPertanyaan/(:any)', 'Konsultasi::nextPertanyaan/$1/$2');

// $routes->get('/Konsultasi/hasil/(:any)', 'Konsultasi::tampil_hasil/$1');
// $routes->delete('/AdminHasil/delete/(:any)', 'AdminHasil::delete/$1', ['filter' => 'auth']);
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
