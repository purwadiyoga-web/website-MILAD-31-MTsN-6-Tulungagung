<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/security.php';
require_once __DIR__ . '/app/data.php';
require_once __DIR__ . '/app/repository.php';
require_once __DIR__ . '/app/api.php';

// Dukungan langsung untuk PHP built-in server (`php -S localhost:8000 index.php`)
if (PHP_SAPI === 'cli-server') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $candidate = __DIR__ . $uriPath;
    if ($uriPath !== '/' && is_file($candidate) && !str_starts_with($uriPath, '/app/') && !str_starts_with($uriPath, '/storage/')) {
        return false;
    }
}

start_kompakbima_session();

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$rawUriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Dukung query parameter fallback `?route=/event/hadroh` apabila mod_rewrite tidak aktif
if (!empty($_GET['route']) && is_string($_GET['route'])) {
    $routePath = '/' . ltrim($_GET['route'], '/');
} else {
    $routePath = $rawUriPath;
    if (BASE_URL !== '' && str_starts_with($routePath, BASE_URL)) {
        $routePath = substr($routePath, strlen(BASE_URL));
    }
}

$routePath = '/' . trim($routePath, '/');
if ($routePath !== '/') {
    $routePath = rtrim($routePath, '/');
}

$repo = new KompakbimaRepository();

// ============================================================================
// 1. ROUTING API SEDERHANA (`/api/kompakbima/*`)
// ============================================================================
if (str_starts_with($routePath, '/api/kompakbima/')) {
    handle_kompakbima_api($method, $routePath, $repo);
}

// ============================================================================
// 2. ROUTING HALAMAN WEB SEDERHANA
// ============================================================================
switch (true) {
    case $routePath === '/':
        $currentPath = '/';
        require __DIR__ . '/pages/home.php';
        break;

    case $routePath === '/kompakbima':
        $currentPath = '/kompakbima';
        require __DIR__ . '/pages/kompakbima/portal.php';
        break;

    case $routePath === '/kompakbima/peserta':
        $auth = get_session_auth();
        if (!$auth || $auth['role'] !== 'peserta') {
            header('Location: ' . app_url('/kompakbima'));
            exit;
        }
        $currentPath = '/kompakbima/peserta';
        require __DIR__ . '/pages/kompakbima/peserta.php';
        break;

    case $routePath === '/kompakbima/koordinator':
        $auth = get_session_auth();
        if (!$auth || $auth['role'] !== 'koordinator') {
            header('Location: ' . app_url('/kompakbima'));
            exit;
        }
        $currentPath = '/kompakbima/koordinator';
        require __DIR__ . '/pages/kompakbima/koordinator.php';
        break;

    case $routePath === '/kompakbima/admin':
        $currentPath = '/kompakbima/admin';
        require __DIR__ . '/pages/kompakbima/admin.php';
        break;

    case str_starts_with($routePath, '/kompakbima/'):
        header('Location: ' . app_url('/kompakbima'));
        exit;

    case (bool)preg_match('#^/event/([a-z0-9-]+)$#', $routePath, $matches):
        $slug = $matches[1];
        $event = get_event_by_slug($slug);
        if (!$event) {
            header('Location: ' . app_url('/'));
            exit;
        }
        if (!empty($event['isStandalonePortal'])) {
            header('Location: ' . app_url($event['routePath']));
            exit;
        }
        $currentPath = '/event/' . $slug;
        require __DIR__ . '/pages/event_detail.php';
        break;

    default:
        http_response_code(404);
        $currentPath = $routePath;
        require __DIR__ . '/pages/404.php';
        break;
}
