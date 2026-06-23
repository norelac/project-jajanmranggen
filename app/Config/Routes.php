<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ── Public routes ──────────────────────────────────────────────────────────────
$routes->get('/', 'Home::index');
$routes->get('/kuliner', 'KulinerPublic::index');
$routes->get('/kuliner/(:segment)', 'KulinerPublic::show/$1');

// ── Auth routes ────────────────────────────────────────────────────────────────
$routes->get('/login',    'Auth::login');
$routes->post('/login',   'Auth::loginPost');
$routes->get('/register', 'Auth::register');
$routes->post('/register','Auth::registerPost');
$routes->get('/logout',   'Auth::logout');

// ── Auth-protected actions (Review & Favorites) ────────────────────────────────
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->post('kuliner/review/store',      'KulinerPublic::submitReview');
    $routes->post('kuliner/favorite/toggle',   'KulinerPublic::toggleFavorite');
});

// ── Admin routes (protected by AdminFilter) ────────────────────────────────────
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('dashboard',                      'Admin\Dashboard::index');
    $routes->get('kuliner',                        'Admin\KulinerAdmin::index');
    $routes->post('kuliner/approve/(:num)',         'Admin\KulinerAdmin::approve/$1');
    $routes->post('kuliner/reject/(:num)',          'Admin\KulinerAdmin::reject/$1');
    $routes->post('kuliner/close/(:num)',           'Admin\KulinerAdmin::close/$1');
    $routes->get('kategori',                       'Admin\Kategori::index');
    $routes->post('kategori/store',                'Admin\Kategori::store');
    $routes->post('kategori/delete/(:num)',        'Admin\Kategori::delete/$1');
    $routes->get('users',                          'Admin\Users::index');
    $routes->post('users/delete/(:num)',           'Admin\Users::delete/$1');
});

// ── Contributor routes (protected by ContributorFilter) ────────────────────────
$routes->group('contributor', ['filter' => 'contributor'], function ($routes) {
    $routes->get('dashboard',                      'Contributor\Dashboard::index');
    $routes->get('kuliner',                        'Contributor\KulinerContributor::index');
    $routes->get('kuliner/create',                 'Contributor\KulinerContributor::create');
    $routes->post('kuliner/store',                 'Contributor\KulinerContributor::store');
    $routes->get('kuliner/edit/(:num)',            'Contributor\KulinerContributor::edit/$1');
    $routes->post('kuliner/update/(:num)',          'Contributor\KulinerContributor::update/$1');
    $routes->post('kuliner/delete/(:num)',          'Contributor\KulinerContributor::delete/$1');
    $routes->get('kuliner/geocode',                'Contributor\KulinerContributor::geocode');
    $routes->get('payment/sponsor/(:num)',          'Contributor\Payment::sponsor/$1');
    $routes->post('payment/checkout',              'Contributor\Payment::checkout');
    $routes->get('profile',                        'Contributor\Dashboard::profile');
    $routes->post('profile/update',               'Contributor\Dashboard::updateProfile');
});

// ── REST API routes ────────────────────────────────────────────────────────────
$routes->group('api', ['filter' => 'apikey'], function ($routes) {
    $routes->get('kuliner',                        'Api\KulinerApi::index');
});
$routes->post('api/payment/notification', 'Api\PaymentNotification::handle');
