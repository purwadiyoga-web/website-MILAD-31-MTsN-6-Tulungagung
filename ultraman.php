<?php
declare(strict_types=1);

/**
 * Entry point langsung untuk Admin Webmaster: ultraman.php
 * Bisa diakses via /ultraman.php maupun clean route /ultraman.
 */
require_once __DIR__ . '/app/Bootstrap.php';

/** @var Router $routes */
$routes = require __DIR__ . '/app/Config/Routes.php';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// Jika diakses lewat /ultraman.php?route=/ultraman/export maka ikuti ?route, default ke /ultraman
$override = (!empty($_GET['route']) && is_string($_GET['route'])) ? $_GET['route'] : '/ultraman';
$requestPath = Router::resolveRequestPath($override);

$routes->dispatch($method, $requestPath);
