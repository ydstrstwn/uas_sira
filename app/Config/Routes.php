<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default Route
$routes->get('/', function() {
    if (session()->get('logged_in')) {
        return redirect()->to('/dashboard');
    }
    return redirect()->to('/login');
});

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

// Dashboard
$routes->get('dashboard', 'DashboardController::index');

// Master Data (Admin Only)
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    // Users CRUD
    $routes->get('users', 'UserController::index');
    $routes->post('users/store', 'UserController::store');
    $routes->post('users/update/(:num)', 'UserController::update/$1');
    $routes->get('users/delete/(:num)', 'UserController::delete/$1');
    $routes->post('users/reset-password/(:num)', 'UserController::resetPassword/$1');
    $routes->post('users/toggle-active/(:num)', 'UserController::toggleActive/$1');

    // Buildings CRUD
    $routes->get('buildings', 'BuildingController::index');
    $routes->post('buildings/store', 'BuildingController::store');
    $routes->post('buildings/update/(:num)', 'BuildingController::update/$1');
    $routes->get('buildings/delete/(:num)', 'BuildingController::delete/$1');

    // Rooms CRUD
    $routes->get('rooms', 'RoomController::index');
    $routes->post('rooms/store', 'RoomController::store');
    $routes->post('rooms/update/(:num)', 'RoomController::update/$1');
    $routes->get('rooms/delete/(:num)', 'RoomController::delete/$1');

    // Facilities CRUD
    $routes->get('facilities', 'FacilityController::index');
    $routes->post('facilities/store', 'FacilityController::store');
    $routes->post('facilities/update/(:num)', 'FacilityController::update/$1');
    $routes->get('facilities/delete/(:num)', 'FacilityController::delete/$1');
});

// Reservations (All Logged-in Users)
$routes->group('reservations', function($routes) {
    $routes->get('/', 'ReservationController::index');
    $routes->post('store', 'ReservationController::store');
    $routes->get('view/(:num)', 'ReservationController::view/$1');
    $routes->get('cancel/(:num)', 'ReservationController::cancel/$1');

    // Check-in / Check-out: semua user bisa (otorisasi kepemilikan dicek di controller)
    $routes->post('checkin/(:num)', 'ReservationController::checkin/$1');
    $routes->post('checkout/(:num)', 'ReservationController::checkout/$1');

    // Approval (Staff dan Admin only)
    $routes->group('', ['filter' => 'role:admin,staff'], function($routes) {
        $routes->get('approval', 'ReservationController::approvalList');
        $routes->post('approve/(:num)', 'ReservationController::approve/$1');
        $routes->post('reject/(:num)', 'ReservationController::reject/$1');
    });
});

// Reports (Admin & Staff Only)
$routes->group('reports', ['filter' => 'role:admin,staff'], function($routes) {
    $routes->get('/', 'ReportController::index');
    $routes->get('export/pdf', 'ReportController::exportPdf');
    $routes->get('export/excel', 'ReportController::exportExcel');
});

// REST API (Secured separately or stateless)
$routes->group('api', function($routes) {
    // Enable REST resourceful routes for reservations
    $routes->resource('reservations', ['controller' => 'Api\ReservationApiController']);
});
