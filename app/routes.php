<?php
/** @var Router $router */

// ---------- Halaman publik ----------
$router->get('/',                      'HomeController@index');
$router->get('/paket',                 'PackageController@index');
$router->get('/paket/{slug}',          'PackageController@show');
$router->post('/booking',              'BookingController@store');
$router->get('/booking/sukses/{code}', 'BookingController@success');
$router->get('/galeri',                'GalleryController@index');
$router->get('/artikel',               'ArticleController@index');
$router->get('/artikel/{slug}',        'ArticleController@show');
$router->get('/kontak',                'ContactController@index');
$router->post('/kontak',               'ContactController@store');

// ---------- API JSON (dipakai fetch() di front-end, Week 4) ----------
$router->get('/api/packages',          'ApiController@packages');
$router->get('/api/articles',          'ApiController@articles');

// ---------- Admin ----------
$router->get('/admin/login',           'AuthController@showLogin');
$router->post('/admin/login',          'AuthController@login');
$router->post('/admin/logout',         'AuthController@logout');
$router->get('/admin',                 'AdminDashboardController@index');

// CRUD generik untuk paket, artikel, dan galeri
$resources = [
    'paket'   => 'AdminPackageController',
    'artikel' => 'AdminArticleController',
    'galeri'  => 'AdminGalleryController',
];
foreach ($resources as $segment => $controller) {
    $router->get("/admin/$segment",             "$controller@index");
    $router->get("/admin/$segment/baru",        "$controller@create");
    $router->post("/admin/$segment",            "$controller@store");
    $router->get("/admin/$segment/{id}/ubah",   "$controller@edit");
    $router->post("/admin/$segment/{id}",       "$controller@update");
    $router->post("/admin/$segment/{id}/hapus", "$controller@destroy");
}

$router->get('/admin/booking',                 'AdminBookingController@index');
$router->get('/admin/booking/{id}',            'AdminBookingController@show');
$router->post('/admin/booking/{id}/status',    'AdminBookingController@updateStatus');
$router->post('/admin/booking/{id}/hapus',     'AdminBookingController@destroy');

$router->get('/admin/pesan',                   'AdminMessageController@index');
$router->post('/admin/pesan/{id}/baca',        'AdminMessageController@markRead');
$router->post('/admin/pesan/{id}/hapus',       'AdminMessageController@destroy');

$router->get('/admin/pengaturan',              'AdminSettingController@edit');
$router->post('/admin/pengaturan',             'AdminSettingController@update');
$router->post('/admin/pengaturan/reset',       'AdminSettingController@reset');
