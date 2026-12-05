<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

define('BASE_DIR', dirname(__DIR__, 2));
define('APP_DIR', BASE_DIR . '/app');
define('VIEWS_DIR', APP_DIR . '/Views');
define('STORAGE_DIR', BASE_DIR . '/storage');
define('DB_JSON_FILE', STORAGE_DIR . '/kompakbima-ppdb.json');
define('WEBMASTER_JSON_FILE', STORAGE_DIR . '/webmaster-config.json');

/**
 * Muat file .env sederhana bila tersedia di root aplikasi.
 */
function load_local_env(string $envFile): void
{
    if (!is_file($envFile) || !is_readable($envFile)) {
        return;
    }
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        $pos = strpos($trimmed, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($trimmed, 0, $pos));
        $val = trim(substr($trimmed, $pos + 1));
        if ($key === '') {
            continue;
        }
        if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
            (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
            $val = substr($val, 1, -1);
        }
        $existing = getenv($key);
        if ($existing === false || (trim((string)$existing) === '' && $val !== '')) {
            putenv("{$key}={$val}");
            $_ENV[$key] = $val;
        }
    }
}

load_local_env(BASE_DIR . '/.env');

function env_val(string $key, string $default = ''): string
{
    $val = getenv($key);
    if ($val === false) {
        return $default;
    }
    return trim((string)$val);
}

/**
 * Auto-deteksi BASE_URL agar routing bekerja di root domain maupun subfolder (mis. /milad/).
 */
function detect_base_url(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = rtrim(dirname($scriptName), '/');
    return $dir === '/' ? '' : $dir;
}

define('BASE_URL', detect_base_url());

function app_url(string $path = '/'): string
{
    if ($path === '' || $path === '/') {
        return BASE_URL === '' ? '/' : BASE_URL . '/';
    }
    if (str_starts_with($path, '#') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    $clean = '/' . ltrim($path, '/');
    return BASE_URL . $clean;
}

function asset_url(string $path): string
{
    if ($path === '') {
        return '';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
        return $path;
    }
    return BASE_URL . '/' . ltrim($path, '/');
}

function resolve_media_url(string $pathOrUrl): string
{
    $trimmed = trim($pathOrUrl);
    if ($trimmed === '') {
        return '';
    }
    if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
        return $trimmed;
    }
    return asset_url($trimmed);
}
