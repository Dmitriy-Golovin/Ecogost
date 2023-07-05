<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('');
$routes->setDefaultController('');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(true);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

$routes->group('/', ['namespace' => 'App\Controllers\front'], static function ($routes) {
    $routes->get('', 'HomeController::index');
    $routes->match(['get', 'post'], 'login', 'HomeController::login');
    $routes->get('logout', 'HomeController::logout');
    $routes->get('cs', 'HomeController::cs');

    // category

    $routes->get('category/(:num)', 'CategoryController::index/$1');

    // ptoduct

    $routes->get('product/(:num)', 'ProductController::index/$1');

    // bulk purchase

    $routes->match(['get', 'post'], 'bulk-purchase', 'BulkPurchaseController::index');

    // contacts

    $routes->get('contacts', 'ContactController::index');

    // payment and delivery

    $routes->get('payment-and-delivery', 'PaymentDeliveryInfoController::index');

    // about company

    $routes->get('about-company', 'AboutCompanyController::index');

    // get file

    $routes->get('/openFile/img/(:segment)', 'OpenFileController::getImage/$1');
});

$routes->group('/admin', ['namespace' => 'App\Controllers\back'], static function ($routes) {
    $routes->get('/', 'HomeController::index');

    // users

    $routes->get('users', 'UserController::index');
    $routes->get('users/details/(:num)', 'UserController::details/$1');
    $routes->match(['get', 'post'], 'users/create', 'UserController::create');
    $routes->match(['get', 'post'], 'users/edit/(:num)', 'UserController::edit/$1');
    $routes->get('users/delete/(:num)', 'UserController::delete/$1');
    $routes->get('users/restore/(:num)', 'UserController::restore/$1');

    // categories

    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/details/(:num)', 'CategoryController::details/$1');
    $routes->match(['get', 'post'], 'categories/create', 'CategoryController::create');
    $routes->match(['get', 'post'], 'categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->get('categories/delete/(:num)', 'CategoryController::delete/$1');

    // products

    $routes->get('products', 'ProductController::index');
    $routes->get('products/details/(:num)', 'ProductController::details/$1');
    $routes->match(['get', 'post'], 'products/create', 'ProductController::create');
    $routes->match(['get', 'post'], 'products/edit/(:num)', 'ProductController::edit/$1');
    $routes->get('products/delete/(:num)', 'ProductController::delete/$1');
    $routes->post('products/upload-secondary-file/(:num)', 'ProductController::uploadSecondaryFileList/$1');
    $routes->post('products/delete-secondary-file', 'ProductController::deleteSecondaryFile');
    $routes->get('products/hide/(:num)', 'ProductController::hide/$1');
    $routes->get('products/activate/(:num)', 'ProductController::activate/$1');

    // main page image slider

    $routes->get('slider-main', 'MainPageSliderController::index');
    $routes->get('slider-main/image-list', 'MainPageSliderController::imageList');
    $routes->get('slider-main/add/(:num)', 'MainPageSliderController::add/$1');
    $routes->get('slider-main/delete/(:num)', 'MainPageSliderController::delete/$1');
});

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
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
