<?php
declare(strict_types=1);

/**
 * Daftar Route Aplikasi (Mirip app/Config/Routes.php pada CodeIgniter, namun sangat sederhana).
 * Setiap route memetakan metode HTTP & pola URL ke NamaController::namaMethod.
 */
$routes = new Router();

// Halaman Publik Utama
$routes->get('/', 'HomeController::index');
$routes->get('/event/{slug}', 'EventController::detail');

// Portal & Dashboard KOMPAKBIMA
$routes->get('/kompakbima', 'KompakbimaController::portal');
$routes->get('/kompakbima/peserta', 'KompakbimaController::peserta');
$routes->get('/kompakbima/koordinator', 'KompakbimaController::koordinator');
$routes->get('/kompakbima/admin', 'KompakbimaController::admin');
$routes->get('/kompakbima/{any}', 'KompakbimaController::fallback');

// REST API KOMPAKBIMA
$routes->any('/api/kompakbima/{subpath}', 'KompakbimaController::api');

// Dashboard Admin Webmaster (ultraman.php atau /ultraman)
$routes->get('/ultraman', 'UltramanController::index');
$routes->post('/ultraman', 'UltramanController::handlePost');
$routes->get('/ultraman/export', 'UltramanController::exportConfig');
$routes->post('/ultraman/{action}', 'UltramanController::handlePost');

// Halaman 404
$routes->set404('HomeController::notFound');

return $routes;
