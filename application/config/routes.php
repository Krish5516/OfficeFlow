<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';

// Dashboard routes
$route['dashboard'] = 'dashboard/index';
$route['dashboard/start_session'] = 'dashboard/start_session';
$route['dashboard/end_session'] = 'dashboard/end_session';
$route['dashboard/add_task'] = 'dashboard/add_task';
$route['dashboard/update_task'] = 'dashboard/update_task';
$route['dashboard/update_task_notes'] = 'dashboard/update_task_notes';
$route['dashboard/delete_task'] = 'dashboard/delete_task';
$route['dashboard/get_sessions'] = 'dashboard/get_sessions';
$route['dashboard/get_session_tasks/(:num)'] = 'dashboard/get_session_tasks/$1';
$route['dashboard/export_report'] = 'dashboard/export_report';

// Task routes
$route['tasks'] = 'tasks/index';
$route['tasks/add'] = 'tasks/add';
$route['tasks/edit/(:num)'] = 'tasks/edit/$1';
$route['tasks/delete/(:num)'] = 'tasks/delete/$1';
$route['tasks/assign/(:num)'] = 'tasks/assign/$1';
