<?php
declare(strict_types=1);

/**
 * Front Controller Utama (Gaya CodeIgniter Sederhana).
 * Seluruh permintaan halaman dan API masuk ke file ini melalui .htaccess atau `php -S`.
 */

// Dukungan langsung untuk PHP built-in server (`php -S localhost:8000 index.php`)
if (PHP_SAPI === 'cli-server') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($uriPath === '/ultraman.php') {
        require __DIR__ . '/ultraman.php';
        return true;
    }
    $candidate = __DIR__ . $uriPath;
    if ($uriPath !== '/' && is_file($candidate) && !str_starts_with($uriPath, '/app/') && !str_starts_with($uriPath, '/storage/')) {
        return false;
    }
}

require_once __DIR__ . '/app/Bootstrap.php';

/** @var Router $routes */
$routes = require __DIR__ . '/app/Config/Routes.php';
$requestPath = Router::resolveRequestPath();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$routes->dispatch($method, $requestPath);
