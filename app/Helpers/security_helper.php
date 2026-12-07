<?php
declare(strict_types=1);

function is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    if (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) {
        return true;
    }
    $forwardedProto = strtolower(trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
    if ($forwardedProto === 'https') {
        return true;
    }
    $originScheme = strtolower((string)parse_url((string)($_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_SCHEME));
    return $originScheme === 'https';
}

function send_kompakbima_session_cookie(string $sessionId, int $lifetime, bool $replace = false): void
{
    if (headers_sent()) {
        return;
    }
    $isHttps = is_https_request();
    $path = BASE_URL === '' ? '/' : BASE_URL . '/';
    $expires = $lifetime > 0 ? gmdate('D, d M Y H:i:s \G\M\T', time() + $lifetime) : 'Thu, 01 Jan 1970 00:00:00 GMT';
    $cookie = session_name() . '=' . rawurlencode($sessionId)
        . '; Path=' . $path
        . '; Max-Age=' . $lifetime
        . '; Expires=' . $expires
        . '; HttpOnly';
    if ($isHttps) {
        $cookie .= '; Secure; SameSite=None; Partitioned';
    } else {
        $cookie .= '; SameSite=Lax';
    }
    header('Set-Cookie: ' . $cookie, $replace);
}

function start_kompakbima_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $isHttps = is_https_request();
    $lifetime = 60 * 60 * 12;

    session_name('MILAD_SESSID');
    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path' => BASE_URL === '' ? '/' : BASE_URL . '/',
        'httponly' => true,
        'samesite' => $isHttps ? 'None' : 'Lax',
        'secure' => $isHttps,
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();

    $sid = session_id();
    if ($sid !== '' && ($_COOKIE[session_name()] ?? '') !== $sid) {
        send_kompakbima_session_cookie($sid, $lifetime, true);
    }
}

function csrf_token(): string
{
    start_kompakbima_session();
    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function verify_csrf_token(string $token): bool
{
    start_kompakbima_session();
    $expected = $_SESSION['_csrf_token'] ?? '';
    return is_string($expected) && $expected !== '' && hash_equals($expected, $token);
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sanitize_text(mixed $value, int $maxLen = 200): string
{
    if (!is_string($value) && !is_numeric($value)) {
        return '';
    }
    $trimmed = trim((string)$value);
    if (function_exists('mb_substr')) {
        return mb_substr($trimmed, 0, $maxLen, 'UTF-8');
    }
    return substr($trimmed, 0, $maxLen);
}

function sanitize_multiline_text(mixed $value, int $maxLen = 5000): string
{
    if (!is_string($value) && !is_numeric($value)) {
        return '';
    }
    $normalized = str_replace(["\r\n", "\r"], "\n", trim((string)$value));
    if (function_exists('mb_substr')) {
        return mb_substr($normalized, 0, $maxLen, 'UTF-8');
    }
    return substr($normalized, 0, $maxLen);
}

function sanitize_slug(string $value): string
{
    $slug = strtolower(trim($value));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug) ?? '';
    $slug = preg_replace('/-+/', '-', $slug) ?? '';
    return trim($slug, '-');
}

function validate_safe_http_url(string $url): bool
{
    if ($url === '') {
        return true;
    }
    $parts = parse_url($url);
    if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
        return false;
    }
    $scheme = strtolower($parts['scheme']);
    return $scheme === 'https' || $scheme === 'http';
}

function validate_safe_link_or_asset(string $value): bool
{
    $trimmed = trim($value);
    if ($trimmed === '') {
        return true;
    }
    if (str_contains($trimmed, '..') || str_contains($trimmed, '\\')) {
        return false;
    }
    if (str_starts_with($trimmed, 'assets/')) {
        return (bool)preg_match('#^assets/[a-zA-Z0-9_./-]+$#', $trimmed);
    }
    return validate_safe_http_url($trimmed);
}

function sanitize_svg_content(string $raw): ?string
{
    $svg = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
    if (!is_string($svg)) {
        return null;
    }
    $svg = trim($svg);
    if ($svg === '' || strlen($svg) > 1500000) {
        return null;
    }
    if (stripos($svg, '<svg') === false || stripos($svg, '</svg>') === false) {
        return null;
    }
    // Hapus script, foreignObject, handler event on*, dan URI berbahaya untuk mencegah XSS SVG
    $svg = preg_replace('#<\?(?:php|=).*?\?>#is', '', $svg) ?? '';
    $svg = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $svg) ?? '';
    $svg = preg_replace('#<foreignObject\b[^>]*>.*?</foreignObject>#is', '', $svg) ?? '';
    $svg = preg_replace('#<\s*(?:iframe|object|embed|applet|meta|link|base)\b[^>]*(?:/>|>.*?</\s*(?:iframe|object|embed|applet|meta|link|base)\s*>)#is', '', $svg) ?? '';
    $svg = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $svg) ?? '';
    $svg = preg_replace('/((?:xlink:)?href|src)\s*=\s*(["\'])\s*(?:javascript:|vbscript:|data\s*:\s*text\/html)[^"\']*\2/is', '$1=$2#$2', $svg) ?? '';
    $svg = trim($svg);
    if ($svg === '' || stripos($svg, '<svg') === false || stripos($svg, '</svg>') === false) {
        return null;
    }
    return $svg;
}

function validate_safe_image_source(string $value): bool
{
    $trimmed = trim($value);
    if ($trimmed === '') {
        return true;
    }
    if (str_starts_with($trimmed, 'data:image/')) {
        if (strlen($trimmed) > 3500000) {
            return false;
        }
        $compact = preg_replace('/\s+/', '', $trimmed) ?? $trimmed;
        return (bool)preg_match('#^data:image/(png|jpeg|jpg|webp|svg\+xml);base64,[A-Za-z0-9+/=]+$#i', $compact);
    }
    return validate_safe_link_or_asset($trimmed);
}

function save_certificate_image_data_url(string $dataUrl, string $filePrefix): ?string
{
    $trimmed = preg_replace('/\s+/', '', trim($dataUrl)) ?? '';
    if (!preg_match('#^data:image/(png|jpeg|jpg|webp|svg\+xml);base64,([A-Za-z0-9+/=]+)$#i', $trimmed, $m)) {
        return null;
    }
    $raw = base64_decode($m[2], true);
    if (!is_string($raw) || $raw === '' || strlen($raw) > 2500000) {
        return null;
    }

    $dataMime = strtolower($m[1]);
    $ext = null;
    $bytesToWrite = $raw;

    if ($dataMime === 'svg+xml') {
        $sanitizedSvg = sanitize_svg_content($raw);
        if ($sanitizedSvg === null) {
            return null;
        }
        $ext = 'svg';
        $bytesToWrite = $sanitizedSvg;
    } else {
        $info = @getimagesizefromstring($raw);
        $mime = is_array($info) ? strtolower((string)($info['mime'] ?? '')) : '';
        $extMap = [
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
        ];
        if (!isset($extMap[$mime])) {
            return null;
        }
        $ext = $extMap[$mime];
    }

    $relDir = 'assets/images/cert';
    $absDir = BASE_DIR . '/' . $relDir;
    if (!is_dir($absDir)) {
        @mkdir($absDir, 0755, true);
    }
    $safePrefix = sanitize_slug($filePrefix) ?: 'cert-img';
    $fileName = $safePrefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    $realDir = realpath($absDir);
    $realBase = realpath(BASE_DIR);
    if ($realDir === false || $realBase === false || !str_starts_with($realDir, $realBase . DIRECTORY_SEPARATOR)) {
        return null;
    }
    $targetAbs = $realDir . DIRECTORY_SEPARATOR . $fileName;
    if (@file_put_contents($targetAbs, $bytesToWrite, LOCK_EX) === false) {
        return null;
    }
    return $relDir . '/' . $fileName;
}

function is_valid_iso_date(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return false;
    }
    $dt = DateTimeImmutable::createFromFormat('Y-m-d', $value);
    return $dt !== false && $dt->format('Y-m-d') === $value;
}

function validate_biodata(mixed $raw): ?array
{
    if (!is_array($raw)) {
        return null;
    }
    $nama = sanitize_text($raw['nama'] ?? '', 150);
    $alamat = sanitize_text($raw['alamat'] ?? '', 300);
    $tempatLahir = sanitize_text($raw['tempatLahir'] ?? '', 100);
    $tanggalLahir = sanitize_text($raw['tanggalLahir'] ?? '', 20);
    $asalSekolah = sanitize_text($raw['asalSekolah'] ?? '', 150);
    $namaPJ = sanitize_text($raw['namaPenanggungJawab'] ?? '', 150);
    $noHpPJ = sanitize_text($raw['noHpPenanggungJawab'] ?? '', 32);

    if (
        $nama === '' ||
        $alamat === '' ||
        $tempatLahir === '' ||
        !is_valid_iso_date($tanggalLahir) ||
        $asalSekolah === '' ||
        $namaPJ === '' ||
        $noHpPJ === ''
    ) {
        return null;
    }

    return [
        'nama' => $nama,
        'alamat' => $alamat,
        'tempatLahir' => $tempatLahir,
        'tanggalLahir' => $tanggalLahir,
        'asalSekolah' => $asalSekolah,
        'namaPenanggungJawab' => $namaPJ,
        'noHpPenanggungJawab' => $noHpPJ,
    ];
}

function validate_payment_proof(mixed $payload): ?array
{
    if (!is_array($payload)) {
        return null;
    }
    $fileName = sanitize_text($payload['fileName'] ?? '', 160);
    $mimeType = $payload['mimeType'] ?? '';
    $dataUrl = is_string($payload['dataUrl'] ?? null) ? trim($payload['dataUrl']) : '';

    $allowed = ['image/jpeg', 'image/png', 'application/pdf'];
    if (!in_array($mimeType, $allowed, true)) {
        return null;
    }

    $expectedPrefix = "data:{$mimeType};base64,";
    if (!str_starts_with($dataUrl, $expectedPrefix)) {
        return null;
    }

    if (strlen($dataUrl) > 3500000) {
        return null;
    }

    return [
        'fileName' => $fileName !== '' ? $fileName : 'bukti-pembayaran',
        'mimeType' => $mimeType,
        'dataUrl' => $dataUrl,
    ];
}

function generate_readable_password(int $length = 8): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $maxIdx = strlen($alphabet) - 1;
    $out = '';
    for ($i = 0; $i < $length; $i++) {
        $out .= $alphabet[random_int(0, $maxIdx)];
    }
    return $out;
}

function is_credential_key_configured(): bool
{
    $configured = env_val('KOMPAKBIMA_CREDENTIAL_KEY');
    return strlen($configured) >= 16;
}

function get_credential_key_source_value(): string
{
    $configured = env_val('KOMPAKBIMA_CREDENTIAL_KEY');
    if (strlen($configured) >= 16) {
        return $configured;
    }
    $keyFile = STORAGE_DIR . '/.credential.key';
    if (is_file($keyFile) && is_readable($keyFile)) {
        $raw = trim((string)file_get_contents($keyFile));
        if (strlen($raw) >= 16) {
            return $raw;
        }
    }
    return '';
}

function derive_credential_key_binary(string $secret): string
{
    return hash('sha256', $secret, true);
}

function get_credential_key_binary(): string
{
    $configured = env_val('KOMPAKBIMA_CREDENTIAL_KEY');
    if (strlen($configured) >= 16) {
        return derive_credential_key_binary($configured);
    }

    if (!is_dir(STORAGE_DIR)) {
        @mkdir(STORAGE_DIR, 0750, true);
    }
    $keyFile = STORAGE_DIR . '/.credential.key';
    if (is_file($keyFile) && is_readable($keyFile)) {
        $raw = trim((string)file_get_contents($keyFile));
        if (strlen($raw) === 64 && ctype_xdigit($raw)) {
            $bin = hex2bin($raw);
            if ($bin !== false && strlen($bin) === 32) {
                return $bin;
            }
        }
    }

    $randomHex = bin2hex(random_bytes(32));
    @file_put_contents($keyFile, $randomHex, LOCK_EX);
    @chmod($keyFile, 0600);
    return (string)hex2bin($randomHex);
}

function write_local_env_vars(array $updates): bool
{
    $envPath = BASE_DIR . '/.env';
    $examplePath = BASE_DIR . '/.env.example';
    $content = '';
    if (is_file($envPath) && is_readable($envPath)) {
        $content = (string)file_get_contents($envPath);
    } elseif (is_file($examplePath) && is_readable($examplePath)) {
        $content = (string)file_get_contents($examplePath);
    }

    $lines = $content !== '' ? preg_split("/\r\n|\n|\r/", $content) : [];
    if (!is_array($lines)) {
        $lines = [];
    }

    $sanitizedUpdates = [];
    foreach ($updates as $k => $v) {
        $cleanKey = preg_replace('/[^A-Z0-9_]/', '', strtoupper((string)$k)) ?? '';
        if ($cleanKey === '') {
            continue;
        }
        $cleanVal = str_replace(["\r", "\n", "\0"], '', trim((string)$v));
        $sanitizedUpdates[$cleanKey] = $cleanVal;
    }

    $seen = [];
    $newLines = [];
    foreach ($lines as $line) {
        $trimmed = trim((string)$line);
        if ($trimmed !== '' && !str_starts_with($trimmed, '#') && str_contains($trimmed, '=')) {
            $pos = strpos($trimmed, '=');
            $key = trim(substr($trimmed, 0, $pos));
            if (array_key_exists($key, $sanitizedUpdates)) {
                $val = $sanitizedUpdates[$key];
                $needsQuote = preg_match('/[\s#"\']/', $val) === 1;
                $formattedVal = $needsQuote ? ('"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $val) . '"') : $val;
                $newLines[] = $key . '=' . $formattedVal;
                $seen[$key] = true;
                continue;
            }
        }
        $newLines[] = $line;
    }

    foreach ($sanitizedUpdates as $key => $val) {
        if (!isset($seen[$key])) {
            $needsQuote = preg_match('/[\s#"\']/', $val) === 1;
            $formattedVal = $needsQuote ? ('"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $val) . '"') : $val;
            $newLines[] = $key . '=' . $formattedVal;
        }
    }

    $finalContent = rtrim(implode("\n", $newLines), "\n") . "\n";
    $written = @file_put_contents($envPath, $finalContent, LOCK_EX);
    if ($written === false) {
        return false;
    }
    @chmod($envPath, 0600);
    foreach ($sanitizedUpdates as $key => $val) {
        putenv("{$key}={$val}");
        $_ENV[$key] = $val;
    }
    return true;
}

function save_credential_key_locally(string $newSecret): bool
{
    $cleanSecret = str_replace(["\r", "\n", "\0"], '', trim($newSecret));
    if (strlen($cleanSecret) < 16) {
        return false;
    }
    $envSaved = write_local_env_vars(['KOMPAKBIMA_CREDENTIAL_KEY' => $cleanSecret]);
    if (!is_dir(STORAGE_DIR)) {
        @mkdir(STORAGE_DIR, 0750, true);
    }
    $keyFile = STORAGE_DIR . '/.credential.key';
    $keyHex = bin2hex(derive_credential_key_binary($cleanSecret));
    $fileSaved = @file_put_contents($keyFile, $keyHex, LOCK_EX) !== false;
    @chmod($keyFile, 0600);
    putenv("KOMPAKBIMA_CREDENTIAL_KEY={$cleanSecret}");
    $_ENV['KOMPAKBIMA_CREDENTIAL_KEY'] = $cleanSecret;
    return $envSaved || $fileSaved;
}

function encrypt_portal_password_with_key(string $plainText, string $keyBin): string
{
    if (!function_exists('openssl_encrypt') || strlen($keyBin) !== 32) {
        return '';
    }
    $iv = random_bytes(12);
    $tag = '';
    $cipherRaw = openssl_encrypt(
        $plainText,
        'aes-256-gcm',
        $keyBin,
        OPENSSL_RAW_DATA,
        $iv,
        $tag,
        '',
        16
    );
    if ($cipherRaw === false || strlen($tag) !== 16) {
        return '';
    }
    return bin2hex($iv) . ':' . bin2hex($tag) . ':' . bin2hex($cipherRaw);
}

function decrypt_portal_password_with_key(?string $payload, string $keyBin): ?string
{
    if (!$payload || !is_string($payload) || !function_exists('openssl_decrypt') || strlen($keyBin) !== 32) {
        return null;
    }
    $parts = explode(':', $payload);
    if (count($parts) !== 3) {
        return null;
    }
    if (!ctype_xdigit($parts[0]) || !ctype_xdigit($parts[1]) || !ctype_xdigit($parts[2])) {
        return null;
    }
    $iv = hex2bin($parts[0]);
    $tag = hex2bin($parts[1]);
    $cipherRaw = hex2bin($parts[2]);
    if ($iv === false || $tag === false || $cipherRaw === false || strlen($iv) !== 12 || strlen($tag) !== 16) {
        return null;
    }
    $plain = openssl_decrypt(
        $cipherRaw,
        'aes-256-gcm',
        $keyBin,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );
    return $plain === false ? null : $plain;
}

function encrypt_portal_password(string $plainText): string
{
    return encrypt_portal_password_with_key($plainText, get_credential_key_binary());
}

function decrypt_portal_password(?string $payload): ?string
{
    return decrypt_portal_password_with_key($payload, get_credential_key_binary());
}

function get_session_auth(): ?array
{
    start_kompakbima_session();
    $auth = $_SESSION['kompakbima_auth'] ?? null;
    if (!is_array($auth) || empty($auth['sub']) || empty($auth['role'])) {
        return null;
    }
    return $auth;
}

function get_webmaster_session(): ?array
{
    start_kompakbima_session();
    $wm = $_SESSION['ultraman_auth'] ?? null;
    if (!is_array($wm) || empty($wm['sub']) || ($wm['role'] ?? '') !== 'webmaster') {
        return null;
    }
    return $wm;
}

function set_webmaster_session(string $username): void
{
    start_kompakbima_session();
    session_regenerate_id(true);
    $_SESSION['ultraman_auth'] = [
        'sub' => $username,
        'role' => 'webmaster',
        'iat' => time(),
    ];
    send_kompakbima_session_cookie(session_id(), 60 * 60 * 12, true);
}

function clear_webmaster_session(): void
{
    start_kompakbima_session();
    unset($_SESSION['ultraman_auth']);
    session_regenerate_id(true);
    send_kompakbima_session_cookie(session_id(), 60 * 60 * 12, true);
}

function is_trusted_same_origin_request(): bool
{
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
        return true;
    }
    $candidateHosts = [];
    foreach (['HTTP_X_FORWARDED_HOST', 'HTTP_HOST'] as $hdrHost) {
        $val = $_SERVER[$hdrHost] ?? '';
        if ($val !== '') {
            $h = strtolower(trim(explode(',', (string)$val)[0]));
            if ($h !== '') {
                $candidateHosts[] = $h;
                $candidateHosts[] = preg_replace('/:\d+$/', '', $h) ?? $h;
            }
        }
    }
    $candidateHosts = array_values(array_unique($candidateHosts));
    if (empty($candidateHosts)) {
        return false;
    }
    foreach (['HTTP_ORIGIN', 'HTTP_REFERER'] as $hdr) {
        $val = $_SERVER[$hdr] ?? '';
        if ($val !== '') {
            $parsedHost = strtolower((string)parse_url($val, PHP_URL_HOST));
            $parsedPort = parse_url($val, PHP_URL_PORT);
            $full = $parsedPort ? ($parsedHost . ':' . $parsedPort) : $parsedHost;
            return in_array($full, $candidateHosts, true) || in_array($parsedHost, $candidateHosts, true);
        }
    }
    return false;
}

function is_trusted_same_origin_or_form(): bool
{
    if (is_trusted_same_origin_request()) {
        return true;
    }
    // Jika browser tidak mengirim Origin/Referer karena kebijakan privasi ketat, tetap lolos jika CSRF valid
    $hasOrigin = !empty($_SERVER['HTTP_ORIGIN']) || !empty($_SERVER['HTTP_REFERER']);
    return !$hasOrigin;
}

function set_session_auth(string $sub, string $role): void
{
    start_kompakbima_session();
    session_regenerate_id(true);
    $_SESSION['kompakbima_auth'] = [
        'sub' => $sub,
        'role' => $role,
        'iat' => time(),
    ];
    send_kompakbima_session_cookie(session_id(), 60 * 60 * 12, true);
}

function clear_session_auth(): void
{
    start_kompakbima_session();
    unset($_SESSION['kompakbima_auth']);
    session_regenerate_id(true);
    send_kompakbima_session_cookie('', 0, true);
}

function require_api_role(string $allowedRole): array
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (!in_array($method, ['GET', 'HEAD', 'OPTIONS'], true) && !is_trusted_same_origin_request()) {
        json_response(['error' => 'Permintaan lintas situs tidak diizinkan.'], 403);
    }
    $auth = get_session_auth();
    if (!$auth) {
        json_response(['error' => 'Silakan masuk terlebih dahulu.'], 401);
    }
    if ($auth['role'] !== $allowedRole) {
        json_response(['error' => 'Akses ditolak atau sesi telah berakhir.'], 403);
    }
    return $auth;
}

function json_response(array $data, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}
