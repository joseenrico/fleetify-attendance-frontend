<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

/*
|--------------------------------------------------------------------------
| Default Route Setup
|--------------------------------------------------------------------------
*/
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

/*
|--------------------------------------------------------------------------
| Default Route
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Home::index');

/*
|--------------------------------------------------------------------------
| ===============================
| FRONTEND - DEPARTMENT ROUTES
| ===============================
*/
$routes->get('/departments', 'FrontendDepartment::index');
$routes->get('/departments/create', 'FrontendDepartment::create');
$routes->post('/departments/create', 'FrontendDepartment::create');
$routes->get('/departments/edit/(:num)', 'FrontendDepartment::edit/$1');
$routes->post('/departments/edit/(:num)', 'FrontendDepartment::edit/$1');
$routes->delete('/departments/delete/(:num)', 'FrontendDepartment::delete/$1');

/*
|--------------------------------------------------------------------------
| ===============================
| FRONTEND - EMPLOYEE ROUTES
| ===============================
*/
$routes->get('employees', 'FrontendEmployee::index');
$routes->get('employees/create', 'FrontendEmployee::create');
$routes->post('employees/create', 'FrontendEmployee::create');
$routes->get('employees/edit/(:alphanum)', 'FrontendEmployee::edit/$1'); 
$routes->post('employees/edit/(:alphanum)', 'FrontendEmployee::edit/$1');
$routes->post('employees/delete/(:alphanum)', 'FrontendEmployee::delete/$1'); 

/*
|--------------------------------------------------------------------------
| ===============================
| FRONTEND - ATTENDANCE ROUTES
| ===============================
|
*/
$routes->get('attendance/clock-in', 'FrontendAttendance::clockIn');
$routes->post('attendance/clock-in', 'FrontendAttendance::clockIn');
$routes->get('attendance/clock-out', 'FrontendAttendance::clockOutForm');
$routes->post('attendance/clock-out/(:segment)', 'FrontendAttendance::clockOut/$1');
$routes->get('attendance/list', 'FrontendAttendance::list');

/*
*/

/*
|--------------------------------------------------------------------------
| Environment Routes
|--------------------------------------------------------------------------
*/
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}

