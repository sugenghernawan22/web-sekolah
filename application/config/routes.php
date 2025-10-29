<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'utama';
$route['404_override'] = '';
$route['translate_uri_dashes'] = false;

$route['home'] = 'utama';
$route['about'] = 'home/about';
$route['kontak'] = 'home/kontak';
$route['ppdb'] = 'home/ppdb';
$route['syarat-ketentuan'] = 'home/terms';

$route['rs'] = 'home/rs';

$route['acara'] = 'home/acara';
$route['acara/(:any)'] = 'home/acara';
$route['detail_acara/(:any)'] = 'home/detail_acara/view/$1';
$route['kategori_acara/(:any)'] = 'home/kategori_acara';

$route['gallery'] = 'home/gallery';
$route['gallery/(:any)'] = 'home/gallery';
$route['detail_gallery/(:any)'] = 'home/detail_gallery/view/$1';
$route['kategori_gallery/(:any)'] = 'home/kategori_gallery';

$route['bendahara'] = 'admin/dashboard/bendahara';
$route['marketing'] = 'admin/data_referral';
$route['marketing/setting'] = 'admin/setting_akun';
$route['admin/manage/jenis_pembayaran'] = 'admin/set_pembayaran';
$route['admin/manage/jenis_pembayaran/view_bulan'] = 'admin/set_pembayaran/view_bulan';
$route['admin/manage/jenis_pembayaran/add'] = 'admin/set_pembayaran/add';
$route['admin/manage/jenis_pembayaran/view_bulan/(:num)'] = 'admin/set_pembayaran/view_bulan/$1';
$route['admin/manage/jenis_pembayaran/view_bebas/(:num)'] = 'admin/set_pembayaran/view_bebas/$1';

$route['admin/manage/jenis_pembayaran/add_payment_bulan/(:num)'] = 'admin/set_pembayaran/add_payment_bulan/$1';
$route['admin/manage/jenis_pembayaran/add_payment_bulan_pend/(:num)'] = 'admin/set_pembayaran/add_payment_bulan_pend/$1';
$route['admin/manage/jenis_pembayaran/add_payment_bulan_majors/(:num)'] = 'admin/set_pembayaran/add_payment_bulan_majors/$1';
$route['admin/manage/jenis_pembayaran/add_payment_bulan_student/(:num)'] = 'admin/set_pembayaran/add_payment_bulan_student/$1';

$route['admin/manage/jenis_pembayaran/add_payment_bebas/(:num)'] = 'admin/set_pembayaran/add_payment_bebas/$1';
$route['admin/manage/jenis_pembayaran/edit_payment_bebas/(:num)/(:num)/(:num)'] = 'admin/set_pembayaran/edit_payment_bebas/$1/$2/$3';
$route['admin/manage/jenis_pembayaran/add_payment_bebas_pend/(:num)'] = 'admin/set_pembayaran/add_payment_bebas_pend/$1';
$route['admin/manage/jenis_pembayaran/add_payment_bebas_majors/(:num)'] = 'admin/set_pembayaran/add_payment_bebas_majors/$1';
$route['admin/manage/jenis_pembayaran/add_payment_bebas_student/(:num)'] = 'admin/set_pembayaran/add_payment_bebas_student/$1';

$route['admin/manage/jenis_pembayaran/edit_payment_bulan/(:num)/(:num)'] = 'admin/set_pembayaran/edit_payment_bulan/$1/$2';
$route['admin/manage/pembayaran_ppdb'] = 'admin/manage/data_pembayaran';