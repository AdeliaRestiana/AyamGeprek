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
$route['default_controller'] = 'home';
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['lupa_password'] = 'auth/lupa_password';
$route['reset_password'] = 'auth/lupa_password';
$route['admin/login'] = 'auth/login';
$route['admin/logout'] = 'auth/logout';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['bantuan'] = 'bantuan';
$route['bantuan/(.*)'] = 'bantuan/$1';
$route['admin/bantuan'] = 'admin/bantuan';
$route['promo'] = 'promo/index';
$route['promo/klaim_voucher'] = 'promo/klaim_voucher';
$route['admin/promo'] = 'promo/admin_index';
$route['admin/promo/tambah'] = 'promo/tambah';
$route['admin/promo/proses_tambah'] = 'promo/proses_tambah';
$route['admin/promo/edit/(:any)'] = 'promo/edit/$1';
$route['admin/promo/proses_edit'] = 'promo/proses_edit';
$route['admin/promo/hapus/(:any)'] = 'promo/hapus/$1';
$route['produk/detail/(:any)'] = 'katalog/detail/$1';
