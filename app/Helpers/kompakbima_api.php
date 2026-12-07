<?php
declare(strict_types=1);

function handle_kompakbima_api(string $method, string $path, KompakbimaModel $repo): never
{
    // GET /api/kompakbima/session
    if ($method === 'GET' && $path === '/api/kompakbima/session') {
        $auth = get_session_auth();
        if (!$auth) {
            json_response(['authenticated' => false]);
        }
        json_response([
            'authenticated' => true,
            'role' => $auth['role'],
            'sub' => $auth['sub'],
        ]);
    }

    // GET /api/kompakbima/settings
    if ($method === 'GET' && $path === '/api/kompakbima/settings') {
        $settings = $repo->getSettings();
        $settings['examLink'] = '';
        json_response($settings);
    }

    // GET|HEAD /api/kompakbima/partner-logo
    if (in_array($method, ['GET', 'HEAD'], true) && $path === '/api/kompakbima/partner-logo') {
        $ev = function_exists('get_event_by_slug') ? get_event_by_slug('kompakbima', true) : null;
        $logoRaw = trim((string)($ev['partner']['logoUrl'] ?? ''));
        if ($logoRaw === '') {
            http_response_code(404);
            exit;
        }
        $allowedMimes = ['image/png', 'image/jpeg', 'image/webp', 'image/gif'];

        if (!preg_match('#^https?://#i', $logoRaw)) {
            $rel = ltrim($logoRaw, '/');
            if (!str_starts_with($rel, 'assets/') || str_contains($rel, '..') || str_contains($rel, '\\')) {
                http_response_code(404);
                exit;
            }
            $assetsRoot = realpath(BASE_DIR . '/assets');
            $candidate = realpath(BASE_DIR . '/' . $rel);
            if ($assetsRoot === false || $candidate === false || !str_starts_with($candidate, $assetsRoot . DIRECTORY_SEPARATOR) || !is_file($candidate)) {
                http_response_code(404);
                exit;
            }
            $bytes = file_get_contents($candidate);
            $info = is_string($bytes) ? @getimagesizefromstring($bytes) : false;
            $mime = is_array($info) ? ($info['mime'] ?? '') : '';
            if (!is_string($bytes) || !in_array($mime, $allowedMimes, true)) {
                http_response_code(415);
                exit;
            }
            header('Content-Type: ' . $mime);
            header('Content-Length: ' . strlen($bytes));
            header('Cache-Control: public, max-age=300');
            if ($method !== 'HEAD') {
                echo $bytes;
            }
            exit;
        }

        if (!validate_safe_http_url($logoRaw)) {
            http_response_code(400);
            exit;
        }

        $cacheMetaFile = STORAGE_DIR . '/partner-logo-cache.json';
        $cacheBinFile = STORAGE_DIR . '/partner-logo-cache.bin';
        $staleMatch = null;
        if (is_file($cacheMetaFile) && is_file($cacheBinFile)) {
            $meta = json_decode((string)file_get_contents($cacheMetaFile), true);
            if (is_array($meta) && ($meta['url'] ?? '') === $logoRaw && in_array($meta['mime'] ?? '', $allowedMimes, true)) {
                $cachedBytes = file_get_contents($cacheBinFile);
                if (is_string($cachedBytes) && $cachedBytes !== '') {
                    $staleMatch = ['mime' => (string)$meta['mime'], 'bytes' => $cachedBytes];
                    if ((time() - (int)($meta['ts'] ?? 0)) < 3600) {
                        header('Content-Type: ' . $staleMatch['mime']);
                        header('Content-Length: ' . strlen($staleMatch['bytes']));
                        header('Cache-Control: public, max-age=300');
                        if ($method !== 'HEAD') {
                            echo $staleMatch['bytes'];
                        }
                        exit;
                    }
                }
            }
        }

        $host = strtolower((string)(parse_url($logoRaw, PHP_URL_HOST) ?? ''));
        $hostBlocked = ($host === '' || $host === 'localhost' || str_ends_with($host, '.local'));
        if (!$hostBlocked) {
            $ips = @gethostbynamel($host);
            if (is_array($ips)) {
                foreach ($ips as $ip) {
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                        $hostBlocked = true;
                        break;
                    }
                }
            }
        }

        $bytes = false;
        if (!$hostBlocked) {
            if (function_exists('curl_init')) {
                $ch = curl_init($logoRaw);
                if ($ch !== false) {
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_FOLLOWLOCATION => false,
                        CURLOPT_TIMEOUT => 6,
                        CURLOPT_CONNECTTIMEOUT => 4,
                        CURLOPT_USERAGENT => 'KOMPAKBIMA-Portal/1.0',
                        CURLOPT_MAXFILESIZE => 3145728,
                    ]);
                    $res = curl_exec($ch);
                    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    if (is_string($res) && $code >= 200 && $code < 300) {
                        $bytes = $res;
                    }
                }
            } elseif (ini_get('allow_url_fopen')) {
                $ctx = stream_context_create([
                    'http' => [
                        'method' => 'GET',
                        'timeout' => 6,
                        'follow_location' => 0,
                        'header' => "User-Agent: KOMPAKBIMA-Portal/1.0\r\n",
                    ],
                ]);
                $res = @file_get_contents($logoRaw, false, $ctx, 0, 3145729);
                if (is_string($res) && strlen($res) <= 3145728) {
                    $bytes = $res;
                }
            }
        }

        if (!is_string($bytes) || $bytes === '' || strlen($bytes) > 3145728) {
            if ($staleMatch !== null) {
                header('Content-Type: ' . $staleMatch['mime']);
                header('Content-Length: ' . strlen($staleMatch['bytes']));
                header('Cache-Control: public, max-age=300');
                if ($method !== 'HEAD') {
                    echo $staleMatch['bytes'];
                }
                exit;
            }
            http_response_code($hostBlocked ? 403 : 502);
            exit;
        }
        $info = @getimagesizefromstring($bytes);
        $mime = is_array($info) ? ($info['mime'] ?? '') : '';
        if (!in_array($mime, $allowedMimes, true)) {
            http_response_code(415);
            exit;
        }
        if (is_dir(STORAGE_DIR)) {
            @file_put_contents($cacheBinFile, $bytes, LOCK_EX);
            @file_put_contents($cacheMetaFile, json_encode(['url' => $logoRaw, 'mime' => $mime, 'ts' => time()]), LOCK_EX);
        }
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . strlen($bytes));
        header('Cache-Control: public, max-age=300');
        if ($method !== 'HEAD') {
            echo $bytes;
        }
        exit;
    }

    // POST /api/kompakbima/register/mandiri
    if ($method === 'POST' && $path === '/api/kompakbima/register/mandiri') {
        $settings = $repo->getSettings();
        if (!$settings['registrationOpen']) {
            json_response(['error' => 'Pendaftaran KOMPAKBIMA sedang ditutup oleh panitia.'], 403);
        }
        $body = read_json_body();
        $biodata = validate_biodata($body['biodata'] ?? $body);
        if ($biodata === null) {
            json_response(['error' => 'Semua kolom wajib (Nama, Alamat, Tempat Lahir, Tanggal Lahir, Asal Sekolah, Nama Orang Tua/Guru, No. HP) harus diisi dengan benar.'], 400);
        }
        $proof = null;
        if (!empty($body['paymentProof'])) {
            $proof = validate_payment_proof($body['paymentProof']);
            if ($proof === null) {
                json_response(['error' => 'Format bukti pembayaran harus JPG, PNG, atau PDF dengan ukuran maksimal 2,5 MB.'], 400);
            }
        }
        $receipt = $repo->registerMandiri($biodata, $proof);
        set_session_auth($receipt['participant']['id'], 'peserta');
        json_response([
            'role' => 'peserta',
            'receipt' => $receipt,
            'examSettings' => $repo->getPublicExamSettingsForStudent(),
        ], 201);
    }

    // POST /api/kompakbima/register/kolektif
    if ($method === 'POST' && $path === '/api/kompakbima/register/kolektif') {
        $settings = $repo->getSettings();
        if (!$settings['registrationOpen']) {
            json_response(['error' => 'Pendaftaran KOMPAKBIMA sedang ditutup oleh panitia.'], 403);
        }
        $body = read_json_body();
        $namaGuru = sanitize_text($body['namaGuru'] ?? '', 150);
        $asalSekolah = sanitize_text($body['asalSekolah'] ?? '', 150);
        $noHpGuru = sanitize_text($body['noHpGuru'] ?? '', 32);
        $preferredUsername = sanitize_text($body['preferredUsername'] ?? '', 40);
        $customPassword = is_string($body['customPassword'] ?? null) ? $body['customPassword'] : '';
        $rawRows = is_array($body['rows'] ?? null) ? $body['rows'] : [];

        if ($namaGuru === '' || $asalSekolah === '' || $noHpGuru === '') {
            json_response(['error' => 'Data Guru Penanggung Jawab (Nama, Asal Sekolah, dan No. HP) wajib dilengkapi.'], 400);
        }
        if (count($rawRows) === 0 || count($rawRows) > 300) {
            json_response(['error' => 'Daftar peserta dari file .xlsx harus berisi minimal 1 dan maksimal 300 baris.'], 400);
        }

        $validatedRows = [];
        foreach ($rawRows as $idx => $rawRow) {
            $parsed = validate_biodata($rawRow);
            if ($parsed === null) {
                $rowNum = $idx + 1;
                json_response(['error' => "Baris peserta ke-{$rowNum} belum lengkap. Pastikan seluruh kolom wajib terisi."], 400);
            }
            $validatedRows[] = $parsed;
        }

        $result = $repo->registerKolektif([
            'namaGuru' => $namaGuru,
            'asalSekolah' => $asalSekolah,
            'noHpGuru' => $noHpGuru,
            'preferredUsername' => $preferredUsername,
            'customPassword' => $customPassword,
            'rows' => $validatedRows,
        ]);
        set_session_auth($result['coordinator']['id'], 'koordinator');
        json_response(array_merge(['role' => 'koordinator'], $result), 201);
    }

    // POST /api/kompakbima/login
    if ($method === 'POST' && $path === '/api/kompakbima/login') {
        $body = read_json_body();
        $username = sanitize_text($body['username'] ?? '', 80);
        $password = is_string($body['password'] ?? null) ? $body['password'] : '';
        if ($username === '' || $password === '') {
            json_response(['error' => 'Username dan password wajib diisi.'], 400);
        }
        $authResult = $repo->authenticatePortal($username, $password);
        if ($authResult === null) {
            json_response(['error' => 'Username atau password tidak sesuai.'], 401);
        }
        if ($authResult['role'] === 'koordinator') {
            set_session_auth($authResult['coordinator']['id'], 'koordinator');
            json_response([
                'role' => 'koordinator',
                'coordinator' => $authResult['coordinator'],
            ]);
        }
        set_session_auth($authResult['participant']['id'], 'peserta');
        json_response([
            'role' => 'peserta',
            'participant' => $authResult['participant'],
            'examSettings' => $repo->getPublicExamSettingsForStudent(),
        ]);
    }

    // POST /api/kompakbima/logout
    if ($method === 'POST' && $path === '/api/kompakbima/logout') {
        if (get_session_auth() !== null && !is_trusted_same_origin_request()) {
            json_response(['error' => 'Permintaan lintas situs tidak diizinkan.'], 403);
        }
        clear_session_auth();
        json_response(['ok' => true]);
    }

    // ---- PESERTA ROUTES ----
    if ($method === 'GET' && $path === '/api/kompakbima/peserta/me') {
        $auth = require_api_role('peserta');
        $participant = $repo->getParticipantById($auth['sub']);
        if (!$participant) {
            json_response(['error' => 'Data peserta tidak ditemukan.'], 404);
        }
        json_response([
            'participant' => $participant,
            'settings' => $repo->getSettings(),
            'examSettings' => $repo->getPublicExamSettingsForStudent(),
        ]);
    }

    if ($method === 'PATCH' && $path === '/api/kompakbima/peserta/me') {
        $auth = require_api_role('peserta');
        $biodata = validate_biodata(read_json_body());
        if ($biodata === null) {
            json_response(['error' => 'Semua kolom biodata wajib diisi dengan lengkap.'], 400);
        }
        $updated = $repo->updateParticipantBiodata($auth['sub'], $biodata);
        if (!$updated) {
            json_response(['error' => 'Data peserta tidak ditemukan.'], 404);
        }
        json_response(['participant' => $updated]);
    }

    if ($method === 'POST' && $path === '/api/kompakbima/peserta/me/payment') {
        $auth = require_api_role('peserta');
        $body = read_json_body();
        $proof = validate_payment_proof($body['paymentProof'] ?? $body);
        if ($proof === null) {
            json_response(['error' => 'File bukti pembayaran harus berupa JPG, PNG, atau PDF maksimal 2,5 MB.'], 400);
        }
        $updated = $repo->uploadPaymentProofForParticipants([$auth['sub']], $proof);
        if (count($updated) === 0) {
            json_response(['error' => 'Data peserta tidak ditemukan.'], 404);
        }
        json_response(['participant' => $updated[0]]);
    }

    if ($method === 'POST' && $path === '/api/kompakbima/peserta/me/pdf-downloaded') {
        $auth = require_api_role('peserta');
        $updated = $repo->markPdfDownloaded([$auth['sub']]);
        if (count($updated) === 0) {
            json_response(['error' => 'Data peserta tidak ditemukan.'], 404);
        }
        json_response(['participant' => $updated[0]]);
    }

    // ---- KOORDINATOR ROUTES (NO EXAM LINK EXPOSED!) ----
    if ($method === 'GET' && $path === '/api/kompakbima/koordinator/workspace') {
        $auth = require_api_role('koordinator');
        $workspace = $repo->getCoordinatorWorkspace($auth['sub']);
        if (!$workspace) {
            json_response(['error' => 'Data koordinator tidak ditemukan.'], 404);
        }
        $settings = $repo->getSettings();
        $settings['examLink'] = '';
        $settings['examLinkEnabled'] = false;
        json_response(array_merge($workspace, ['settings' => $settings]));
    }

    if ($method === 'POST' && $path === '/api/kompakbima/koordinator/participants/batch') {
        $auth = require_api_role('koordinator');
        $settings = $repo->getSettings();
        if (!$settings['registrationOpen']) {
            json_response(['error' => 'Penambahan peserta ditutup oleh panitia.'], 403);
        }
        $body = read_json_body();
        $rawRows = is_array($body['rows'] ?? null) ? $body['rows'] : [];
        if (count($rawRows) === 0 || count($rawRows) > 200) {
            json_response(['error' => 'Minimal 1 dan maksimal 200 baris peserta per unggahan.'], 400);
        }
        $validatedRows = [];
        foreach ($rawRows as $idx => $rawRow) {
            $parsed = validate_biodata($rawRow);
            if ($parsed === null) {
                $rowNum = $idx + 1;
                json_response(['error' => "Baris ke-{$rowNum} tidak lengkap."], 400);
            }
            $validatedRows[] = $parsed;
        }
        $receipts = $repo->addCollectiveParticipants($auth['sub'], $validatedRows);
        if ($receipts === null) {
            json_response(['error' => 'Akun koordinator tidak ditemukan.'], 404);
        }
        json_response(['receipts' => $receipts], 201);
    }

    if ($method === 'PATCH' && preg_match('#^/api/kompakbima/koordinator/participants/([a-f0-9]+)$#', $path, $m)) {
        $auth = require_api_role('koordinator');
        $biodata = validate_biodata(read_json_body());
        if ($biodata === null) {
            json_response(['error' => 'Semua kolom biodata wajib diisi.'], 400);
        }
        $updated = $repo->updateParticipantBiodata($m[1], $biodata, $auth['sub']);
        if (!$updated) {
            json_response(['error' => 'Peserta tidak ditemukan atau bukan binaan Anda.'], 404);
        }
        json_response(['participant' => $updated]);
    }

    if ($method === 'POST' && $path === '/api/kompakbima/koordinator/payment') {
        $auth = require_api_role('koordinator');
        $body = read_json_body();
        $ids = array_values(array_filter($body['participantIds'] ?? [], 'is_string'));
        if (count($ids) === 0) {
            json_response(['error' => 'Pilih minimal 1 peserta untuk unggah bukti pembayaran.'], 400);
        }
        $proof = validate_payment_proof($body['paymentProof'] ?? null);
        if ($proof === null) {
            json_response(['error' => 'Bukti pembayaran harus berformat JPG, PNG, atau PDF maksimal 2,5 MB.'], 400);
        }
        $updated = $repo->uploadPaymentProofForParticipants($ids, $proof, $auth['sub']);
        json_response(['updated' => $updated]);
    }

    if ($method === 'POST' && $path === '/api/kompakbima/koordinator/pdf-downloaded') {
        $auth = require_api_role('koordinator');
        $body = read_json_body();
        $ids = array_values(array_filter($body['participantIds'] ?? [], 'is_string'));
        $updated = $repo->markPdfDownloaded($ids, $auth['sub']);
        json_response(['updated' => $updated]);
    }

    if ($method === 'POST' && preg_match('#^/api/kompakbima/koordinator/participants/([a-f0-9]+)/reset-password$#', $path, $m)) {
        $auth = require_api_role('koordinator');
        $res = $repo->resetCollectiveParticipantPassword($m[1], $auth['sub']);
        if (!$res) {
            json_response(['error' => 'Peserta tidak ditemukan atau bukan binaan Anda.'], 404);
        }
        json_response($res);
    }

    // ---- ADMIN ROUTES ----
    if ($method === 'POST' && $path === '/api/kompakbima/admin/claim') {
        if (!is_trusted_same_origin_request()) {
            json_response(['error' => 'Permintaan lintas situs tidak diizinkan.'], 403);
        }
        if ($repo->isAdminClaimed()) {
            json_response(['error' => 'Akun Admin Panitia KOMPAKBIMA sudah diaktifkan sebelumnya. Silakan login menggunakan password Anda.'], 409);
        }
        $body = read_json_body();
        $username = sanitize_text($body['username'] ?? '', 60);
        $password = is_string($body['password'] ?? null) ? $body['password'] : '';
        $passwordConfirm = is_string($body['passwordConfirm'] ?? null) ? $body['passwordConfirm'] : '';
        if ($username === '' || strlen($password) < 6) {
            json_response(['error' => 'Username wajib diisi dan password minimal 6 karakter.'], 400);
        }
        if (!hash_equals($password, $passwordConfirm)) {
            json_response(['error' => 'Konfirmasi password tidak cocok.'], 400);
        }
        if (!$repo->claimFirstRunAdminCredentials($username, $password)) {
            json_response(['error' => 'Gagal mengaktifkan kredensial Admin KOMPAKBIMA.'], 409);
        }
        set_session_auth('admin-panitia', 'admin');
        json_response(['role' => 'admin'], 201);
    }

    if ($method === 'POST' && $path === '/api/kompakbima/admin/login') {
        if (!is_trusted_same_origin_request()) {
            json_response(['error' => 'Permintaan lintas situs tidak diizinkan.'], 403);
        }
        if (!$repo->isAdminClaimed()) {
            json_response(['error' => 'Password Admin Panitia KOMPAKBIMA belum dibuat. Silakan aktifkan terlebih dahulu pada halaman login admin.'], 403);
        }
        $body = read_json_body();
        $username = sanitize_text($body['username'] ?? '', 80);
        $password = is_string($body['password'] ?? null) ? $body['password'] : '';
        if ($username === '' || $password === '' || !$repo->verifyAdminCredentials($username, $password)) {
            json_response(['error' => 'Username atau password admin tidak sesuai.'], 401);
        }
        set_session_auth('admin-panitia', 'admin');
        json_response(['role' => 'admin']);
    }

    if ($method === 'GET' && $path === '/api/kompakbima/admin/overview') {
        require_api_role('admin');
        json_response($repo->getAdminOverview());
    }

    if ($method === 'PATCH' && preg_match('#^/api/kompakbima/admin/participants/([a-f0-9]+)/verify$#', $path, $m)) {
        require_api_role('admin');
        $body = read_json_body();
        $updated = $repo->adminUpdateVerification($m[1], $body);
        if (!$updated) {
            json_response(['error' => 'Peserta tidak ditemukan.'], 404);
        }
        json_response(['participant' => $updated]);
    }

    if ($method === 'PATCH' && preg_match('#^/api/kompakbima/admin/participants/([a-f0-9]+)$#', $path, $m)) {
        require_api_role('admin');
        $body = read_json_body();
        $biodata = validate_biodata($body);
        if ($biodata === null) {
            json_response(['error' => 'Semua kolom biodata (termasuk Tempat & Tanggal Lahir) wajib diisi dengan benar.'], 400);
        }
        $updated = $repo->adminUpdateParticipant($m[1], $biodata, $body);
        if (!$updated) {
            json_response(['error' => 'Peserta tidak ditemukan.'], 404);
        }
        json_response(['participant' => $updated]);
    }

    if ($method === 'DELETE' && preg_match('#^/api/kompakbima/admin/participants/([a-f0-9]+)$#', $path, $m)) {
        require_api_role('admin');
        if (!$repo->adminDeleteParticipant($m[1])) {
            json_response(['error' => 'Peserta tidak ditemukan.'], 404);
        }
        json_response(['deleted' => true]);
    }

    if ($method === 'POST' && preg_match('#^/api/kompakbima/admin/participants/([a-f0-9]+)/reset-password$#', $path, $m)) {
        require_api_role('admin');
        $res = $repo->adminResetParticipantPassword($m[1]);
        if (!$res) {
            json_response(['error' => 'Peserta tidak ditemukan.'], 404);
        }
        json_response($res);
    }

    if ($method === 'POST' && preg_match('#^/api/kompakbima/admin/coordinators/([a-f0-9]+)/reset-password$#', $path, $m)) {
        require_api_role('admin');
        $res = $repo->adminResetCoordinatorPassword($m[1]);
        if (!$res) {
            json_response(['error' => 'Koordinator tidak ditemukan.'], 404);
        }
        json_response($res);
    }

    if ($method === 'POST' && $path === '/api/kompakbima/admin/pdf-downloaded') {
        require_api_role('admin');
        $body = read_json_body();
        $ids = array_values(array_filter($body['participantIds'] ?? [], 'is_string'));
        json_response(['updated' => $repo->markPdfDownloaded($ids)]);
    }

    if ($method === 'POST' && $path === '/api/kompakbima/admin/import/test-credentials') {
        require_api_role('admin');
        $body = read_json_body();
        $rawRows = is_array($body['rows'] ?? null) ? $body['rows'] : [];
        if (count($rawRows) === 0 || count($rawRows) > 2000) {
            json_response(['error' => 'File harus berisi antara 1 hingga 2000 baris data.'], 400);
        }
        json_response($repo->adminImportTestCredentials($rawRows));
    }

    if ($method === 'POST' && $path === '/api/kompakbima/admin/import/rankings') {
        require_api_role('admin');
        $body = read_json_body();
        $rawRows = is_array($body['rows'] ?? null) ? $body['rows'] : [];
        if (count($rawRows) === 0 || count($rawRows) > 2000) {
            json_response(['error' => 'File harus berisi antara 1 hingga 2000 baris peringkat.'], 400);
        }
        json_response($repo->adminImportRankings($rawRows));
    }

    if ($method === 'POST' && $path === '/api/kompakbima/admin/certificate/upload-image') {
        require_api_role('admin');
        $body = read_json_body();
        $dataUrl = is_string($body['dataUrl'] ?? null) ? trim($body['dataUrl']) : '';
        $slot = sanitize_slug((string)($body['slot'] ?? 'cert-asset'));
        if ($dataUrl === '' || !validate_safe_image_source($dataUrl)) {
            json_response(['error' => 'Format gambar harus PNG, JPG, WebP, atau SVG (maksimal 2,5 MB).'], 400);
        }
        $savedPath = save_certificate_image_data_url($dataUrl, 'cert-' . ($slot ?: 'asset'));
        if ($savedPath === null) {
            json_response(['error' => 'Gagal menyimpan file gambar sertifikat.'], 400);
        }
        json_response(['url' => $savedPath]);
    }

    if ($method === 'PATCH' && $path === '/api/kompakbima/admin/settings') {
        require_api_role('admin');
        $body = read_json_body();
        if (isset($body['examLink']) && is_string($body['examLink']) && !validate_safe_http_url(trim($body['examLink']))) {
            json_response(['error' => 'Link ujian harus diawali dengan https:// atau http://'], 400);
        }
        json_response(['settings' => $repo->adminUpdateSettings($body)]);
    }

    json_response(['error' => 'Endpoint API tidak ditemukan.'], 404);
}
