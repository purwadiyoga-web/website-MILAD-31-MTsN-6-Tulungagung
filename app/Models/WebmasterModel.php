<?php
declare(strict_types=1);

/**
 * WebmasterModel — Penyimpanan & Manajemen Pengaturan Situs + Daftar Event MILAD.
 * Mendukung mode JSON (storage/webmaster-config.json) dan MySQL PDO (kompakbima_webmaster_config).
 */
class WebmasterModel
{
    private string $driver;
    private ?PDO $pdo = null;

    public function __construct()
    {
        $driver = strtolower(env_val('KOMPAKBIMA_DB_DRIVER', 'json'));
        $this->driver = ($driver === 'mysql' && extension_loaded('pdo_mysql')) ? 'mysql' : 'json';
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    private function getPdo(): PDO
    {
        if ($this->pdo !== null) {
            return $this->pdo;
        }
        $host = env_val('DB_HOST', '127.0.0.1');
        $port = env_val('DB_PORT', '3306');
        $dbName = env_val('DB_NAME', 'ppdb_mtsn6ta');
        $user = env_val('DB_USER', 'root');
        $pass = env_val('DB_PASS', '');

        $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        // Auto-ensure table exists so upgrade MySQL tidak error meski belum re-import schema.sql
        $this->pdo->exec(
            "CREATE TABLE IF NOT EXISTS kompakbima_webmaster_config (
                id VARCHAR(32) NOT NULL PRIMARY KEY,
                site_json LONGTEXT NOT NULL,
                events_json LONGTEXT NOT NULL,
                webmaster_username VARCHAR(80) NOT NULL DEFAULT 'ultraman',
                webmaster_passcode_hash TEXT NULL,
                credential_key VARCHAR(255) NULL DEFAULT '',
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        try {
            $colCheck = $this->pdo->query("SHOW COLUMNS FROM kompakbima_webmaster_config LIKE 'credential_key'")->fetch();
            if (!$colCheck) {
                $this->pdo->exec("ALTER TABLE kompakbima_webmaster_config ADD COLUMN credential_key VARCHAR(255) NULL DEFAULT '' AFTER webmaster_passcode_hash");
            }
        } catch (Throwable $e) {
        }

        return $this->pdo;
    }

    public static function getDefaultSiteConfig(): array
    {
        return [
            'schoolName' => 'MTsN 6 Tulungagung',
            'miladNumber' => 31,
            'eventName' => 'MILAD KE-31 MTsN 6 TULUNGAGUNG',
            'editionLabel' => 'Milad Ke-31',
            'year' => '2026/2027',
            'heroHeadline' => "MILAD KE-31\nMTsN 6\nTULUNGAGUNG.",
            'heroSubtitle' => 'Temukan petunjuk teknis (Juknis), brosur resmi, jadwal pelaksanaan, dan tautan pendaftaran untuk setiap cabang lomba MILAD Ke-31.',
            'city' => 'Tulungagung, Jawa Timur',
            'address' => 'Jl. Raya Dahlia No. 36, Karangrejo, Tulungagung',
            'secretariatContactPerson' => 'Bapak Komari',
            'secretariatPhone' => '085856937701',
            'secretariatWhatsappUrl' => 'https://wa.me/6285856937701',
            'secretariatContactPerson2' => 'Bu Efi Zuliantika',
            'secretariatPhone2' => '085232883171',
            'secretariatWhatsappUrl2' => 'https://wa.me/6285232883171',
            'secretariatEmail' => 'milad31@mtsn6tulungagung.sch.id',
            'instagramHandle' => '@mtsn6tulungagung',
            'officialWebsite' => 'https://mtsn6tulungagung.sch.id',
            'websiteNote' => 'Portal Resmi Rangkaian Lomba MILAD Ke-31 MTsN 6 Tulungagung',
            'logoUrl' => 'assets/images/logo-milad-31.png',
            'whatsappGroupLabel' => 'Grup WA Informasi Resmi & Pembina MILAD',
            'whatsappGroupUrl' => '',
            'whatsappGroupEnabled' => false,
            'announcementEnabled' => false,
            'announcementText' => '',
            'updatedAt' => gmdate('c'),
        ];
    }

    public static function getDefaultEvents(): array
    {
        return require BASE_DIR . '/app/Config/DefaultEvents.php';
    }

    private function createInitialState(): array
    {
        return [
            'site' => self::getDefaultSiteConfig(),
            'events' => $this->normalizeEvents(self::getDefaultEvents()),
            'webmaster' => [
                'username' => 'ultraman',
                'claimedPasscodeHash' => '',
                'claimedAt' => null,
            ],
            'updatedAt' => gmdate('c'),
        ];
    }

    private function normalizeSiteConfig(array $site): array
    {
        $merged = array_merge(self::getDefaultSiteConfig(), $site);
        $merged['miladNumber'] = max(1, (int)($merged['miladNumber'] ?? 31));
        $merged['secretariatWhatsappUrl'] = format_whatsapp_url((string)($merged['secretariatPhone'] ?? ''));
        $phone2 = trim((string)($merged['secretariatPhone2'] ?? ''));
        $merged['secretariatWhatsappUrl2'] = $phone2 !== '' ? format_whatsapp_url($phone2) : '';
        $siteUrl = trim((string)($merged['officialWebsite'] ?? 'https://mtsn6tulungagung.sch.id'));
        if ($siteUrl !== '' && !preg_match('#^https?://#i', $siteUrl)) {
            $siteUrl = 'https://' . ltrim($siteUrl, '/');
        }
        $merged['officialWebsite'] = validate_safe_http_url($siteUrl) ? $siteUrl : 'https://mtsn6tulungagung.sch.id';
        $merged['whatsappGroupEnabled'] = !empty($merged['whatsappGroupEnabled']) && !empty($merged['whatsappGroupUrl']);
        $merged['announcementEnabled'] = !empty($merged['announcementEnabled']) && trim((string)($merged['announcementText'] ?? '')) !== '';
        return $merged;
    }

    private function normalizeEvent(array $ev): array
    {
        $slug = sanitize_slug((string)($ev['slug'] ?? $ev['id'] ?? 'event'));
        if ($slug === '') {
            $slug = 'event-' . substr(bin2hex(random_bytes(3)), 0, 6);
        }
        $isStandalone = !empty($ev['isStandalonePortal']);
        $regStatus = $ev['registrationStatus'] ?? (($ev['status'] ?? 'open') === 'open' ? 'open' : 'upcoming');
        if (!in_array($regStatus, ['open', 'closed', 'upcoming'], true)) {
            $regStatus = 'open';
        }

        $autoSchedule = !empty($ev['registration']['autoScheduleEnabled'] ?? $ev['autoScheduleEnabled'] ?? false);
        $autoOpen = trim((string)($ev['registration']['autoOpenAt'] ?? $ev['autoOpenAt'] ?? ''));
        $autoClose = trim((string)($ev['registration']['autoCloseAt'] ?? $ev['autoCloseAt'] ?? ''));

        if ($autoSchedule) {
            $now = time();
            $openTs = $autoOpen !== '' ? strtotime($autoOpen) : false;
            $closeTs = $autoClose !== '' ? strtotime($autoClose) : false;
            if ($openTs !== false && $now < $openTs) {
                $regStatus = 'upcoming';
            } elseif ($closeTs !== false && $now > $closeTs) {
                $regStatus = 'closed';
            } elseif ($openTs !== false && $closeTs !== false && $now >= $openTs && $now <= $closeTs) {
                $regStatus = 'open';
            } elseif ($openTs !== false && $closeTs === false && $now >= $openTs) {
                $regStatus = 'open';
            } elseif ($openTs === false && $closeTs !== false && $now <= $closeTs) {
                $regStatus = 'open';
            }
        }
        $execStatus = $ev['executionStatus'] ?? 'upcoming';
        if (!in_array($execStatus, ['upcoming', 'ongoing', 'paused', 'finished'], true)) {
            $execStatus = 'upcoming';
        }

        $cpPhone = (string)($ev['registration']['contactPersonPhone'] ?? '');
        $evTitle = (string)($ev['title'] ?? 'Cabang Lomba');
        $waPrefill = "Assalamualaikum, saya ingin bertanya tentang {$evTitle} MTsN 6 Tulungagung";

        return [
            'id' => (string)($ev['id'] ?? $slug),
            'slug' => $slug,
            'routePath' => $isStandalone ? '/kompakbima' : '/event/' . $slug,
            'isStandalonePortal' => $isStandalone,
            'isVisible' => array_key_exists('isVisible', $ev) ? (bool)$ev['isVisible'] : true,
            'status' => $regStatus === 'upcoming' ? 'coming-soon' : 'open',
            'registrationStatus' => $regStatus,
            'executionStatus' => $execStatus,
            'title' => $evTitle,
            'shortTitle' => (string)($ev['shortTitle'] ?? $evTitle),
            'category' => (string)($ev['category'] ?? 'Perlombaan'),
            'level' => (string)($ev['level'] ?? 'SD/MI Sederajat'),
            'format' => (string)($ev['format'] ?? 'Umum'),
            'summary' => (string)($ev['summary'] ?? ''),
            'description' => (string)($ev['description'] ?? ''),
            'iconKey' => (string)($ev['iconKey'] ?? 'trophy'),
            'schedule' => [
                'registrationPeriod' => (string)($ev['schedule']['registrationPeriod'] ?? '-'),
                'technicalMeeting' => (string)($ev['schedule']['technicalMeeting'] ?? '-'),
                'competitionDate' => (string)($ev['schedule']['competitionDate'] ?? '-'),
                'venue' => (string)($ev['schedule']['venue'] ?? 'Kampus MTsN 6 Tulungagung'),
                'quota' => (string)($ev['schedule']['quota'] ?? 'Terbuka'),
            ],
            'registration' => [
                'googleFormUrl' => (string)($ev['registration']['googleFormUrl'] ?? ''),
                'isFormLive' => !empty($ev['registration']['googleFormUrl']) && ($ev['registration']['isFormLive'] ?? true),
                'fee' => (string)($ev['registration']['fee'] ?? 'Gratis / Mengikuti Ketentuan'),
                'contactPersonName' => (string)($ev['registration']['contactPersonName'] ?? 'Panitia Lomba'),
                'contactPersonPhone' => $cpPhone,
                'whatsappUrl' => !empty($ev['registration']['whatsappUrl']) && $cpPhone === ''
                    ? (string)$ev['registration']['whatsappUrl']
                    : format_whatsapp_url($cpPhone, $waPrefill),
                'whatsappGroupLabel' => (string)($ev['registration']['whatsappGroupLabel'] ?? 'Grup WA Peserta & Pembina'),
                'whatsappGroupUrl' => (string)($ev['registration']['whatsappGroupUrl'] ?? ''),
                'quickSteps' => array_values(array_filter(array_map('strval', (array)($ev['registration']['quickSteps'] ?? [])), fn($s) => trim($s) !== '')),
                'autoScheduleEnabled' => $autoSchedule,
                'autoOpenAt' => $autoOpen,
                'autoCloseAt' => $autoClose,
            ],
            'juknis' => [
                'documentCode' => (string)($ev['juknis']['documentCode'] ?? ('JUKNIS-' . strtoupper(substr($slug, 0, 6)))),
                'lastUpdated' => (string)($ev['juknis']['lastUpdated'] ?? 'Dokumen Resmi'),
                'isJuknisReady' => !empty($ev['juknis']['isJuknisReady']) || !empty($ev['juknis']['pdfUrl']),
                'pdfUrl' => (string)($ev['juknis']['pdfUrl'] ?? ''),
                'pdfFileName' => (string)($ev['juknis']['pdfFileName'] ?? ('Juknis-' . $slug . '.pdf')),
                'generalRules' => is_array($ev['juknis']['generalRules'] ?? null) ? $ev['juknis']['generalRules'] : [],
                'scoringCriteria' => is_array($ev['juknis']['scoringCriteria'] ?? null) ? $ev['juknis']['scoringCriteria'] : [],
                'prizes' => is_array($ev['juknis']['prizes'] ?? null) ? $ev['juknis']['prizes'] : [],
            ],
            'brosur' => [
                'headline' => (string)($ev['brosur']['headline'] ?? $evTitle),
                'subheadline' => (string)($ev['brosur']['subheadline'] ?? ''),
                'highlights' => array_values(array_filter(array_map('strval', (array)($ev['brosur']['highlights'] ?? [])), fn($s) => trim($s) !== '')),
                'imageUrl' => (string)($ev['brosur']['imageUrl'] ?? ''),
                'downloadUrl' => (string)($ev['brosur']['downloadUrl'] ?? ''),
                'accentGradient' => (string)($ev['brosur']['accentGradient'] ?? 'from-[#281854] via-[#5b2c86] to-[#1e1338]'),
            ],
            'partner' => [
                'name' => sanitize_text((string)($ev['partner']['name'] ?? ''), 150),
                'logoUrl' => validate_safe_link_or_asset(trim((string)($ev['partner']['logoUrl'] ?? '')))
                    ? trim((string)($ev['partner']['logoUrl'] ?? ''))
                    : '',
            ],
        ];
    }

    private function normalizeEvents(array $events): array
    {
        return array_values(array_map(fn($ev) => $this->normalizeEvent((array)$ev), $events));
    }

    public function readState(): array
    {
        if ($this->driver === 'mysql') {
            $pdo = $this->getPdo();
            $row = $pdo->query("SELECT * FROM kompakbima_webmaster_config WHERE id = 'default' LIMIT 1")->fetch();
            if (!$row) {
                $init = $this->createInitialState();
                $this->writeState($init);
                return $init;
            }
            $site = json_decode((string)$row['site_json'], true);
            $events = json_decode((string)$row['events_json'], true);
            if (!is_array($site) || !is_array($events)) {
                $init = $this->createInitialState();
                $this->writeState($init);
                return $init;
            }
            if (!empty($row['credential_key']) && strlen((string)$row['credential_key']) >= 16 && env_val('KOMPAKBIMA_CREDENTIAL_KEY') === '') {
                $dbKey = trim((string)$row['credential_key']);
                putenv("KOMPAKBIMA_CREDENTIAL_KEY={$dbKey}");
                $_ENV['KOMPAKBIMA_CREDENTIAL_KEY'] = $dbKey;
            }
            return [
                'site' => $this->normalizeSiteConfig($site),
                'events' => $this->normalizeEvents($events),
                'webmaster' => [
                    'username' => (string)($row['webmaster_username'] ?? 'ultraman'),
                    'claimedPasscodeHash' => (string)($row['webmaster_passcode_hash'] ?? ''),
                    'claimedAt' => $row['updated_at'] ? gmdate('c', strtotime((string)$row['updated_at'])) : null,
                ],
                'credentialKey' => (string)($row['credential_key'] ?? ''),
                'updatedAt' => $row['updated_at'] ? gmdate('c', strtotime((string)$row['updated_at'])) : gmdate('c'),
            ];
        }

        if (!is_file(WEBMASTER_JSON_FILE)) {
            $init = $this->createInitialState();
            $this->writeState($init);
            return $init;
        }
        $raw = (string)file_get_contents(WEBMASTER_JSON_FILE);
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded['site']) || !isset($decoded['events'])) {
            $init = $this->createInitialState();
            $this->writeState($init);
            return $init;
        }
        return [
            'site' => $this->normalizeSiteConfig((array)$decoded['site']),
            'events' => $this->normalizeEvents((array)$decoded['events']),
            'webmaster' => array_merge([
                'username' => 'ultraman',
                'claimedPasscodeHash' => '',
                'claimedAt' => null,
            ], (array)($decoded['webmaster'] ?? [])),
            'updatedAt' => (string)($decoded['updatedAt'] ?? gmdate('c')),
        ];
    }

    private function writeState(array $state): void
    {
        $state['site'] = $this->normalizeSiteConfig((array)$state['site']);
        $state['events'] = $this->normalizeEvents((array)$state['events']);
        $state['updatedAt'] = gmdate('c');

        if ($this->driver === 'mysql') {
            $pdo = $this->getPdo();
            $credKey = array_key_exists('credentialKey', $state)
                ? (string)$state['credentialKey']
                : get_credential_key_source_value();
            $stmt = $pdo->prepare(
                "INSERT INTO kompakbima_webmaster_config (id, site_json, events_json, webmaster_username, webmaster_passcode_hash, credential_key, updated_at)
                 VALUES ('default', ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                   site_json = VALUES(site_json),
                   events_json = VALUES(events_json),
                   webmaster_username = VALUES(webmaster_username),
                   webmaster_passcode_hash = VALUES(webmaster_passcode_hash),
                   credential_key = VALUES(credential_key),
                   updated_at = VALUES(updated_at)"
            );
            $stmt->execute([
                json_encode($state['site'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                json_encode($state['events'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                (string)($state['webmaster']['username'] ?? 'ultraman'),
                (string)($state['webmaster']['claimedPasscodeHash'] ?? ''),
                $credKey,
                date('Y-m-d H:i:s'),
            ]);
            invalidate_webmaster_cache();
            return;
        }

        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0750, true);
        }
        $tmpFile = WEBMASTER_JSON_FILE . '.' . getmypid() . '.tmp';
        file_put_contents($tmpFile, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        rename($tmpFile, WEBMASTER_JSON_FILE);
        invalidate_webmaster_cache();
    }

    private function withLockedState(callable $callback): mixed
    {
        if ($this->driver === 'mysql') {
            $pdo = $this->getPdo();
            $pdo->beginTransaction();
            try {
                $state = $this->readState();
                $result = $callback($state);
                $this->writeState($state);
                $pdo->commit();
                return $result;
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
        }

        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0750, true);
        }
        $lockFile = STORAGE_DIR . '/webmaster.lock';
        $fp = fopen($lockFile, 'c+');
        if ($fp === false) {
            $state = $this->readState();
            $res = $callback($state);
            $this->writeState($state);
            return $res;
        }
        flock($fp, LOCK_EX);
        try {
            $state = $this->readState();
            $res = $callback($state);
            $this->writeState($state);
            return $res;
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    public function getSiteConfig(): array
    {
        return $this->readState()['site'];
    }

    public function getEvents(): array
    {
        return $this->readState()['events'];
    }

    // ---- WEBMASTER AUTH (ENV OR FIRST-RUN CLAIM) ----

    public function isEnvPasscodeConfigured(): bool
    {
        return env_val('ULTRAMAN_ADMIN_PASSCODE') !== '';
    }

    public function isWebmasterClaimed(): bool
    {
        if ($this->isEnvPasscodeConfigured()) {
            return true;
        }
        $state = $this->readState();
        return !empty($state['webmaster']['claimedPasscodeHash']);
    }

    public function getWebmasterUsername(): string
    {
        $envUser = env_val('ULTRAMAN_ADMIN_USERNAME');
        if ($envUser !== '') {
            return $envUser;
        }
        $state = $this->readState();
        return (string)($state['webmaster']['username'] ?: 'ultraman');
    }

    public function claimFirstRunCredentials(string $username, string $password): bool
    {
        $cleanUser = sanitize_text($username, 60);
        if ($cleanUser === '' || strlen($password) < 6) {
            return false;
        }
        return $this->withLockedState(function (array &$state) use ($cleanUser, $password): bool {
            if ($this->isEnvPasscodeConfigured() || !empty($state['webmaster']['claimedPasscodeHash'])) {
                return false;
            }
            $state['webmaster'] = [
                'username' => $cleanUser,
                'claimedPasscodeHash' => password_hash($password, PASSWORD_DEFAULT),
                'claimedAt' => gmdate('c'),
            ];
            return true;
        });
    }

    public function verifyWebmasterCredentials(string $username, string $password): bool
    {
        $expectedUser = $this->getWebmasterUsername();
        if (strtolower(sanitize_text($username, 80)) !== strtolower($expectedUser)) {
            return false;
        }

        $envPass = env_val('ULTRAMAN_ADMIN_PASSCODE');
        if ($envPass !== '') {
            return hash_equals($envPass, $password);
        }

        $state = $this->readState();
        $hash = (string)($state['webmaster']['claimedPasscodeHash'] ?? '');
        if ($hash !== '') {
            return password_verify($password, $hash);
        }
        return false;
    }

    public function updateWebmasterCredentials(string $newUsername, string $newPassword): bool
    {
        $cleanUser = sanitize_text($newUsername, 60);
        if ($cleanUser === '' || strlen($newPassword) < 6) {
            return false;
        }
        if ($this->isEnvPasscodeConfigured()) {
            return false;
        }
        return $this->withLockedState(function (array &$state) use ($cleanUser, $newPassword): bool {
            $state['webmaster'] = [
                'username' => $cleanUser,
                'claimedPasscodeHash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'claimedAt' => gmdate('c'),
            ];
            return true;
        });
    }

    // ---- SITE SETTINGS & NEXT MILAD ROLLOVER ----

    public function updateSiteConfig(array $input): array
    {
        return $this->withLockedState(function (array &$state) use ($input): array {
            $s = &$state['site'];
            $textFields = [
                'schoolName' => 120,
                'eventName' => 160,
                'editionLabel' => 80,
                'year' => 40,
                'heroSubtitle' => 500,
                'city' => 100,
                'address' => 250,
                'secretariatContactPerson' => 120,
                'secretariatPhone' => 40,
                'secretariatContactPerson2' => 120,
                'secretariatPhone2' => 40,
                'secretariatEmail' => 120,
                'instagramHandle' => 80,
                'websiteNote' => 250,
                'whatsappGroupLabel' => 120,
                'announcementText' => 400,
            ];
            foreach ($textFields as $key => $maxLen) {
                if (array_key_exists($key, $input)) {
                    $s[$key] = sanitize_text($input[$key], $maxLen);
                }
            }
            if (array_key_exists('miladNumber', $input)) {
                $s['miladNumber'] = max(1, (int)$input['miladNumber']);
            }
            if (array_key_exists('heroHeadline', $input)) {
                $s['heroHeadline'] = sanitize_multiline_text($input['heroHeadline'], 250);
            }
            if (array_key_exists('officialWebsite', $input)) {
                $siteUrl = sanitize_text($input['officialWebsite'], 250);
                if ($siteUrl !== '' && !preg_match('#^https?://#i', $siteUrl)) {
                    $siteUrl = 'https://' . ltrim($siteUrl, '/');
                }
                if (validate_safe_http_url($siteUrl)) {
                    $s['officialWebsite'] = $siteUrl;
                }
            }
            if (array_key_exists('whatsappGroupUrl', $input)) {
                $url = sanitize_text($input['whatsappGroupUrl'], 400);
                if (validate_safe_http_url($url)) {
                    $s['whatsappGroupUrl'] = $url;
                }
            }
            if (array_key_exists('logoUrl', $input)) {
                $logo = sanitize_text($input['logoUrl'], 400);
                if (validate_safe_link_or_asset($logo) && $logo !== '') {
                    $s['logoUrl'] = $logo;
                }
            }
            $s['whatsappGroupEnabled'] = !empty($input['whatsappGroupEnabled']);
            $s['announcementEnabled'] = !empty($input['announcementEnabled']);
            $s['updatedAt'] = gmdate('c');
            return $this->normalizeSiteConfig($s);
        });
    }

    public function advanceToNextMilad(bool $updateEventYears = true): array
    {
        return $this->withLockedState(function (array &$state) use ($updateEventYears): array {
            $s = &$state['site'];
            $oldNum = max(1, (int)($s['miladNumber'] ?? 31));
            $newNum = $oldNum + 1;

            // Hitung tahun ajaran selanjutnya (mis. 2026/2027 -> 2027/2028)
            $oldYear = (string)($s['year'] ?? '2026/2027');
            $newYear = $oldYear;
            if (preg_match('/^(\d{4})\s*\/\s*(\d{4})$/', trim($oldYear), $m)) {
                $y1 = (int)$m[1] + 1;
                $y2 = (int)$m[2] + 1;
                $newYear = "{$y1}/{$y2}";
                $endYearOld = (int)$m[2];
                $endYearNew = $y2;
            } elseif (preg_match('/(\d{4})/', $oldYear, $m)) {
                $y1 = (int)$m[1] + 1;
                $newYear = (string)$y1;
                $endYearOld = (int)$m[1];
                $endYearNew = $y1;
            } else {
                $endYearOld = (int)date('Y');
                $endYearNew = $endYearOld + 1;
                $newYear = "{$endYearOld}/{$endYearNew}";
            }

            $replaceLabels = function (string $text) use ($oldNum, $newNum, $endYearOld, $endYearNew): string {
                $text = str_ireplace("MILAD KE-{$oldNum}", "MILAD KE-{$newNum}", $text);
                $text = str_ireplace("Milad Ke-{$oldNum}", "Milad Ke-{$newNum}", $text);
                $text = str_ireplace("milad{$oldNum}", "milad{$newNum}", $text);
                $text = str_replace((string)$endYearOld, (string)$endYearNew, $text);
                return $text;
            };

            $s['miladNumber'] = $newNum;
            $s['editionLabel'] = "Milad Ke-{$newNum}";
            $s['eventName'] = "MILAD KE-{$newNum} " . strtoupper((string)($s['schoolName'] ?? 'MTsN 6 Tulungagung'));
            $s['year'] = $newYear;
            $s['heroHeadline'] = $replaceLabels((string)($s['heroHeadline'] ?? "MILAD KE-{$newNum}\nMTsN 6\nTULUNGAGUNG."));
            $s['heroSubtitle'] = $replaceLabels((string)($s['heroSubtitle'] ?? ''));
            $s['websiteNote'] = $replaceLabels((string)($s['websiteNote'] ?? ''));
            $s['secretariatEmail'] = $replaceLabels((string)($s['secretariatEmail'] ?? ''));
            $s['whatsappGroupLabel'] = $replaceLabels((string)($s['whatsappGroupLabel'] ?? ''));
            $s['updatedAt'] = gmdate('c');

            if ($updateEventYears) {
                foreach ($state['events'] as &$ev) {
                    $ev['title'] = $replaceLabels((string)$ev['title']);
                    $ev['description'] = $replaceLabels((string)$ev['description']);
                    $ev['schedule']['registrationPeriod'] = $replaceLabels((string)$ev['schedule']['registrationPeriod']);
                    $ev['schedule']['technicalMeeting'] = $replaceLabels((string)$ev['schedule']['technicalMeeting']);
                    $ev['schedule']['competitionDate'] = $replaceLabels((string)$ev['schedule']['competitionDate']);
                    $ev['juknis']['documentCode'] = $replaceLabels((string)$ev['juknis']['documentCode']);
                    $ev['juknis']['lastUpdated'] = $replaceLabels((string)$ev['juknis']['lastUpdated']);
                    $ev['brosur']['headline'] = $replaceLabels((string)$ev['brosur']['headline']);
                    // Reset execution status for the new Milad cycle
                    $ev['executionStatus'] = 'upcoming';
                }
                unset($ev);
            }

            return $state['site'];
        });
    }

    // ---- EVENT CRUD & STATUS ----

    public function saveEvent(array $input, ?string $existingSlug = null): array
    {
        return $this->withLockedState(function (array &$state) use ($input, $existingSlug): array {
            $title = sanitize_text($input['title'] ?? '', 140);
            if ($title === '') {
                throw new InvalidArgumentException('Judul event wajib diisi.');
            }
            $shortTitle = sanitize_text($input['shortTitle'] ?? '', 40) ?: $title;

            $requestedSlug = sanitize_slug((string)($input['slug'] ?? ''));
            if ($requestedSlug === '') {
                $requestedSlug = sanitize_slug($shortTitle) ?: sanitize_slug($title);
            }
            if ($requestedSlug === '') {
                $requestedSlug = 'lomba-' . substr(bin2hex(random_bytes(3)), 0, 6);
            }

            $existingIndex = null;
            $existingRecord = null;
            if ($existingSlug !== null && $existingSlug !== '') {
                foreach ($state['events'] as $i => $ev) {
                    if ($ev['slug'] === $existingSlug) {
                        $existingIndex = $i;
                        $existingRecord = $ev;
                        break;
                    }
                }
            }

            // Pastikan slug unik saat buat baru atau ubah slug
            if (!empty($existingRecord['isStandalonePortal'])) {
                $finalSlug = $existingRecord['slug'];
            } else {
                $finalSlug = $requestedSlug;
                foreach ($state['events'] as $i => $ev) {
                    if ($i !== $existingIndex && $ev['slug'] === $finalSlug) {
                        $finalSlug = $requestedSlug . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
                        break;
                    }
                }
            }

            $regStatus = (string)($input['registrationStatus'] ?? 'open');
            if (!in_array($regStatus, ['open', 'closed', 'upcoming'], true)) {
                $regStatus = 'open';
            }
            $execStatus = (string)($input['executionStatus'] ?? 'upcoming');
            if (!in_array($execStatus, ['upcoming', 'ongoing', 'paused', 'finished'], true)) {
                $execStatus = 'upcoming';
            }

            $googleFormUrl = sanitize_text($input['googleFormUrl'] ?? '', 500);
            if (!validate_safe_http_url($googleFormUrl)) {
                $googleFormUrl = '';
            }
            $waGroupUrl = sanitize_text($input['whatsappGroupUrl'] ?? '', 500);
            if (!validate_safe_http_url($waGroupUrl)) {
                $waGroupUrl = '';
            }
            $pdfUrl = sanitize_text($input['pdfUrl'] ?? '', 500);
            if (!validate_safe_link_or_asset($pdfUrl)) {
                $pdfUrl = '';
            }
            $brosurImageUrl = sanitize_text($input['brosurImageUrl'] ?? '', 500);
            if (!validate_safe_link_or_asset($brosurImageUrl)) {
                $brosurImageUrl = '';
            }

            $quickSteps = array_values(array_filter(
                array_map(fn($l) => sanitize_text($l, 320), explode("\n", sanitize_multiline_text($input['quickStepsText'] ?? '', 3000))),
                fn($l) => $l !== ''
            ));
            $highlights = array_values(array_filter(
                array_map(fn($l) => sanitize_text($l, 200), explode("\n", sanitize_multiline_text($input['highlightsText'] ?? '', 1500))),
                fn($l) => $l !== ''
            ));

            $cpPhone = sanitize_text($input['contactPersonPhone'] ?? '', 32);

            // Parse generalRules, scoringCriteria, dan prizes dari textarea terstruktur
            $generalRules = $existingRecord['juknis']['generalRules'] ?? [];
            if (array_key_exists('generalRulesText', $input)) {
                $generalRules = self::parseGeneralRulesText((string)$input['generalRulesText']);
            } elseif (array_key_exists('generalRulesLines', $input)) {
                $rawRuleLines = explode("\n", sanitize_multiline_text($input['generalRulesLines'], 8000));
                $parsedItems = array_values(array_filter(array_map('trim', $rawRuleLines), fn($l) => $l !== ''));
                if (count($parsedItems) > 0) {
                    $generalRules = [[
                        'title' => 'Ketentuan & Peraturan Lomba',
                        'items' => $parsedItems,
                    ]];
                } elseif (trim((string)$input['generalRulesLines']) === '' && !array_key_exists('preserveDetailedRules', $input)) {
                    $generalRules = [];
                }
            }

            $scoringCriteria = $existingRecord['juknis']['scoringCriteria'] ?? [];
            if (array_key_exists('scoringCriteriaText', $input)) {
                $scoringCriteria = self::parseScoringCriteriaText((string)$input['scoringCriteriaText']);
            }

            $prizes = $existingRecord['juknis']['prizes'] ?? [];
            if (array_key_exists('prizesText', $input)) {
                $prizes = self::parsePrizesText((string)$input['prizesText']);
            }

            $record = [
                'id' => $existingRecord['id'] ?? $finalSlug,
                'slug' => $finalSlug,
                'routePath' => !empty($existingRecord['isStandalonePortal']) ? '/kompakbima' : '/event/' . $finalSlug,
                'isStandalonePortal' => !empty($existingRecord['isStandalonePortal']),
                'isVisible' => !empty($input['isVisible']),
                'status' => $regStatus === 'upcoming' ? 'coming-soon' : 'open',
                'registrationStatus' => $regStatus,
                'executionStatus' => $execStatus,
                'title' => $title,
                'shortTitle' => $shortTitle,
                'category' => sanitize_text($input['category'] ?? '', 80) ?: 'Cabang Lomba',
                'level' => sanitize_text($input['level'] ?? '', 80) ?: 'SD/MI Sederajat',
                'format' => sanitize_text($input['format'] ?? '', 80) ?: 'Umum',
                'summary' => sanitize_text($input['summary'] ?? '', 350) ?: $title,
                'description' => sanitize_multiline_text($input['description'] ?? '', 1500) ?: sanitize_text($input['summary'] ?? '', 350),
                'iconKey' => sanitize_text($input['iconKey'] ?? '', 40) ?: 'trophy',
                'schedule' => [
                    'registrationPeriod' => sanitize_text($input['registrationPeriod'] ?? '', 150) ?: '-',
                    'technicalMeeting' => sanitize_text($input['technicalMeeting'] ?? '', 150) ?: '-',
                    'competitionDate' => sanitize_text($input['competitionDate'] ?? '', 150) ?: '-',
                    'venue' => sanitize_text($input['venue'] ?? '', 180) ?: 'Kampus MTsN 6 Tulungagung',
                    'quota' => sanitize_text($input['quota'] ?? '', 180) ?: 'Terbuka',
                ],
                'registration' => [
                    'googleFormUrl' => $googleFormUrl,
                    'isFormLive' => $googleFormUrl !== '',
                    'fee' => sanitize_text($input['fee'] ?? '', 100) ?: '-',
                    'contactPersonName' => sanitize_text($input['contactPersonName'] ?? '', 100) ?: 'Panitia Lomba',
                    'contactPersonPhone' => $cpPhone,
                    'whatsappUrl' => format_whatsapp_url($cpPhone, "Assalamualaikum, saya ingin bertanya tentang {$title}"),
                    'whatsappGroupLabel' => sanitize_text($input['whatsappGroupLabel'] ?? '', 120) ?: 'Grup WA Peserta & Pembina',
                    'whatsappGroupUrl' => $waGroupUrl,
                    'quickSteps' => count($quickSteps) > 0 ? $quickSteps : ($existingRecord['registration']['quickSteps'] ?? []),
                    'autoScheduleEnabled' => !empty($input['autoScheduleEnabled']),
                    'autoOpenAt' => sanitize_text($input['autoOpenAt'] ?? '', 40),
                    'autoCloseAt' => sanitize_text($input['autoCloseAt'] ?? '', 40),
                ],
                'juknis' => [
                    'documentCode' => sanitize_text($input['documentCode'] ?? '', 80) ?: ('JUKNIS-' . strtoupper(substr($finalSlug, 0, 6))),
                    'lastUpdated' => sanitize_text($input['juknisLastUpdated'] ?? '', 120) ?: ($pdfUrl !== '' ? 'Resmi · Petunjuk Teknis' : 'Segera Rilis'),
                    'isJuknisReady' => !empty($input['isJuknisReady']) || $pdfUrl !== '',
                    'pdfUrl' => $pdfUrl,
                    'pdfFileName' => sanitize_text($input['pdfFileName'] ?? '', 120) ?: ('Juknis-' . $finalSlug . '.pdf'),
                    'generalRules' => $generalRules,
                    'scoringCriteria' => $scoringCriteria,
                    'prizes' => $prizes,
                ],
                'brosur' => [
                    'headline' => sanitize_text($input['brosurHeadline'] ?? '', 100) ?: $title,
                    'subheadline' => sanitize_text($input['brosurSubheadline'] ?? '', 160) ?: (sanitize_text($input['level'] ?? '', 80) . ' · ' . sanitize_text($input['format'] ?? '', 80)),
                    'highlights' => count($highlights) > 0 ? $highlights : ($existingRecord['brosur']['highlights'] ?? []),
                    'imageUrl' => $brosurImageUrl,
                    'downloadUrl' => $brosurImageUrl,
                    'accentGradient' => (string)($existingRecord['brosur']['accentGradient'] ?? 'from-[#281854] via-[#5b2c86] to-[#1e1338]'),
                ],
                'partner' => [
                    'name' => array_key_exists('partnerName', $input)
                        ? sanitize_text($input['partnerName'], 150)
                        : (string)($existingRecord['partner']['name'] ?? ''),
                    'logoUrl' => array_key_exists('partnerLogoUrl', $input)
                        ? (validate_safe_link_or_asset(trim((string)$input['partnerLogoUrl'])) ? trim((string)$input['partnerLogoUrl']) : '')
                        : (string)($existingRecord['partner']['logoUrl'] ?? ''),
                ],
            ];

            if ($existingIndex !== null) {
                $state['events'][$existingIndex] = $record;
            } else {
                $state['events'][] = $record;
            }

            return $this->normalizeEvent($record);
        });
    }

    public function updateEventStatuses(string $slug, array $patch): ?array
    {
        return $this->withLockedState(function (array &$state) use ($slug, $patch): ?array {
            foreach ($state['events'] as &$ev) {
                if ($ev['slug'] !== $slug) {
                    continue;
                }
                if (isset($patch['registrationStatus']) && in_array($patch['registrationStatus'], ['open', 'closed', 'upcoming'], true)) {
                    $ev['registrationStatus'] = $patch['registrationStatus'];
                    $ev['status'] = $patch['registrationStatus'] === 'upcoming' ? 'coming-soon' : 'open';
                    $ev['registration']['autoScheduleEnabled'] = false;
                }
                if (isset($patch['executionStatus']) && in_array($patch['executionStatus'], ['upcoming', 'ongoing', 'paused', 'finished'], true)) {
                    $ev['executionStatus'] = $patch['executionStatus'];
                }
                if (array_key_exists('isVisible', $patch)) {
                    $ev['isVisible'] = (bool)$patch['isVisible'];
                }
                return $this->normalizeEvent($ev);
            }
            return null;
        });
    }

    public function bulkSetRegistrationStatus(string $status): void
    {
        if (!in_array($status, ['open', 'closed', 'upcoming'], true)) {
            return;
        }
        $this->withLockedState(function (array &$state) use ($status): void {
            foreach ($state['events'] as &$ev) {
                $ev['registrationStatus'] = $status;
                $ev['status'] = $status === 'upcoming' ? 'coming-soon' : 'open';
                $ev['registration']['autoScheduleEnabled'] = false;
            }
        });
    }

    public function updateEventJuknis(string $slug, array $patch): ?array
    {
        return $this->withLockedState(function (array &$state) use ($slug, $patch): ?array {
            foreach ($state['events'] as &$ev) {
                if ($ev['slug'] !== $slug) {
                    continue;
                }
                if (array_key_exists('pdfUrl', $patch)) {
                    $url = sanitize_text($patch['pdfUrl'], 500);
                    if (validate_safe_link_or_asset($url)) {
                        $ev['juknis']['pdfUrl'] = $url;
                    }
                }
                if (array_key_exists('pdfFileName', $patch) && sanitize_text($patch['pdfFileName'], 120) !== '') {
                    $ev['juknis']['pdfFileName'] = sanitize_text($patch['pdfFileName'], 120);
                }
                if (array_key_exists('documentCode', $patch)) {
                    $ev['juknis']['documentCode'] = sanitize_text($patch['documentCode'], 80);
                }
                if (array_key_exists('lastUpdated', $patch)) {
                    $ev['juknis']['lastUpdated'] = sanitize_text($patch['lastUpdated'], 120);
                }
                $ev['juknis']['isJuknisReady'] = !empty($patch['isJuknisReady']) || !empty($ev['juknis']['pdfUrl']);
                if (array_key_exists('googleFormUrl', $patch)) {
                    $gf = sanitize_text($patch['googleFormUrl'], 500);
                    if (validate_safe_http_url($gf)) {
                        $ev['registration']['googleFormUrl'] = $gf;
                        $ev['registration']['isFormLive'] = $gf !== '';
                    }
                }
                if (array_key_exists('brosurImageUrl', $patch)) {
                    $bUrl = sanitize_text($patch['brosurImageUrl'], 500);
                    if (validate_safe_link_or_asset($bUrl)) {
                        $ev['brosur']['imageUrl'] = $bUrl;
                        $ev['brosur']['downloadUrl'] = $bUrl;
                    }
                }
                if (array_key_exists('generalRulesText', $patch)) {
                    $ev['juknis']['generalRules'] = self::parseGeneralRulesText((string)$patch['generalRulesText']);
                }
                if (array_key_exists('scoringCriteriaText', $patch)) {
                    $ev['juknis']['scoringCriteria'] = self::parseScoringCriteriaText((string)$patch['scoringCriteriaText']);
                }
                if (array_key_exists('prizesText', $patch)) {
                    $ev['juknis']['prizes'] = self::parsePrizesText((string)$patch['prizesText']);
                }
                return $this->normalizeEvent($ev);
            }
            return null;
        });
    }

    public static function formatGeneralRulesText(array $generalRules): string
    {
        $blocks = [];
        foreach ($generalRules as $group) {
            $title = trim((string)($group['title'] ?? ''));
            $items = array_values(array_filter(array_map(fn($i) => trim((string)$i), (array)($group['items'] ?? [])), fn($i) => $i !== ''));
            if ($title === '' && count($items) === 0) {
                continue;
            }
            $lines = [];
            if ($title !== '') {
                $lines[] = '## ' . $title;
            }
            foreach ($items as $item) {
                $lines[] = $item;
            }
            $blocks[] = implode("\n", $lines);
        }
        return implode("\n\n", $blocks);
    }

    public static function parseGeneralRulesText(string $text): array
    {
        $clean = sanitize_multiline_text($text, 20000);
        if (trim($clean) === '') {
            return [];
        }
        $lines = explode("\n", $clean);
        $groups = [];
        $currentTitle = null;
        $currentItems = [];

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);
            if ($line === '') {
                continue;
            }
            if (str_starts_with($line, '##')) {
                if ($currentTitle !== null || count($currentItems) > 0) {
                    $groups[] = [
                        'title' => $currentTitle !== null && $currentTitle !== '' ? $currentTitle : 'Ketentuan & Teknis Lomba',
                        'items' => $currentItems,
                    ];
                }
                $currentTitle = trim(ltrim($line, "# \t"));
                $currentItems = [];
            } else {
                if ($currentTitle === null) {
                    $currentTitle = 'Ketentuan & Teknis Lomba';
                }
                $currentItems[] = $line;
            }
        }
        if ($currentTitle !== null || count($currentItems) > 0) {
            $groups[] = [
                'title' => $currentTitle !== null && $currentTitle !== '' ? $currentTitle : 'Ketentuan & Teknis Lomba',
                'items' => $currentItems,
            ];
        }
        return array_values(array_filter($groups, fn($g) => count($g['items']) > 0));
    }

    public static function formatScoringCriteriaText(array $criteria): string
    {
        $lines = [];
        foreach ($criteria as $row) {
            $aspect = trim((string)($row['aspect'] ?? ''));
            $weight = trim((string)($row['weight'] ?? ''));
            $desc = trim((string)($row['description'] ?? ''));
            if ($aspect === '' && $weight === '' && $desc === '') {
                continue;
            }
            $lines[] = $aspect . ' | ' . $weight . ' | ' . $desc;
        }
        return implode("\n", $lines);
    }

    public static function parseScoringCriteriaText(string $text): array
    {
        $clean = sanitize_multiline_text($text, 8000);
        if (trim($clean) === '') {
            return [];
        }
        $result = [];
        foreach (explode("\n", $clean) as $rawLine) {
            $line = trim($rawLine);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 3));
            $aspect = $parts[0] ?? '';
            if ($aspect === '') {
                continue;
            }
            $result[] = [
                'aspect' => $aspect,
                'weight' => ($parts[1] ?? '') !== '' ? $parts[1] : '-',
                'description' => $parts[2] ?? '',
            ];
        }
        return $result;
    }

    public static function formatPrizesText(array $prizes): string
    {
        $lines = [];
        foreach ($prizes as $row) {
            $rank = trim((string)($row['rank'] ?? ''));
            $reward = trim((string)($row['reward'] ?? ''));
            if ($rank === '' && $reward === '') {
                continue;
            }
            $lines[] = $rank . ' | ' . $reward;
        }
        return implode("\n", $lines);
    }

    public static function parsePrizesText(string $text): array
    {
        $clean = sanitize_multiline_text($text, 6000);
        if (trim($clean) === '') {
            return [];
        }
        $result = [];
        foreach (explode("\n", $clean) as $rawLine) {
            $line = trim($rawLine);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 2));
            $rank = $parts[0] ?? '';
            if ($rank === '') {
                continue;
            }
            $result[] = [
                'rank' => $rank,
                'reward' => $parts[1] ?? '-',
            ];
        }
        return $result;
    }

    public function updateEventContactAndGroup(string $slug, array $patch): ?array
    {
        return $this->withLockedState(function (array &$state) use ($slug, $patch): ?array {
            foreach ($state['events'] as &$ev) {
                if ($ev['slug'] !== $slug) {
                    continue;
                }
                if (array_key_exists('contactPersonName', $patch)) {
                    $ev['registration']['contactPersonName'] = sanitize_text($patch['contactPersonName'], 100);
                }
                if (array_key_exists('contactPersonPhone', $patch)) {
                    $phone = sanitize_text($patch['contactPersonPhone'], 32);
                    $ev['registration']['contactPersonPhone'] = $phone;
                    $ev['registration']['whatsappUrl'] = format_whatsapp_url($phone, "Assalamualaikum, saya ingin bertanya tentang {$ev['title']}");
                }
                if (array_key_exists('whatsappGroupLabel', $patch)) {
                    $ev['registration']['whatsappGroupLabel'] = sanitize_text($patch['whatsappGroupLabel'], 120);
                }
                if (array_key_exists('whatsappGroupUrl', $patch)) {
                    $url = sanitize_text($patch['whatsappGroupUrl'], 500);
                    if (validate_safe_http_url($url)) {
                        $ev['registration']['whatsappGroupUrl'] = $url;
                    }
                }
                return $this->normalizeEvent($ev);
            }
            return null;
        });
    }

    public function deleteEvent(string $slug): bool
    {
        return $this->withLockedState(function (array &$state) use ($slug): bool {
            foreach ($state['events'] as $idx => $ev) {
                if ($ev['slug'] === $slug) {
                    if (!empty($ev['isStandalonePortal'])) {
                        // Portal KOMPAKBIMA tidak dihapus permanen agar portal peserta/koordinator tetap aman; sembunyikan saja jika diinginkan
                        return false;
                    }
                    array_splice($state['events'], $idx, 1);
                    return true;
                }
            }
            return false;
        });
    }

    public function moveEvent(string $slug, string $direction): bool
    {
        return $this->withLockedState(function (array &$state) use ($slug, $direction): bool {
            $count = count($state['events']);
            for ($i = 0; $i < $count; $i++) {
                if ($state['events'][$i]['slug'] !== $slug) {
                    continue;
                }
                $target = $direction === 'up' ? $i - 1 : $i + 1;
                if ($target < 0 || $target >= $count) {
                    return false;
                }
                $tmp = $state['events'][$i];
                $state['events'][$i] = $state['events'][$target];
                $state['events'][$target] = $tmp;
                return true;
            }
            return false;
        });
    }

    public function exportFullConfigJson(): string
    {
        $state = $this->readState();
        // Jangan pernah sertakan hash password webmaster dalam file backup JSON publik
        $export = [
            'exportedAt' => gmdate('c'),
            'site' => $state['site'],
            'events' => $state['events'],
        ];
        return (string)json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function importFullConfigJson(string $rawJson): bool
    {
        $decoded = json_decode($rawJson, true);
        if (!is_array($decoded) || !is_array($decoded['site'] ?? null) || !is_array($decoded['events'] ?? null)) {
            return false;
        }
        return $this->withLockedState(function (array &$state) use ($decoded): bool {
            $state['site'] = $this->normalizeSiteConfig($decoded['site']);
            $state['events'] = $this->normalizeEvents($decoded['events']);
            return true;
        });
    }

    public function updateCredentialKey(string $newSecret): bool
    {
        $clean = str_replace(["\r", "\n", "\0"], '', trim($newSecret));
        if (strlen($clean) < 16) {
            return false;
        }
        return $this->withLockedState(function (array &$state) use ($clean): bool {
            $state['credentialKey'] = $clean;
            return true;
        });
    }

    public function resetToDefaultConfig(): void
    {
        $this->withLockedState(function (array &$state): void {
            $state['site'] = self::getDefaultSiteConfig();
            $state['events'] = $this->normalizeEvents(self::getDefaultEvents());
        });
    }
}
