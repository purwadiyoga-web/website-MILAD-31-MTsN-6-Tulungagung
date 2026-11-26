<?php
declare(strict_types=1);

function start_kompakbima_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

    session_name('KOMPAKBIMA_SESSID');
    session_set_cookie_params([
        'lifetime' => 60 * 60 * 12,
        'path' => BASE_URL === '' ? '/' : BASE_URL . '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $isHttps,
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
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

function get_credential_key_binary(): string
{
    $configured = env_val('KOMPAKBIMA_CREDENTIAL_KEY');
    if (strlen($configured) >= 16) {
        return hash('sha256', $configured, true);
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

function encrypt_portal_password(string $plainText): string
{
    if (!function_exists('openssl_encrypt')) {
        return '';
    }
    $iv = random_bytes(12);
    $tag = '';
    $cipherRaw = openssl_encrypt(
        $plainText,
        'aes-256-gcm',
        get_credential_key_binary(),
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

function decrypt_portal_password(?string $payload): ?string
{
    if (!$payload || !is_string($payload) || !function_exists('openssl_decrypt')) {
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
        get_credential_key_binary(),
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );
    return $plain === false ? null : $plain;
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

function set_session_auth(string $sub, string $role): void
{
    start_kompakbima_session();
    session_regenerate_id(true);
    $_SESSION['kompakbima_auth'] = [
        'sub' => $sub,
        'role' => $role,
        'iat' => time(),
    ];
}

function clear_session_auth(): void
{
    start_kompakbima_session();
    unset($_SESSION['kompakbima_auth']);
    session_regenerate_id(true);
}

function require_api_role(string $allowedRole): array
{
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
