<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['login'] = 'Auth/index';
$route['login.php'] = 'Auth/index';
$route['proses-login.php'] = 'Auth/proses_login';
$route['auth/proses_login'] = 'Auth/proses_login';
$route['logout'] = 'Auth/logout';
$route['logout.php'] = 'Auth/logout';
$route['daftar'] = 'Auth/daftar';
$route['daftar.php'] = 'Auth/daftar';
$route['proses-daftar.php'] = 'Auth/proses_daftar';
$route['auth/proses_daftar'] = 'Auth/proses_daftar';

// Dashboard
$route['dashboard'] = 'Dashboard/index';
$route['dashboard.php'] = 'Dashboard/index';

// Locker Pria & Wanita
$route['locker_pria'] = 'Locker/pria';
$route['locker_pria.php'] = 'Locker/pria';
$route['locker_wanita'] = 'Locker/wanita';
$route['locker_wanita.php'] = 'Locker/wanita';
$route['locker_tidak_terpakai'] = 'Locker/tidak_terpakai';
$route['locker/update_status'] = 'Locker/update_status';
$route['hapus_penempatan.php'] = 'Locker/hapus_penempatan';
$route['edit_penempatan_pria.php'] = 'Locker/edit_penempatan';

// Locker Pribadi
$route['locker_pribadi'] = 'Locker_pribadi/index';
$route['locker_pribadi.php'] = 'Locker_pribadi/index';
$route['locker_pribadi/lapor'] = 'Locker_pribadi/lapor';

// Request Locker
$route['request_locker'] = 'Request_locker/index';
$route['request_locker.php'] = 'Request_locker/index';
$route['tambah_locker'] = 'Request_locker/tambah';
$route['tambah_locker.php'] = 'Request_locker/tambah';
$route['proses-tambah_locker.php'] = 'Request_locker/proses_tambah';
$route['get_available_lockers.php'] = 'Request_locker/get_available_lockers';
$route['proses_assign_locker.php'] = 'Request_locker/assign';
$route['proses_reject_request.php'] = 'Request_locker/reject';
