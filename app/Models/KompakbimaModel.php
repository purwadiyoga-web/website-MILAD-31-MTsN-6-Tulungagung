<?php
declare(strict_types=1);

/**
 * Data-First Repository KOMPAKBIMA (Native PHP).
 * Mendukung mode penyimpanan JSON (siap pakai tanpa setup DB) maupun MySQL PDO (numpang DB PPDB).
 */
class KompakbimaModel
{
    private string $driver;
    private ?PDO $pdo = null;

    public function __construct()
    {
        $driver = strtolower(env_val('KOMPAKBIMA_DB_DRIVER', 'json'));
        $this->driver = ($driver === 'mysql' && extension_loaded('pdo_mysql')) ? 'mysql' : 'json';
    }

    private bool $mysqlSchemaChecked = false;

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
        $this->ensureMysqlCertificateColumns($this->pdo);
        return $this->pdo;
    }

    private function ensureMysqlCertificateColumns(PDO $pdo): void
    {
        if ($this->mysqlSchemaChecked) {
            return;
        }
        $this->mysqlSchemaChecked = true;
        try {
            $colNo = $pdo->query("SHOW COLUMNS FROM kompakbima_participants LIKE 'nomor_sertifikat'")->fetch();
            if (!$colNo) {
                $pdo->exec("ALTER TABLE kompakbima_participants ADD COLUMN nomor_sertifikat VARCHAR(80) NULL AFTER golden_ticket");
            }
            $colDetail = $pdo->query("SHOW COLUMNS FROM kompakbima_participants LIKE 'nilai_detail_json'")->fetch();
            if (!$colDetail) {
                $pdo->exec("ALTER TABLE kompakbima_participants ADD COLUMN nilai_detail_json TEXT NULL AFTER nomor_sertifikat");
            }
            $colCert = $pdo->query("SHOW COLUMNS FROM kompakbima_settings LIKE 'certificate_json'")->fetch();
            if (!$colCert) {
                $pdo->exec("ALTER TABLE kompakbima_settings ADD COLUMN certificate_json LONGTEXT NULL AFTER exam_link_enabled");
            }
        } catch (Throwable $e) {
            // Abaikan jika hak ALTER tidak tersedia atau tabel belum dibuat
        }
    }

    public static function defaultCertificateSettings(): array
    {
        return [
            'certificateEnabled' => true,
            'scoreDisplayMode' => 'detail',
            'goldenTitle' => 'Sertifikat Golden Ticket',
            'regularTitle' => 'Sertifikat Peserta Kompak Bima',
            'cityDate' => 'Tulungagung, 24 Januari 2027',
            'numberTemplate' => '{NO}/KPB-31/MTsN6.TA/I/2027',
            'kemenagLogoUrl' => 'assets/images/cert/logo-kemenag.svg',
            'madrasahLogoUrl' => 'assets/images/cert/logo-mtsn6.png',
            'miladLogoUrl' => 'assets/images/favicon.png',
            'partnerLogoUrl' => '',
            'ketuaPanitia' => [
                'roleLabel' => 'Ketua Panitia KOMPAKBIMA',
                'name' => 'Fatatik Nuriana',
                'nip' => '',
                'signatureUrl' => '',
                'stampUrl' => '',
            ],
            'kepalaMadrasah' => [
                'roleLabel' => 'Kepala MTsN 6 Tulungagung',
                'name' => 'Sri Utami, M.Pd.I',
                'nip' => '19731209 199903 2 001',
                'signatureUrl' => 'assets/images/cert/ttd-kepala-madrasah.png',
                'stampUrl' => 'assets/images/cert/stempel-madrasah.png',
            ],
            'rekanan' => [
                'roleLabel' => 'Branch Manager Genza Education',
                'subLabel' => 'Cabang Kalangbret, Kabupaten Tulungagung',
                'name' => 'Atik Agustina, M.Pd',
                'signatureUrl' => 'assets/images/cert/ttd-genza.png',
                'stampUrl' => 'assets/images/cert/stempel-genza.png',
            ],
        ];
    }

    private function normalizeCertImageField(mixed $value, string $prefix, string $fallback = ''): string
    {
        if (!is_string($value)) {
            return $fallback;
        }
        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }
        if (str_starts_with($trimmed, 'data:image/')) {
            $saved = save_certificate_image_data_url($trimmed, $prefix);
            return $saved !== null ? $saved : $fallback;
        }
        return validate_safe_link_or_asset($trimmed) ? $trimmed : $fallback;
    }

    public function normalizeCertificateSettings(mixed $raw, ?array $current = null): array
    {
        $base = is_array($current) ? array_replace_recursive(self::defaultCertificateSettings(), $current) : self::defaultCertificateSettings();
        if (!is_array($raw)) {
            return $base;
        }
        $out = $base;
        if (array_key_exists('certificateEnabled', $raw)) {
            $out['certificateEnabled'] = (bool)$raw['certificateEnabled'];
        }
        if (array_key_exists('scoreDisplayMode', $raw) && is_string($raw['scoreDisplayMode'])) {
            $mode = strtolower(trim($raw['scoreDisplayMode']));
            $out['scoreDisplayMode'] = in_array($mode, ['detail', 'total'], true) ? $mode : 'detail';
        }
        foreach (['goldenTitle', 'regularTitle', 'cityDate', 'numberTemplate'] as $txtKey) {
            if (array_key_exists($txtKey, $raw) && is_string($raw[$txtKey])) {
                $clean = sanitize_text($raw[$txtKey], 120);
                if ($clean !== '') {
                    $out[$txtKey] = $clean;
                }
            }
        }
        foreach ([
            'kemenagLogoUrl' => 'cert-logo-kemenag',
            'madrasahLogoUrl' => 'cert-logo-mtsn6',
            'miladLogoUrl' => 'cert-logo-milad',
            'partnerLogoUrl' => 'cert-logo-partner',
        ] as $imgKey => $prefix) {
            if (array_key_exists($imgKey, $raw)) {
                $out[$imgKey] = $this->normalizeCertImageField($raw[$imgKey], $prefix, (string)($base[$imgKey] ?? ''));
            }
        }

        foreach (['ketuaPanitia', 'kepalaMadrasah', 'rekanan'] as $sigKey) {
            $inSig = is_array($raw[$sigKey] ?? null) ? $raw[$sigKey] : [];
            $curSig = is_array($base[$sigKey] ?? null) ? $base[$sigKey] : [];
            if (array_key_exists('roleLabel', $inSig)) {
                $v = sanitize_text($inSig['roleLabel'], 120);
                if ($v !== '') {
                    $curSig['roleLabel'] = $v;
                }
            }
            if ($sigKey === 'rekanan' && array_key_exists('subLabel', $inSig)) {
                $curSig['subLabel'] = sanitize_text($inSig['subLabel'], 140);
            }
            if (array_key_exists('name', $inSig)) {
                $curSig['name'] = sanitize_text($inSig['name'], 120);
            }
            if ($sigKey !== 'rekanan' && array_key_exists('nip', $inSig)) {
                $curSig['nip'] = sanitize_text($inSig['nip'], 60);
            }
            if (array_key_exists('signatureUrl', $inSig)) {
                $curSig['signatureUrl'] = $this->normalizeCertImageField($inSig['signatureUrl'], 'cert-ttd-' . $sigKey, (string)($curSig['signatureUrl'] ?? ''));
            }
            if (array_key_exists('stampUrl', $inSig)) {
                $curSig['stampUrl'] = $this->normalizeCertImageField($inSig['stampUrl'], 'cert-stamp-' . $sigKey, (string)($curSig['stampUrl'] ?? ''));
            }
            $out[$sigKey] = $curSig;
        }

        return $out;
    }

    private function normalizeNilaiDetail(mixed $raw): array
    {
        if (!is_array($raw)) {
            return [];
        }
        $clean = [];
        foreach ($raw as $item) {
            if (!is_array($item)) {
                continue;
            }
            $mapel = sanitize_text($item['mapel'] ?? '', 80);
            $val = $item['nilai'] ?? null;
            if ($mapel === '' || $val === null || $val === '') {
                continue;
            }
            if (is_numeric($val)) {
                $num = (float)$val;
                $valClean = (floor($num) == $num) ? (int)$num : round($num, 2);
            } else {
                $valClean = sanitize_text((string)$val, 24);
            }
            $clean[] = ['mapel' => $mapel, 'nilai' => $valClean];
            if (count($clean) >= 12) {
                break;
            }
        }
        return $clean;
    }

    private function createInitialState(): array
    {
        return [
            'sequenceNumber' => 0,
            'coordinators' => [],
            'participants' => [],
            'settings' => [
                'registrationOpen' => false,
                'examLink' => '',
                'examLinkEnabled' => false,
                'certificate' => self::defaultCertificateSettings(),
                'updatedAt' => gmdate('c'),
            ],
            'admin' => [
                'username' => 'admin',
                'claimedPasscodeHash' => '',
                'claimedAt' => null,
            ],
        ];
    }

    private function readState(): array
    {
        if ($this->driver === 'mysql') {
            return $this->readStateFromMysql();
        }
        if (!is_file(DB_JSON_FILE)) {
            $init = $this->createInitialState();
            $this->writeState($init);
            return $init;
        }
        $raw = (string)file_get_contents(DB_JSON_FILE);
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded['participants']) || !isset($decoded['coordinators'])) {
            $init = $this->createInitialState();
            $this->writeState($init);
            return $init;
        }
        if (!isset($decoded['admin']) || !is_array($decoded['admin'])) {
            $decoded['admin'] = $this->createInitialState()['admin'];
        }
        return $decoded;
    }

    private function writeState(array $state): void
    {
        if ($this->driver === 'mysql') {
            $this->writeStateToMysql($state);
            return;
        }
        if (!is_dir(STORAGE_DIR)) {
            @mkdir(STORAGE_DIR, 0750, true);
        }
        $tmpFile = DB_JSON_FILE . '.' . getmypid() . '.tmp';
        file_put_contents($tmpFile, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        rename($tmpFile, DB_JSON_FILE);
    }

    private function withLockedState(callable $callback): mixed
    {
        if ($this->driver === 'mysql') {
            $pdo = $this->getPdo();
            $pdo->beginTransaction();
            try {
                $state = $this->readStateFromMysql();
                $result = $callback($state);
                $this->writeStateToMysql($state);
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
        $lockFile = STORAGE_DIR . '/kompakbima.lock';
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

    private function readStateFromMysql(): array
    {
        $pdo = $this->getPdo();
        $coordinators = [];
        foreach ($pdo->query('SELECT * FROM kompakbima_coordinators ORDER BY created_at ASC') as $row) {
            $coordinators[] = [
                'id' => $row['id'],
                'portalUsername' => $row['portal_username'],
                'portalPasswordHash' => $row['portal_password_hash'],
                'portalPasswordEncrypted' => $row['portal_password_encrypted'],
                'namaGuru' => $row['nama_guru'],
                'asalSekolah' => $row['asal_sekolah'],
                'noHpGuru' => $row['no_hp_guru'],
                'createdAt' => gmdate('c', strtotime($row['created_at'])),
            ];
        }

        $participants = [];
        $maxSeq = 0;
        foreach ($pdo->query('SELECT * FROM kompakbima_participants ORDER BY created_at ASC') as $row) {
            if (preg_match('/KPB-2027-(\d+)/', $row['registration_code'], $m)) {
                $maxSeq = max($maxSeq, (int)$m[1]);
            }
            $participants[] = [
                'id' => $row['id'],
                'registrationCode' => $row['registration_code'],
                'registrationType' => $row['registration_type'],
                'coordinatorId' => $row['coordinator_id'],
                'portalUsername' => $row['portal_username'],
                'portalPasswordHash' => $row['portal_password_hash'],
                'portalPasswordEncrypted' => $row['portal_password_encrypted'],
                'nama' => $row['nama'],
                'alamat' => $row['alamat'],
                'tempatLahir' => $row['tempat_lahir'],
                'tanggalLahir' => $row['tanggal_lahir'],
                'asalSekolah' => $row['asal_sekolah'],
                'namaPenanggungJawab' => $row['nama_penanggung_jawab'],
                'noHpPenanggungJawab' => $row['no_hp_penanggung_jawab'],
                'paymentProofFileName' => $row['payment_proof_file_name'],
                'paymentProofDataUrl' => $row['payment_proof_data_url'],
                'paymentUploadedAt' => $row['payment_uploaded_at'] ? gmdate('c', strtotime($row['payment_uploaded_at'])) : null,
                'paymentStatus' => $row['payment_status'],
                'verificationStatus' => $row['verification_status'],
                'verificationNote' => $row['verification_note'],
                'dataRevision' => (int)$row['data_revision'],
                'pdfDownloadedRevision' => (int)$row['pdf_downloaded_revision'],
                'nomorTes' => $row['nomor_tes'],
                'testUsername' => $row['test_username'],
                'testPassword' => $row['test_password'],
                'peringkat' => $row['peringkat'] !== null ? (int)$row['peringkat'] : null,
                'skorAkhir' => $row['skor_akhir'] !== null ? (float)$row['skor_akhir'] : null,
                'goldenTicket' => (bool)$row['golden_ticket'],
                'nomorSertifikat' => isset($row['nomor_sertifikat']) && $row['nomor_sertifikat'] !== '' ? (string)$row['nomor_sertifikat'] : null,
                'nilaiDetail' => $this->normalizeNilaiDetail(
                    !empty($row['nilai_detail_json']) ? json_decode((string)$row['nilai_detail_json'], true) : []
                ),
                'createdAt' => gmdate('c', strtotime($row['created_at'])),
                'updatedAt' => gmdate('c', strtotime($row['updated_at'])),
            ];
        }

        $settingsRow = $pdo->query("SELECT * FROM kompakbima_settings WHERE id = 'default' LIMIT 1")->fetch();
        $decodedCert = ($settingsRow && !empty($settingsRow['certificate_json']))
            ? json_decode((string)$settingsRow['certificate_json'], true)
            : null;
        $settings = $settingsRow ? [
            'registrationOpen' => (bool)$settingsRow['registration_open'],
            'examLink' => (string)$settingsRow['exam_link'],
            'examLinkEnabled' => (bool)$settingsRow['exam_link_enabled'],
            'certificate' => $this->normalizeCertificateSettings($decodedCert),
            'updatedAt' => gmdate('c', strtotime($settingsRow['updated_at'])),
        ] : $this->createInitialState()['settings'];

        $adminRow = $pdo->query("SELECT * FROM kompakbima_admins WHERE id = 'admin' LIMIT 1")->fetch();
        $admin = $adminRow ? [
            'username' => $adminRow['username'],
            'claimedPasscodeHash' => $adminRow['passcode_hash'],
            'claimedAt' => gmdate('c', strtotime($adminRow['claimed_at'])),
        ] : $this->createInitialState()['admin'];

        return [
            'sequenceNumber' => $maxSeq,
            'coordinators' => $coordinators,
            'participants' => $participants,
            'settings' => $settings,
            'admin' => $admin,
        ];
    }

    private function writeStateToMysql(array $state): void
    {
        $pdo = $this->getPdo();

        // Sinkronisasi settings
        $certJson = json_encode(
            $this->normalizeCertificateSettings($state['settings']['certificate'] ?? null),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        $stmtSet = $pdo->prepare(
            "INSERT INTO kompakbima_settings (id, registration_open, exam_link, exam_link_enabled, certificate_json, updated_at)
             VALUES ('default', ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               registration_open = VALUES(registration_open),
               exam_link = VALUES(exam_link),
               exam_link_enabled = VALUES(exam_link_enabled),
               certificate_json = VALUES(certificate_json),
               updated_at = VALUES(updated_at)"
        );
        $stmtSet->execute([
            $state['settings']['registrationOpen'] ? 1 : 0,
            $state['settings']['examLink'] ?? '',
            $state['settings']['examLinkEnabled'] ? 1 : 0,
            $certJson,
            date('Y-m-d H:i:s', strtotime($state['settings']['updatedAt'] ?? 'now')),
        ]);

        // Sinkronisasi admin
        $stmtAdm = $pdo->prepare(
            "INSERT INTO kompakbima_admins (id, username, passcode_hash, claimed_at)
             VALUES ('admin', ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               username = VALUES(username),
               passcode_hash = VALUES(passcode_hash)"
        );
        $stmtAdm->execute([
            $state['admin']['username'] ?? 'admin',
            (string)($state['admin']['claimedPasscodeHash'] ?? ''),
            date('Y-m-d H:i:s', strtotime((string)($state['admin']['claimedAt'] ?? '') ?: 'now')),
        ]);

        // Sinkronisasi koordinator
        $stmtCoord = $pdo->prepare(
            "INSERT INTO kompakbima_coordinators
               (id, portal_username, portal_password_hash, portal_password_encrypted, nama_guru, asal_sekolah, no_hp_guru, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               portal_password_hash = VALUES(portal_password_hash),
               portal_password_encrypted = VALUES(portal_password_encrypted),
               nama_guru = VALUES(nama_guru),
               asal_sekolah = VALUES(asal_sekolah),
               no_hp_guru = VALUES(no_hp_guru)"
        );
        foreach ($state['coordinators'] as $c) {
            $stmtCoord->execute([
                $c['id'],
                $c['portalUsername'],
                $c['portalPasswordHash'],
                $c['portalPasswordEncrypted'] ?? null,
                $c['namaGuru'],
                $c['asalSekolah'],
                $c['noHpGuru'],
                date('Y-m-d H:i:s', strtotime($c['createdAt'] ?? 'now')),
            ]);
        }

        // Hapus peserta yang dihapus admin dari tabel
        $ids = array_column($state['participants'], 'id');
        if (count($ids) === 0) {
            $pdo->exec('DELETE FROM kompakbima_participants');
        } else {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $delStmt = $pdo->prepare("DELETE FROM kompakbima_participants WHERE id NOT IN ({$placeholders})");
            $delStmt->execute($ids);
        }

        // Upsert peserta
        $stmtPart = $pdo->prepare(
            "INSERT INTO kompakbima_participants
               (id, registration_code, registration_type, coordinator_id, portal_username, portal_password_hash, portal_password_encrypted,
                nama, alamat, tempat_lahir, tanggal_lahir, asal_sekolah, nama_penanggung_jawab, no_hp_penanggung_jawab,
                payment_proof_file_name, payment_proof_data_url, payment_uploaded_at, payment_status,
                verification_status, verification_note, data_revision, pdf_downloaded_revision,
                nomor_tes, test_username, test_password, peringkat, skor_akhir, golden_ticket, nomor_sertifikat, nilai_detail_json, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
               portal_password_hash = VALUES(portal_password_hash),
               portal_password_encrypted = VALUES(portal_password_encrypted),
               nama = VALUES(nama),
               alamat = VALUES(alamat),
               tempat_lahir = VALUES(tempat_lahir),
               tanggal_lahir = VALUES(tanggal_lahir),
               asal_sekolah = VALUES(asal_sekolah),
               nama_penanggung_jawab = VALUES(nama_penanggung_jawab),
               no_hp_penanggung_jawab = VALUES(no_hp_penanggung_jawab),
               payment_proof_file_name = VALUES(payment_proof_file_name),
               payment_proof_data_url = VALUES(payment_proof_data_url),
               payment_uploaded_at = VALUES(payment_uploaded_at),
               payment_status = VALUES(payment_status),
               verification_status = VALUES(verification_status),
               verification_note = VALUES(verification_note),
               data_revision = VALUES(data_revision),
               pdf_downloaded_revision = VALUES(pdf_downloaded_revision),
               nomor_tes = VALUES(nomor_tes),
               test_username = VALUES(test_username),
               test_password = VALUES(test_password),
               peringkat = VALUES(peringkat),
               skor_akhir = VALUES(skor_akhir),
               golden_ticket = VALUES(golden_ticket),
               nomor_sertifikat = VALUES(nomor_sertifikat),
               nilai_detail_json = VALUES(nilai_detail_json),
               updated_at = VALUES(updated_at)"
        );
        foreach ($state['participants'] as $p) {
            $detailArr = $this->normalizeNilaiDetail($p['nilaiDetail'] ?? []);
            $detailJson = count($detailArr) > 0 ? json_encode($detailArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
            $stmtPart->execute([
                $p['id'],
                $p['registrationCode'],
                $p['registrationType'],
                $p['coordinatorId'],
                $p['portalUsername'],
                $p['portalPasswordHash'],
                $p['portalPasswordEncrypted'] ?? null,
                $p['nama'],
                $p['alamat'],
                $p['tempatLahir'],
                $p['tanggalLahir'],
                $p['asalSekolah'],
                $p['namaPenanggungJawab'],
                $p['noHpPenanggungJawab'],
                $p['paymentProofFileName'],
                $p['paymentProofDataUrl'],
                $p['paymentUploadedAt'] ? date('Y-m-d H:i:s', strtotime($p['paymentUploadedAt'])) : null,
                $p['paymentStatus'],
                $p['verificationStatus'],
                $p['verificationNote'],
                (int)$p['dataRevision'],
                (int)$p['pdfDownloadedRevision'],
                $p['nomorTes'],
                $p['testUsername'],
                $p['testPassword'],
                $p['peringkat'],
                $p['skorAkhir'],
                !empty($p['goldenTicket']) ? 1 : 0,
                $p['nomorSertifikat'] ?? null,
                $detailJson,
                date('Y-m-d H:i:s', strtotime($p['createdAt'] ?? 'now')),
                date('Y-m-d H:i:s', strtotime($p['updatedAt'] ?? 'now')),
            ]);
        }
    }

    private function toPublicParticipant(array $record): array
    {
        return [
            'id' => $record['id'],
            'registrationCode' => $record['registrationCode'],
            'registrationType' => $record['registrationType'],
            'coordinatorId' => $record['coordinatorId'],
            'portalUsername' => $record['portalUsername'],
            'nama' => $record['nama'],
            'alamat' => $record['alamat'],
            'tempatLahir' => $record['tempatLahir'],
            'tanggalLahir' => $record['tanggalLahir'],
            'asalSekolah' => $record['asalSekolah'],
            'namaPenanggungJawab' => $record['namaPenanggungJawab'],
            'noHpPenanggungJawab' => $record['noHpPenanggungJawab'],
            'hasPaymentProof' => !empty($record['paymentProofDataUrl']),
            'paymentProofFileName' => $record['paymentProofFileName'],
            'paymentProofDataUrl' => $record['paymentProofDataUrl'],
            'paymentUploadedAt' => $record['paymentUploadedAt'],
            'paymentStatus' => $record['paymentStatus'],
            'verificationStatus' => $record['verificationStatus'],
            'verificationNote' => $record['verificationNote'],
            'dataRevision' => (int)$record['dataRevision'],
            'pdfDownloadedRevision' => (int)$record['pdfDownloadedRevision'],
            'nomorTes' => $record['nomorTes'],
            'testUsername' => $record['testUsername'],
            'testPassword' => $record['testPassword'],
            'peringkat' => $record['peringkat'],
            'skorAkhir' => $record['skorAkhir'],
            'goldenTicket' => (bool)$record['goldenTicket'],
            'nomorSertifikat' => $record['nomorSertifikat'] ?? null,
            'nilaiDetail' => $this->normalizeNilaiDetail($record['nilaiDetail'] ?? []),
            'createdAt' => $record['createdAt'],
            'updatedAt' => $record['updatedAt'],
        ];
    }

    private function toParticipantWithCredential(array $record): array
    {
        $pub = $this->toPublicParticipant($record);
        $pub['portalPassword'] = decrypt_portal_password($record['portalPasswordEncrypted'] ?? null);
        return $pub;
    }

    private function toCoordinatorWithCredential(array $record): array
    {
        return [
            'id' => $record['id'],
            'portalUsername' => $record['portalUsername'],
            'namaGuru' => $record['namaGuru'],
            'asalSekolah' => $record['asalSekolah'],
            'noHpGuru' => $record['noHpGuru'],
            'createdAt' => $record['createdAt'],
            'portalPassword' => decrypt_portal_password($record['portalPasswordEncrypted'] ?? null),
        ];
    }

    private function formatRegCode(int $seq): string
    {
        return 'KPB-2027-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
    }

    private function formatStudentUsername(int $seq): string
    {
        return 'kpb27' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
    }

    public function getSettings(?array $state = null): array
    {
        $s = $state ? $state['settings'] : $this->readState()['settings'];
        $ev = function_exists('get_event_by_slug') ? get_event_by_slug('kompakbima', true) : null;
        $regOpen = (bool)$s['registrationOpen'];
        if (is_array($ev) && isset($ev['registrationStatus'])) {
            if (!empty($ev['registration']['autoScheduleEnabled'])) {
                $regOpen = ($ev['registrationStatus'] === 'open');
            } elseif ($ev['registrationStatus'] !== 'open') {
                $regOpen = false;
            }
        }
        $cert = $this->normalizeCertificateSettings($s['certificate'] ?? null);
        return [
            'registrationOpen' => $regOpen,
            'registrationDeadlineLabel' => $ev['schedule']['registrationPeriod'] ?? '7 – 16 Januari 2027 (Pukul 12.00 WIB)',
            'verificationPeriodLabel' => $ev['schedule']['technicalMeeting'] ?? '19 – 21 Januari 2027',
            'testDateLabel' => $ev['schedule']['competitionDate'] ?? '24 Januari 2027',
            'subjects' => ['Bahasa Indonesia', 'IPA', 'Matematika', 'Pendidikan Agama'],
            'feeAmount' => 30000,
            'goldenTicketQuotaPercent' => 50,
            'goldenTicketQuota' => '50% dari jumlah pendaftar',
            'examLink' => (string)($s['examLink'] ?? ''),
            'examLinkEnabled' => (bool)($s['examLinkEnabled'] ?? false),
            'whatsappGroupUrl' => $regOpen ? (string)($ev['registration']['whatsappGroupUrl'] ?? '') : '',
            'whatsappGroupLabel' => (string)($ev['registration']['whatsappGroupLabel'] ?? 'Grup WA Info KOMPAKBIMA'),
            'certificate' => $cert,
        ];
    }

    public function getPublicExamSettingsForStudent(): array
    {
        $settings = $this->getSettings();
        return [
            'examLink' => $settings['examLinkEnabled'] ? $settings['examLink'] : null,
            'examLinkEnabled' => $settings['examLinkEnabled'],
        ];
    }

    public function registerMandiri(array $biodata, ?array $paymentProof = null): array
    {
        return $this->withLockedState(function (array &$state) use ($biodata, $paymentProof) {
            $state['sequenceNumber'] = (int)$state['sequenceNumber'] + 1;
            $seq = $state['sequenceNumber'];
            $now = gmdate('c');
            $initialPassword = generate_readable_password(8);

            $record = [
                'id' => bin2hex(random_bytes(16)),
                'registrationCode' => $this->formatRegCode($seq),
                'registrationType' => 'mandiri',
                'coordinatorId' => null,
                'portalUsername' => $this->formatStudentUsername($seq),
                'portalPasswordHash' => password_hash($initialPassword, PASSWORD_DEFAULT),
                'portalPasswordEncrypted' => encrypt_portal_password($initialPassword),
                'nama' => $biodata['nama'],
                'alamat' => $biodata['alamat'],
                'tempatLahir' => $biodata['tempatLahir'],
                'tanggalLahir' => $biodata['tanggalLahir'],
                'asalSekolah' => $biodata['asalSekolah'],
                'namaPenanggungJawab' => $biodata['namaPenanggungJawab'],
                'noHpPenanggungJawab' => $biodata['noHpPenanggungJawab'],
                'paymentProofFileName' => $paymentProof['fileName'] ?? null,
                'paymentProofDataUrl' => $paymentProof['dataUrl'] ?? null,
                'paymentUploadedAt' => $paymentProof ? $now : null,
                'paymentStatus' => $paymentProof ? 'menunggu_verifikasi' : 'belum_bayar',
                'verificationStatus' => 'menunggu',
                'verificationNote' => null,
                'dataRevision' => 1,
                'pdfDownloadedRevision' => 1,
                'nomorTes' => null,
                'testUsername' => null,
                'testPassword' => null,
                'peringkat' => null,
                'skorAkhir' => null,
                'goldenTicket' => false,
                'nomorSertifikat' => null,
                'nilaiDetail' => [],
                'createdAt' => $now,
                'updatedAt' => $now,
            ];

            $state['participants'][] = $record;
            return [
                'participant' => $this->toParticipantWithCredential($record),
                'initialPortalPassword' => $initialPassword,
            ];
        });
    }

    public function registerKolektif(array $input): array
    {
        return $this->withLockedState(function (array &$state) use ($input) {
            $now = gmdate('c');
            $baseUser = preg_replace('/[^a-z0-9]/', '', strtolower($input['preferredUsername'] ?: 'koor_' . bin2hex(random_bytes(3))));
            if ($baseUser === '') {
                $baseUser = 'koor_' . bin2hex(random_bytes(3));
            }
            $coordUsername = $baseUser;
            $suffix = 1;
            $existingUsers = array_map(fn($c) => strtolower($c['portalUsername']), $state['coordinators']);
            $partUsers = array_map(fn($p) => strtolower($p['portalUsername']), $state['participants']);
            while (in_array(strtolower($coordUsername), $existingUsers, true) || in_array(strtolower($coordUsername), $partUsers, true)) {
                $coordUsername = $baseUser . $suffix;
                $suffix++;
            }

            $coordPassword = (isset($input['customPassword']) && strlen(trim($input['customPassword'])) >= 6)
                ? trim($input['customPassword'])
                : generate_readable_password(8);

            $coordinator = [
                'id' => bin2hex(random_bytes(16)),
                'portalUsername' => $coordUsername,
                'portalPasswordHash' => password_hash($coordPassword, PASSWORD_DEFAULT),
                'portalPasswordEncrypted' => encrypt_portal_password($coordPassword),
                'namaGuru' => sanitize_text($input['namaGuru'], 150),
                'asalSekolah' => sanitize_text($input['asalSekolah'], 150),
                'noHpGuru' => sanitize_text($input['noHpGuru'], 32),
                'createdAt' => $now,
            ];
            $state['coordinators'][] = $coordinator;

            $receipts = [];
            foreach ($input['rows'] as $row) {
                $state['sequenceNumber'] = (int)$state['sequenceNumber'] + 1;
                $seq = $state['sequenceNumber'];
                $studentPass = generate_readable_password(8);

                $record = [
                    'id' => bin2hex(random_bytes(16)),
                    'registrationCode' => $this->formatRegCode($seq),
                    'registrationType' => 'kolektif',
                    'coordinatorId' => $coordinator['id'],
                    'portalUsername' => $this->formatStudentUsername($seq),
                    'portalPasswordHash' => password_hash($studentPass, PASSWORD_DEFAULT),
                    'portalPasswordEncrypted' => encrypt_portal_password($studentPass),
                    'nama' => $row['nama'],
                    'alamat' => $row['alamat'],
                    'tempatLahir' => $row['tempatLahir'],
                    'tanggalLahir' => $row['tanggalLahir'],
                    'asalSekolah' => $row['asalSekolah'] ?: $coordinator['asalSekolah'],
                    'namaPenanggungJawab' => $row['namaPenanggungJawab'] ?: $coordinator['namaGuru'],
                    'noHpPenanggungJawab' => $row['noHpPenanggungJawab'] ?: $coordinator['noHpGuru'],
                    'paymentProofFileName' => null,
                    'paymentProofDataUrl' => null,
                    'paymentUploadedAt' => null,
                    'paymentStatus' => 'belum_bayar',
                    'verificationStatus' => 'menunggu',
                    'verificationNote' => null,
                    'dataRevision' => 1,
                    'pdfDownloadedRevision' => 1,
                    'nomorTes' => null,
                    'testUsername' => null,
                    'testPassword' => null,
                    'peringkat' => null,
                    'skorAkhir' => null,
                    'goldenTicket' => false,
                    'nomorSertifikat' => null,
                    'nilaiDetail' => [],
                    'createdAt' => $now,
                    'updatedAt' => $now,
                ];
                $state['participants'][] = $record;
                $receipts[] = [
                    'participant' => $this->toParticipantWithCredential($record),
                    'initialPortalPassword' => $studentPass,
                ];
            }

            return [
                'coordinator' => $this->toCoordinatorWithCredential($coordinator),
                'coordinatorUsername' => $coordUsername,
                'coordinatorPassword' => $coordPassword,
                'receipts' => $receipts,
            ];
        });
    }

    public function addCollectiveParticipants(string $coordinatorId, array $rows): ?array
    {
        return $this->withLockedState(function (array &$state) use ($coordinatorId, $rows) {
            $coord = null;
            foreach ($state['coordinators'] as $c) {
                if ($c['id'] === $coordinatorId) {
                    $coord = $c;
                    break;
                }
            }
            if (!$coord) {
                return null;
            }

            $now = gmdate('c');
            $receipts = [];
            foreach ($rows as $row) {
                $state['sequenceNumber'] = (int)$state['sequenceNumber'] + 1;
                $seq = $state['sequenceNumber'];
                $studentPass = generate_readable_password(8);
                $record = [
                    'id' => bin2hex(random_bytes(16)),
                    'registrationCode' => $this->formatRegCode($seq),
                    'registrationType' => 'kolektif',
                    'coordinatorId' => $coord['id'],
                    'portalUsername' => $this->formatStudentUsername($seq),
                    'portalPasswordHash' => password_hash($studentPass, PASSWORD_DEFAULT),
                    'portalPasswordEncrypted' => encrypt_portal_password($studentPass),
                    'nama' => $row['nama'],
                    'alamat' => $row['alamat'],
                    'tempatLahir' => $row['tempatLahir'],
                    'tanggalLahir' => $row['tanggalLahir'],
                    'asalSekolah' => $row['asalSekolah'] ?: $coord['asalSekolah'],
                    'namaPenanggungJawab' => $row['namaPenanggungJawab'] ?: $coord['namaGuru'],
                    'noHpPenanggungJawab' => $row['noHpPenanggungJawab'] ?: $coord['noHpGuru'],
                    'paymentProofFileName' => null,
                    'paymentProofDataUrl' => null,
                    'paymentUploadedAt' => null,
                    'paymentStatus' => 'belum_bayar',
                    'verificationStatus' => 'menunggu',
                    'verificationNote' => null,
                    'dataRevision' => 1,
                    'pdfDownloadedRevision' => 1,
                    'nomorTes' => null,
                    'testUsername' => null,
                    'testPassword' => null,
                    'peringkat' => null,
                    'skorAkhir' => null,
                    'goldenTicket' => false,
                    'nomorSertifikat' => null,
                    'nilaiDetail' => [],
                    'createdAt' => $now,
                    'updatedAt' => $now,
                ];
                $state['participants'][] = $record;
                $receipts[] = [
                    'participant' => $this->toParticipantWithCredential($record),
                    'initialPortalPassword' => $studentPass,
                ];
            }
            return $receipts;
        });
    }

    public function authenticatePortal(string $username, string $password): ?array
    {
        return $this->withLockedState(function (array &$state) use ($username, $password) {
            $cleanUser = strtolower(sanitize_text($username, 80));

            foreach ($state['coordinators'] as &$coord) {
                if (strtolower($coord['portalUsername']) === $cleanUser && password_verify($password, $coord['portalPasswordHash'])) {
                    if (decrypt_portal_password($coord['portalPasswordEncrypted'] ?? null) === null) {
                        $coord['portalPasswordEncrypted'] = encrypt_portal_password($password);
                    }
                    return [
                        'role' => 'koordinator',
                        'coordinator' => $this->toCoordinatorWithCredential($coord),
                    ];
                }
            }
            unset($coord);

            foreach ($state['participants'] as &$part) {
                $matchUser = strtolower($part['portalUsername']) === $cleanUser
                    || strtolower($part['registrationCode']) === $cleanUser;
                if ($matchUser && password_verify($password, $part['portalPasswordHash'])) {
                    if (decrypt_portal_password($part['portalPasswordEncrypted'] ?? null) === null) {
                        $part['portalPasswordEncrypted'] = encrypt_portal_password($password);
                    }
                    return [
                        'role' => 'peserta',
                        'participant' => $this->toParticipantWithCredential($part),
                    ];
                }
            }
            unset($part);

            return null;
        });
    }

    public function getParticipantById(string $id): ?array
    {
        $state = $this->readState();
        foreach ($state['participants'] as $p) {
            if ($p['id'] === $id) {
                return $this->toParticipantWithCredential($p);
            }
        }
        return null;
    }

    public function getCoordinatorWorkspace(string $coordinatorId): ?array
    {
        $state = $this->readState();
        $coord = null;
        foreach ($state['coordinators'] as $c) {
            if ($c['id'] === $coordinatorId) {
                $coord = $c;
                break;
            }
        }
        if (!$coord) {
            return null;
        }
        $students = [];
        foreach ($state['participants'] as $p) {
            if ($p['coordinatorId'] === $coordinatorId) {
                $students[] = $this->toParticipantWithCredential($p);
            }
        }
        return [
            'coordinator' => $this->toCoordinatorWithCredential($coord),
            'participants' => $students,
        ];
    }

    public function updateParticipantBiodata(string $participantId, array $biodata, ?string $ownerCoordinatorId = null): ?array
    {
        return $this->withLockedState(function (array &$state) use ($participantId, $biodata, $ownerCoordinatorId) {
            foreach ($state['participants'] as &$p) {
                if ($p['id'] !== $participantId) {
                    continue;
                }
                if ($ownerCoordinatorId !== null && $p['coordinatorId'] !== $ownerCoordinatorId) {
                    return null;
                }
                $p['nama'] = $biodata['nama'];
                $p['alamat'] = $biodata['alamat'];
                $p['tempatLahir'] = $biodata['tempatLahir'];
                $p['tanggalLahir'] = $biodata['tanggalLahir'];
                $p['asalSekolah'] = $biodata['asalSekolah'];
                $p['namaPenanggungJawab'] = $biodata['namaPenanggungJawab'];
                $p['noHpPenanggungJawab'] = $biodata['noHpPenanggungJawab'];
                $p['dataRevision'] = (int)$p['dataRevision'] + 1;
                $p['updatedAt'] = gmdate('c');
                return $this->toParticipantWithCredential($p);
            }
            return null;
        });
    }

    public function markPdfDownloaded(array $participantIds, ?string $ownerCoordinatorId = null): array
    {
        return $this->withLockedState(function (array &$state) use ($participantIds, $ownerCoordinatorId) {
            $updated = [];
            foreach ($state['participants'] as &$p) {
                if (!in_array($p['id'], $participantIds, true)) {
                    continue;
                }
                if ($ownerCoordinatorId !== null && $p['coordinatorId'] !== $ownerCoordinatorId) {
                    continue;
                }
                $p['pdfDownloadedRevision'] = (int)$p['dataRevision'];
                $updated[] = $this->toParticipantWithCredential($p);
            }
            return $updated;
        });
    }

    public function resetCollectiveParticipantPassword(string $participantId, string $ownerCoordinatorId): ?array
    {
        return $this->withLockedState(function (array &$state) use ($participantId, $ownerCoordinatorId) {
            foreach ($state['participants'] as &$p) {
                if ($p['id'] !== $participantId || $p['coordinatorId'] !== $ownerCoordinatorId) {
                    continue;
                }
                $newPassword = generate_readable_password(8);
                $p['portalPasswordHash'] = password_hash($newPassword, PASSWORD_DEFAULT);
                $p['portalPasswordEncrypted'] = encrypt_portal_password($newPassword);
                $p['updatedAt'] = gmdate('c');
                return [
                    'participantId' => $p['id'],
                    'portalUsername' => $p['portalUsername'],
                    'initialPortalPassword' => $newPassword,
                ];
            }
            return null;
        });
    }

    public function uploadPaymentProofForParticipants(array $participantIds, array $proof, ?string $ownerCoordinatorId = null): array
    {
        return $this->withLockedState(function (array &$state) use ($participantIds, $proof, $ownerCoordinatorId) {
            $now = gmdate('c');
            $updated = [];
            foreach ($state['participants'] as &$p) {
                if (!in_array($p['id'], $participantIds, true)) {
                    continue;
                }
                if ($ownerCoordinatorId !== null && $p['coordinatorId'] !== $ownerCoordinatorId) {
                    continue;
                }
                $p['paymentProofFileName'] = $proof['fileName'];
                $p['paymentProofDataUrl'] = $proof['dataUrl'];
                $p['paymentUploadedAt'] = $now;
                if ($p['paymentStatus'] === 'belum_bayar') {
                    $p['paymentStatus'] = 'menunggu_verifikasi';
                }
                $p['updatedAt'] = $now;
                $updated[] = $this->toParticipantWithCredential($p);
            }
            return $updated;
        });
    }

    public function getAdminUsername(): string
    {
        $envUser = env_val('KOMPAKBIMA_ADMIN_USERNAME');
        if ($envUser !== '') {
            return $envUser;
        }
        $state = $this->readState();
        return (string)($state['admin']['username'] ?? 'admin');
    }

    public function isAdminEnvPasscodeConfigured(): bool
    {
        return env_val('KOMPAKBIMA_ADMIN_PASSCODE') !== '';
    }

    public function isAdminClaimed(): bool
    {
        if ($this->isAdminEnvPasscodeConfigured()) {
            return true;
        }
        $state = $this->readState();
        return !empty($state['admin']['claimedPasscodeHash']);
    }

    public function claimFirstRunAdminCredentials(string $username, string $password): bool
    {
        if ($this->isAdminEnvPasscodeConfigured()) {
            return false;
        }
        $cleanUser = sanitize_text($username, 60);
        if ($cleanUser === '' || strlen($password) < 6) {
            return false;
        }
        return $this->withLockedState(function (array &$state) use ($cleanUser, $password): bool {
            if (!empty($state['admin']['claimedPasscodeHash'])) {
                return false;
            }
            $state['admin'] = [
                'username' => $cleanUser,
                'claimedPasscodeHash' => password_hash($password, PASSWORD_DEFAULT),
                'claimedAt' => gmdate('c'),
            ];
            return true;
        });
    }

    public function adminUpdateAdminCredentials(string $newUsername, string $newPassword): bool
    {
        $cleanUser = sanitize_text($newUsername, 60);
        if ($cleanUser === '' || strlen($newPassword) < 6) {
            return false;
        }
        return $this->withLockedState(function (array &$state) use ($cleanUser, $newPassword): bool {
            $state['admin'] = [
                'username' => $cleanUser,
                'claimedPasscodeHash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'claimedAt' => gmdate('c'),
            ];
            return true;
        });
    }

    public function verifyAdminCredentials(string $username, string $password): bool
    {
        $state = $this->readState();
        $expectedUser = env_val('KOMPAKBIMA_ADMIN_USERNAME') ?: ($state['admin']['username'] ?? 'admin');
        if (strtolower(sanitize_text($username, 80)) !== strtolower($expectedUser)) {
            return false;
        }

        $envPass = env_val('KOMPAKBIMA_ADMIN_PASSCODE');
        if ($envPass !== '') {
            return hash_equals($envPass, $password);
        }
        if (!empty($state['admin']['claimedPasscodeHash'])) {
            return password_verify($password, $state['admin']['claimedPasscodeHash']);
        }
        return false;
    }

    public function getAdminOverview(): array
    {
        $state = $this->readState();
        $participants = array_map(fn($r) => $this->toParticipantWithCredential($r), $state['participants']);
        $coordinators = array_map(fn($r) => $this->toCoordinatorWithCredential($r), $state['coordinators']);

        $stats = [
            'totalPeserta' => count($participants),
            'mandiriCount' => count(array_filter($participants, fn($p) => $p['registrationType'] === 'mandiri')),
            'kolektifCount' => count(array_filter($participants, fn($p) => $p['registrationType'] === 'kolektif')),
            'paidUploadedCount' => count(array_filter($participants, fn($p) => !empty($p['hasPaymentProof']))),
            'paymentVerifiedCount' => count(array_filter($participants, fn($p) => $p['paymentStatus'] === 'lunas')),
            'dataVerifiedCount' => count(array_filter($participants, fn($p) => $p['verificationStatus'] === 'terverifikasi')),
            'goldenTicketCount' => count(array_filter($participants, fn($p) => !empty($p['goldenTicket']))),
            'coordinatorCount' => count($coordinators),
        ];

        return [
            'stats' => $stats,
            'participants' => array_values($participants),
            'coordinators' => array_values($coordinators),
            'settings' => $this->getSettings($state),
            'credentialKeyConfigured' => is_credential_key_configured(),
        ];
    }

    public function adminUpdateVerification(string $participantId, array $payload): ?array
    {
        return $this->withLockedState(function (array &$state) use ($participantId, $payload) {
            foreach ($state['participants'] as &$p) {
                if ($p['id'] !== $participantId) {
                    continue;
                }
                if (!empty($payload['verificationStatus']) && in_array($payload['verificationStatus'], ['menunggu', 'terverifikasi', 'perbaikan'], true)) {
                    $p['verificationStatus'] = $payload['verificationStatus'];
                }
                if (!empty($payload['paymentStatus']) && in_array($payload['paymentStatus'], ['belum_bayar', 'menunggu_verifikasi', 'lunas'], true)) {
                    $p['paymentStatus'] = $payload['paymentStatus'];
                }
                if (array_key_exists('verificationNote', $payload)) {
                    $p['verificationNote'] = $payload['verificationNote'] ? sanitize_text($payload['verificationNote'], 300) : null;
                }
                $p['updatedAt'] = gmdate('c');
                return $this->toPublicParticipant($p);
            }
            return null;
        });
    }

    public function adminUpdateParticipant(string $participantId, array $biodata, array $options = []): ?array
    {
        return $this->withLockedState(function (array &$state) use ($participantId, $biodata, $options) {
            foreach ($state['participants'] as &$p) {
                if ($p['id'] !== $participantId) {
                    continue;
                }
                $changed = $p['nama'] !== $biodata['nama']
                    || $p['alamat'] !== $biodata['alamat']
                    || $p['tempatLahir'] !== $biodata['tempatLahir']
                    || $p['tanggalLahir'] !== $biodata['tanggalLahir']
                    || $p['asalSekolah'] !== $biodata['asalSekolah']
                    || $p['namaPenanggungJawab'] !== $biodata['namaPenanggungJawab']
                    || $p['noHpPenanggungJawab'] !== $biodata['noHpPenanggungJawab'];

                $p['nama'] = $biodata['nama'];
                $p['alamat'] = $biodata['alamat'];
                $p['tempatLahir'] = $biodata['tempatLahir'];
                $p['tanggalLahir'] = $biodata['tanggalLahir'];
                $p['asalSekolah'] = $biodata['asalSekolah'];
                $p['namaPenanggungJawab'] = $biodata['namaPenanggungJawab'];
                $p['noHpPenanggungJawab'] = $biodata['noHpPenanggungJawab'];

                if ($changed) {
                    $p['dataRevision'] = (int)$p['dataRevision'] + 1;
                }
                if (!empty($options['verificationStatus']) && in_array($options['verificationStatus'], ['menunggu', 'terverifikasi', 'perbaikan'], true)) {
                    $p['verificationStatus'] = $options['verificationStatus'];
                }
                if (!empty($options['paymentStatus']) && in_array($options['paymentStatus'], ['belum_bayar', 'menunggu_verifikasi', 'lunas'], true)) {
                    $p['paymentStatus'] = $options['paymentStatus'];
                }
                if (array_key_exists('verificationNote', $options)) {
                    $p['verificationNote'] = $options['verificationNote'] ? sanitize_text($options['verificationNote'], 300) : null;
                }
                if (array_key_exists('nomorSertifikat', $options)) {
                    $ns = sanitize_text($options['nomorSertifikat'] ?? '', 80);
                    $p['nomorSertifikat'] = $ns !== '' ? $ns : null;
                }
                if (array_key_exists('peringkat', $options)) {
                    $rk = (int)$options['peringkat'];
                    $p['peringkat'] = $rk > 0 ? $rk : null;
                }
                if (array_key_exists('skorAkhir', $options)) {
                    $p['skorAkhir'] = ($options['skorAkhir'] !== null && $options['skorAkhir'] !== '' && is_numeric($options['skorAkhir']))
                        ? (float)$options['skorAkhir']
                        : null;
                }
                if (array_key_exists('goldenTicket', $options)) {
                    $p['goldenTicket'] = !empty($options['goldenTicket']);
                }
                if (array_key_exists('nilaiDetail', $options)) {
                    $p['nilaiDetail'] = $this->normalizeNilaiDetail($options['nilaiDetail']);
                }
                $p['updatedAt'] = gmdate('c');
                return $this->toPublicParticipant($p);
            }
            return null;
        });
    }

    public function adminDeleteParticipant(string $participantId): bool
    {
        return $this->withLockedState(function (array &$state) use ($participantId) {
            $before = count($state['participants']);
            $state['participants'] = array_values(array_filter(
                $state['participants'],
                fn($p) => $p['id'] !== $participantId
            ));
            return count($state['participants']) < $before;
        });
    }

    public function adminResetCoordinatorPassword(string $coordinatorId): ?array
    {
        return $this->withLockedState(function (array &$state) use ($coordinatorId) {
            foreach ($state['coordinators'] as &$c) {
                if ($c['id'] !== $coordinatorId) {
                    continue;
                }
                $newPassword = generate_readable_password(8);
                $c['portalPasswordHash'] = password_hash($newPassword, PASSWORD_DEFAULT);
                $c['portalPasswordEncrypted'] = encrypt_portal_password($newPassword);
                return [
                    'coordinatorId' => $c['id'],
                    'portalUsername' => $c['portalUsername'],
                    'initialPortalPassword' => $newPassword,
                ];
            }
            return null;
        });
    }

    public function adminResetParticipantPassword(string $participantId): ?array
    {
        return $this->withLockedState(function (array &$state) use ($participantId) {
            foreach ($state['participants'] as &$p) {
                if ($p['id'] !== $participantId) {
                    continue;
                }
                $newPassword = generate_readable_password(8);
                $p['portalPasswordHash'] = password_hash($newPassword, PASSWORD_DEFAULT);
                $p['portalPasswordEncrypted'] = encrypt_portal_password($newPassword);
                $p['updatedAt'] = gmdate('c');
                return [
                    'participantId' => $p['id'],
                    'portalUsername' => $p['portalUsername'],
                    'initialPortalPassword' => $newPassword,
                ];
            }
            return null;
        });
    }

    public function adminImportTestCredentials(array $rows): array
    {
        return $this->withLockedState(function (array &$state) use ($rows) {
            $updatedCount = 0;
            $notFound = [];
            $now = gmdate('c');

            foreach ($rows as $row) {
                $code = strtoupper(sanitize_text($row['registrationCode'] ?? '', 40));
                if ($code === '') {
                    continue;
                }
                $found = false;
                foreach ($state['participants'] as &$p) {
                    if (strtoupper($p['registrationCode']) === $code) {
                        $p['nomorTes'] = sanitize_text($row['nomorTes'] ?? '', 64) ?: $p['nomorTes'];
                        $p['testUsername'] = sanitize_text($row['testUsername'] ?? '', 80) ?: $p['testUsername'];
                        $p['testPassword'] = sanitize_text($row['testPassword'] ?? '', 80) ?: $p['testPassword'];
                        $p['updatedAt'] = $now;
                        $updatedCount++;
                        $found = true;
                        break;
                    }
                }
                unset($p);
                if (!$found) {
                    $notFound[] = $code;
                }
            }

            return ['updatedCount' => $updatedCount, 'notFoundCodes' => $notFound];
        });
    }

    public function adminImportRankings(array $rows): array
    {
        return $this->withLockedState(function (array &$state) use ($rows) {
            $updatedCount = 0;
            $notFound = [];
            $now = gmdate('c');

            foreach ($rows as $row) {
                $code = strtoupper(sanitize_text($row['registrationCode'] ?? '', 40));
                if ($code === '') {
                    continue;
                }
                $found = false;
                foreach ($state['participants'] as &$p) {
                    if (strtoupper($p['registrationCode']) === $code) {
                        $rank = (int)($row['peringkat'] ?? 0);
                        $p['peringkat'] = $rank > 0 ? $rank : null;
                        $nilaiDetail = $this->normalizeNilaiDetail($row['nilaiDetail'] ?? []);
                        if (count($nilaiDetail) > 0) {
                            $p['nilaiDetail'] = $nilaiDetail;
                        }
                        if (isset($row['skorAkhir']) && $row['skorAkhir'] !== '' && is_numeric($row['skorAkhir'])) {
                            $p['skorAkhir'] = (float)$row['skorAkhir'];
                        } elseif (count($nilaiDetail) > 0) {
                            $numVals = array_values(array_filter(array_map(
                                fn($d) => is_numeric($d['nilai']) ? (float)$d['nilai'] : null,
                                $nilaiDetail
                            ), fn($v) => $v !== null));
                            $p['skorAkhir'] = count($numVals) > 0 ? round(array_sum($numVals) / count($numVals), 2) : null;
                        } else {
                            $p['skorAkhir'] = null;
                        }
                        $p['goldenTicket'] = !empty($row['goldenTicket']);
                        if (array_key_exists('nomorSertifikat', $row)) {
                            $ns = sanitize_text($row['nomorSertifikat'] ?? '', 80);
                            if ($ns !== '') {
                                $p['nomorSertifikat'] = $ns;
                            } elseif (!isset($p['nomorSertifikat'])) {
                                $p['nomorSertifikat'] = null;
                            }
                        }
                        $p['updatedAt'] = $now;
                        $updatedCount++;
                        $found = true;
                        break;
                    }
                }
                unset($p);
                if (!$found) {
                    $notFound[] = $code;
                }
            }

            return ['updatedCount' => $updatedCount, 'notFoundCodes' => $notFound];
        });
    }

    public function adminUpdateSettings(array $payload): array
    {
        return $this->withLockedState(function (array &$state) use ($payload) {
            if (isset($payload['registrationOpen']) && is_bool($payload['registrationOpen'])) {
                $state['settings']['registrationOpen'] = $payload['registrationOpen'];
            }
            if (isset($payload['examLink']) && is_string($payload['examLink'])) {
                $state['settings']['examLink'] = trim($payload['examLink']);
            }
            if (isset($payload['examLinkEnabled']) && is_bool($payload['examLinkEnabled'])) {
                $state['settings']['examLinkEnabled'] = $payload['examLinkEnabled'];
            }
            if (isset($payload['certificate']) && is_array($payload['certificate'])) {
                $curCert = $state['settings']['certificate'] ?? self::defaultCertificateSettings();
                $state['settings']['certificate'] = $this->normalizeCertificateSettings($payload['certificate'], $curCert);
            }
            $state['settings']['updatedAt'] = gmdate('c');
            return $this->getSettings($state);
        });
    }

    public function reencryptAllPortalPasswords(string $oldKeyBin, string $newKeyBin): int
    {
        return $this->withLockedState(function (array &$state) use ($oldKeyBin, $newKeyBin): int {
            $count = 0;
            foreach ($state['coordinators'] as &$c) {
                $enc = $c['portalPasswordEncrypted'] ?? null;
                if (!is_string($enc) || $enc === '') {
                    continue;
                }
                $plain = decrypt_portal_password_with_key($enc, $oldKeyBin);
                if ($plain === null) {
                    $plain = decrypt_portal_password_with_key($enc, $newKeyBin);
                }
                if ($plain !== null) {
                    $c['portalPasswordEncrypted'] = encrypt_portal_password_with_key($plain, $newKeyBin);
                    $count++;
                }
            }
            unset($c);

            foreach ($state['participants'] as &$p) {
                $enc = $p['portalPasswordEncrypted'] ?? null;
                if (!is_string($enc) || $enc === '') {
                    continue;
                }
                $plain = decrypt_portal_password_with_key($enc, $oldKeyBin);
                if ($plain === null) {
                    $plain = decrypt_portal_password_with_key($enc, $newKeyBin);
                }
                if ($plain !== null) {
                    $p['portalPasswordEncrypted'] = encrypt_portal_password_with_key($plain, $newKeyBin);
                    $count++;
                }
            }
            unset($p);

            return $count;
        });
    }
}

class_alias('KompakbimaModel', 'KompakbimaRepository');
