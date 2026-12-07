<?php
declare(strict_types=1);

class UltramanController extends Controller
{
    private WebmasterModel $webmaster;
    private KompakbimaModel $kompakbima;

    public function __construct(string $currentPath = '/ultraman')
    {
        parent::__construct($currentPath);
        $this->webmaster = new WebmasterModel();
        $this->kompakbima = new KompakbimaModel();
    }

    private function baseRedirectUrl(string $tab = 'overview', string $editSlug = ''): string
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $isDirectFile = str_ends_with(strtolower($script), '/ultraman.php');
        $base = $isDirectFile ? '/ultraman.php' : '/ultraman';
        $params = ['tab' => $tab];
        if ($editSlug !== '') {
            $params['edit'] = $editSlug;
        }
        return $base . '?' . http_build_query($params);
    }

    private function redirectToTab(string $tab = 'overview', string $editSlug = ''): never
    {
        $this->redirect($this->baseRedirectUrl($tab, $editSlug));
    }

    public function index(): void
    {
        $session = get_webmaster_session();
        $isAuthenticated = $session !== null;
        $isClaimed = $this->webmaster->isWebmasterClaimed();
        $envPassConfigured = $this->webmaster->isEnvPasscodeConfigured();

        $activeTab = sanitize_text($_GET['tab'] ?? 'overview', 40) ?: 'overview';
        $allowedTabs = ['overview', 'milad', 'events', 'juknis', 'contacts', 'system'];
        if (!in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'overview';
        }

        $editSlug = sanitize_slug((string)($_GET['edit'] ?? ''));
        $events = $this->webmaster->getEvents();
        $editingEvent = null;
        if ($editSlug !== '') {
            foreach ($events as $ev) {
                if ($ev['slug'] === $editSlug) {
                    $editingEvent = $ev;
                    break;
                }
            }
        }

        $kompakbimaOverview = $isAuthenticated ? $this->kompakbima->getAdminOverview() : null;

        $this->view('ultraman/dashboard', [
            'pageTitle' => 'Ultraman Webmaster Dashboard — MILAD MTsN 6 Tulungagung',
            'pageDescription' => 'Panel manajemen webmaster untuk mengatur edisi Milad, cabang lomba, pendaftaran & pelaksanaan, Juknis PDF, CP & grup WhatsApp.',
            'hideNavbar' => true,
            'hideFooter' => true,
            'isAuthenticated' => $isAuthenticated,
            'webmasterUser' => $session['sub'] ?? $this->webmaster->getWebmasterUsername(),
            'isClaimed' => $isClaimed,
            'envPassConfigured' => $envPassConfigured,
            'activeTab' => $activeTab,
            'site' => $this->webmaster->getSiteConfig(),
            'events' => $events,
            'editingEvent' => $editingEvent,
            'kompakbimaOverview' => $kompakbimaOverview,
            'kompakbimaAdminUsername' => $this->kompakbima->getAdminUsername(),
            'kompakbimaAdminClaimed' => $this->kompakbima->isAdminClaimed(),
            'kompakbimaEnvPassConfigured' => $this->kompakbima->isAdminEnvPasscodeConfigured(),
            'credentialKeyValue' => get_credential_key_source_value(),
            'isCredentialKeyEnv' => is_credential_key_configured(),
            'dbDriver' => $this->webmaster->getDriver(),
            'flash' => $this->getFlash(),
            'csrfToken' => csrf_token(),
            'formActionBase' => str_ends_with(strtolower($_SERVER['SCRIPT_NAME'] ?? ''), '/ultraman.php') ? '/ultraman.php' : '/ultraman',
        ]);
    }

    public function exportConfig(): void
    {
        if (get_webmaster_session() === null) {
            $this->redirectToTab('overview');
        }
        $json = $this->webmaster->exportFullConfigJson();
        $fileName = 'backup-web-milad-' . date('Ymd-His') . '.json';
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Cache-Control: no-store');
        echo $json;
        exit;
    }

    public function handlePost(string $routeAction = ''): void
    {
        $action = sanitize_text($_POST['action'] ?? $routeAction, 60);
        $returnTab = sanitize_text($_POST['return_tab'] ?? 'overview', 40) ?: 'overview';

        $this->verifyPostSecurity($this->baseRedirectUrl($returnTab));

        // 1. Setup awal / claim Webmaster jika belum ada di .env maupun storage
        if ($action === 'claim_webmaster') {
            if ($this->webmaster->isWebmasterClaimed()) {
                $this->setFlash('error', 'Akun webmaster sudah diklaim sebelumnya.');
                $this->redirectToTab('overview');
            }
            $user = sanitize_text($_POST['username'] ?? '', 60);
            $pass = (string)($_POST['password'] ?? '');
            $confirm = (string)($_POST['password_confirm'] ?? '');
            if ($user === '' || strlen($pass) < 6) {
                $this->setFlash('error', 'Username wajib diisi dan password minimal 6 karakter.');
                $this->redirectToTab('overview');
            }
            if (!hash_equals($pass, $confirm)) {
                $this->setFlash('error', 'Konfirmasi password tidak cocok.');
                $this->redirectToTab('overview');
            }
            if ($this->webmaster->claimFirstRunCredentials($user, $pass)) {
                set_webmaster_session($user);
                $this->setFlash('success', 'Akun Webmaster berhasil dibuat dan Anda telah masuk.');
            } else {
                $this->setFlash('error', 'Gagal menyimpan kredensial Webmaster.');
            }
            $this->redirectToTab('overview');
        }

        // 2. Login Webmaster
        if ($action === 'login') {
            $user = sanitize_text($_POST['username'] ?? '', 60);
            $pass = (string)($_POST['password'] ?? '');
            if ($user === '' || $pass === '' || !$this->webmaster->verifyWebmasterCredentials($user, $pass)) {
                $this->setFlash('error', 'Username atau password Webmaster tidak sesuai.');
                $this->redirectToTab('overview');
            }
            set_webmaster_session($user);
            $this->setFlash('success', 'Selamat datang di Ultraman Webmaster Dashboard.');
            $this->redirectToTab('overview');
        }

        // 3. Logout Webmaster
        if ($action === 'logout') {
            clear_webmaster_session();
            $this->setFlash('success', 'Anda telah keluar dari sesi Webmaster.');
            $this->redirectToTab('overview');
        }

        // Semua aksi di bawah ini wajib terautentikasi sebagai Webmaster
        if (get_webmaster_session() === null) {
            $this->setFlash('error', 'Sesi Webmaster telah berakhir. Silakan masuk kembali.');
            $this->redirectToTab('overview');
        }

        switch ($action) {
            case 'advance_milad':
                $updateEvents = !empty($_POST['update_event_years']);
                $newSite = $this->webmaster->advanceToNextMilad($updateEvents);
                $this->setFlash(
                    'success',
                    'Berhasil dinaikkan ke ' . $newSite['editionLabel'] . ' (' . $newSite['year'] . ')'
                    . ($updateEvents ? ' beserta penyesuaian tahun pada seluruh cabang lomba.' : '.')
                );
                $this->redirectToTab('milad');

            case 'save_site':
                $uploadedLogo = $this->handleFileUpload('logo_file', ['image/png', 'image/jpeg', 'image/webp'], 'assets/images', 'logo-milad', 2500000);
                $payload = $_POST;
                if ($uploadedLogo !== null) {
                    $payload['logoUrl'] = $uploadedLogo['relativePath'];
                }
                $this->webmaster->updateSiteConfig($payload);
                $this->setFlash('success', 'Identitas situs, edisi Milad, dan pengaturan beranda berhasil disimpan.');
                $this->redirectToTab($returnTab);

            case 'save_contacts_global':
                $current = $this->webmaster->getSiteConfig();
                $payload = array_merge($current, [
                    'secretariatContactPerson' => $_POST['secretariatContactPerson'] ?? $current['secretariatContactPerson'],
                    'secretariatPhone' => $_POST['secretariatPhone'] ?? $current['secretariatPhone'],
                    'secretariatContactPerson2' => $_POST['secretariatContactPerson2'] ?? ($current['secretariatContactPerson2'] ?? ''),
                    'secretariatPhone2' => $_POST['secretariatPhone2'] ?? ($current['secretariatPhone2'] ?? ''),
                    'secretariatEmail' => $_POST['secretariatEmail'] ?? $current['secretariatEmail'],
                    'instagramHandle' => $_POST['instagramHandle'] ?? $current['instagramHandle'],
                    'officialWebsite' => $_POST['officialWebsite'] ?? ($current['officialWebsite'] ?? 'https://mtsn6tulungagung.sch.id'),
                    'address' => $_POST['address'] ?? $current['address'],
                    'whatsappGroupLabel' => $_POST['whatsappGroupLabel'] ?? $current['whatsappGroupLabel'],
                    'whatsappGroupUrl' => $_POST['whatsappGroupUrl'] ?? $current['whatsappGroupUrl'],
                    'whatsappGroupEnabled' => !empty($_POST['whatsappGroupEnabled']),
                ]);
                $this->webmaster->updateSiteConfig($payload);
                $this->setFlash('success', 'Data Contact Person, Website Resmi & Grup WhatsApp Sekretariat berhasil diperbarui.');
                $this->redirectToTab('contacts');

            case 'save_event':
                $existingSlug = sanitize_slug((string)($_POST['existing_slug'] ?? ''));
                $input = $_POST;
                $uploadedPdf = $this->handleFileUpload('juknis_pdf_file', ['application/pdf'], 'assets/juknis', 'juknis-' . ($existingSlug ?: 'lomba'), 8000000);
                if ($uploadedPdf !== null) {
                    $input['pdfUrl'] = $uploadedPdf['relativePath'];
                    $input['pdfFileName'] = $uploadedPdf['downloadName'];
                    $input['isJuknisReady'] = '1';
                }
                $uploadedBrosur = $this->handleFileUpload('brosur_image_file', ['image/png', 'image/jpeg', 'image/webp'], 'assets/images', 'brosur-' . ($existingSlug ?: 'lomba'), 4000000);
                if ($uploadedBrosur !== null) {
                    $input['brosurImageUrl'] = $uploadedBrosur['relativePath'];
                }
                $uploadedPartnerLogo = $this->handleFileUpload('partner_logo_file', ['image/png', 'image/jpeg', 'image/webp'], 'assets/images', 'partner-' . ($existingSlug ?: 'lomba'), 2500000);
                if ($uploadedPartnerLogo !== null) {
                    $input['partnerLogoUrl'] = $uploadedPartnerLogo['relativePath'];
                }
                try {
                    $saved = $this->webmaster->saveEvent($input, $existingSlug !== '' ? $existingSlug : null);
                    if ($saved['slug'] === 'kompakbima') {
                        $this->kompakbima->adminUpdateSettings([
                            'registrationOpen' => $saved['registrationStatus'] === 'open',
                        ]);
                    }
                    $this->setFlash('success', 'Data cabang lomba "' . $saved['title'] . '" berhasil disimpan.');
                } catch (Throwable $e) {
                    $this->setFlash('error', $e->getMessage());
                }
                $this->redirectToTab('events');

            case 'toggle_event_status':
                $slug = sanitize_slug((string)($_POST['slug'] ?? ''));
                $patch = [];
                if (isset($_POST['registrationStatus'])) {
                    $patch['registrationStatus'] = (string)$_POST['registrationStatus'];
                }
                if (isset($_POST['executionStatus'])) {
                    $patch['executionStatus'] = (string)$_POST['executionStatus'];
                }
                if (isset($_POST['isVisible'])) {
                    $patch['isVisible'] = (string)$_POST['isVisible'] === '1';
                }
                $updated = $this->webmaster->updateEventStatuses($slug, $patch);
                if ($updated) {
                    if ($updated['slug'] === 'kompakbima' && isset($patch['registrationStatus'])) {
                        $this->kompakbima->adminUpdateSettings([
                            'registrationOpen' => $updated['registrationStatus'] === 'open',
                        ]);
                    }
                    $this->setFlash('success', 'Status lomba "' . $updated['shortTitle'] . '" diperbarui.');
                } else {
                    $this->setFlash('error', 'Cabang lomba tidak ditemukan.');
                }
                $this->redirectToTab($returnTab);

            case 'bulk_registration':
                $targetStatus = (string)($_POST['registrationStatus'] ?? 'open');
                $this->webmaster->bulkSetRegistrationStatus($targetStatus);
                $this->kompakbima->adminUpdateSettings([
                    'registrationOpen' => $targetStatus === 'open',
                ]);
                $this->setFlash('success', 'Seluruh pendaftaran cabang lomba berhasil diatur ke status: ' . strtoupper($targetStatus) . '.');
                $this->redirectToTab('events');

            case 'move_event':
                $slug = sanitize_slug((string)($_POST['slug'] ?? ''));
                $dir = (string)($_POST['direction'] ?? 'up');
                $this->webmaster->moveEvent($slug, $dir);
                $this->setFlash('success', 'Urutan tampilan cabang lomba diperbarui.');
                $this->redirectToTab('events');

            case 'delete_event':
                $slug = sanitize_slug((string)($_POST['slug'] ?? ''));
                if ($this->webmaster->deleteEvent($slug)) {
                    $this->setFlash('success', 'Cabang lomba berhasil dihapus.');
                } else {
                    $this->setFlash('error', 'Event portal khusus KOMPAKBIMA tidak dihapus permanen; gunakan tombol Sembunyikan jika ingin menonaktifkan.');
                }
                $this->redirectToTab('events');

            case 'update_juknis_quick':
                $slug = sanitize_slug((string)($_POST['slug'] ?? ''));
                $patch = [
                    'pdfUrl' => (string)($_POST['pdfUrl'] ?? ''),
                    'pdfFileName' => (string)($_POST['pdfFileName'] ?? ''),
                    'documentCode' => (string)($_POST['documentCode'] ?? ''),
                    'lastUpdated' => (string)($_POST['lastUpdated'] ?? ''),
                    'googleFormUrl' => (string)($_POST['googleFormUrl'] ?? ''),
                    'brosurImageUrl' => (string)($_POST['brosurImageUrl'] ?? ''),
                    'isJuknisReady' => !empty($_POST['isJuknisReady']),
                ];
                if (isset($_POST['generalRulesText'])) {
                    $patch['generalRulesText'] = (string)$_POST['generalRulesText'];
                }
                if (isset($_POST['scoringCriteriaText'])) {
                    $patch['scoringCriteriaText'] = (string)$_POST['scoringCriteriaText'];
                }
                if (isset($_POST['prizesText'])) {
                    $patch['prizesText'] = (string)$_POST['prizesText'];
                }
                $uploadedPdf = $this->handleFileUpload('juknis_pdf_file', ['application/pdf'], 'assets/juknis', 'juknis-' . ($slug ?: 'lomba'), 8000000);
                if ($uploadedPdf !== null) {
                    $patch['pdfUrl'] = $uploadedPdf['relativePath'];
                    $patch['pdfFileName'] = $uploadedPdf['downloadName'];
                    $patch['isJuknisReady'] = true;
                }
                $uploadedBrosur = $this->handleFileUpload('brosur_image_file', ['image/png', 'image/jpeg', 'image/webp'], 'assets/images', 'brosur-' . ($slug ?: 'lomba'), 4000000);
                if ($uploadedBrosur !== null) {
                    $patch['brosurImageUrl'] = $uploadedBrosur['relativePath'];
                }
                $updated = $this->webmaster->updateEventJuknis($slug, $patch);
                if ($updated) {
                    $this->setFlash('success', 'Dokumen Juknis, Pedoman Pelaksanaan & Tautan "' . $updated['shortTitle'] . '" berhasil diperbarui.');
                } else {
                    $this->setFlash('error', 'Cabang lomba tidak ditemukan.');
                }
                $this->redirectToTab('juknis');

            case 'update_event_contact':
                $slug = sanitize_slug((string)($_POST['slug'] ?? ''));
                $updated = $this->webmaster->updateEventContactAndGroup($slug, [
                    'contactPersonName' => (string)($_POST['contactPersonName'] ?? ''),
                    'contactPersonPhone' => (string)($_POST['contactPersonPhone'] ?? ''),
                    'whatsappGroupLabel' => (string)($_POST['whatsappGroupLabel'] ?? ''),
                    'whatsappGroupUrl' => (string)($_POST['whatsappGroupUrl'] ?? ''),
                ]);
                if ($updated) {
                    $this->setFlash('success', 'CP & Grup WhatsApp untuk "' . $updated['shortTitle'] . '" berhasil diperbarui.');
                } else {
                    $this->setFlash('error', 'Cabang lomba tidak ditemukan.');
                }
                $this->redirectToTab('contacts');

            case 'update_kompakbima_settings':
                $examLink = trim((string)($_POST['examLink'] ?? ''));
                if (!validate_safe_http_url($examLink)) {
                    $this->setFlash('error', 'Link ujian harus diawali dengan https:// atau http://');
                    $this->redirectToTab('system');
                }
                $regOpen = !empty($_POST['registrationOpen']);
                $this->kompakbima->adminUpdateSettings([
                    'registrationOpen' => $regOpen,
                    'examLink' => $examLink,
                    'examLinkEnabled' => !empty($_POST['examLinkEnabled']),
                ]);
                $this->webmaster->updateEventStatuses('kompakbima', [
                    'registrationStatus' => $regOpen ? 'open' : 'closed',
                ]);
                $this->setFlash('success', 'Pengaturan portal & ujian KOMPAKBIMA berhasil disimpan.');
                $this->redirectToTab('system');

            case 'update_kompakbima_certificate':
                $imgMimes = ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'];
                $uploadErrors = [];
                $resolveUploadedOrField = function (string $fileField, string $textField, string $prefix) use ($imgMimes, &$uploadErrors): string {
                    $up = $this->handleFileUpload($fileField, $imgMimes, 'assets/images/cert', $prefix, 2500000);
                    if ($up !== null) {
                        return $up['relativePath'];
                    }
                    if (!empty($this->lastUploadError)) {
                        $uploadErrors[] = $this->lastUploadError;
                        $this->lastUploadError = null;
                    }
                    return trim((string)($_POST[$textField] ?? ''));
                };

                $certPayload = [
                    'certificateEnabled' => !empty($_POST['certificateEnabled']),
                    'scoreDisplayMode' => (string)($_POST['scoreDisplayMode'] ?? 'detail'),
                    'goldenTitle' => (string)($_POST['goldenTitle'] ?? ''),
                    'regularTitle' => (string)($_POST['regularTitle'] ?? ''),
                    'cityDate' => (string)($_POST['cityDate'] ?? ''),
                    'numberTemplate' => (string)($_POST['numberTemplate'] ?? ''),
                    'kemenagLogoUrl' => $resolveUploadedOrField('cert_kemenag_logo_file', 'kemenagLogoUrl', 'logo-kemenag'),
                    'madrasahLogoUrl' => $resolveUploadedOrField('cert_madrasah_logo_file', 'madrasahLogoUrl', 'logo-mtsn6'),
                    'miladLogoUrl' => $resolveUploadedOrField('cert_milad_logo_file', 'miladLogoUrl', 'logo-milad'),
                    'partnerLogoUrl' => $resolveUploadedOrField('cert_partner_logo_file', 'partnerLogoUrl', 'logo-partner'),
                    'ketuaPanitia' => [
                        'roleLabel' => (string)($_POST['ketua_roleLabel'] ?? ''),
                        'name' => (string)($_POST['ketua_name'] ?? ''),
                        'nip' => (string)($_POST['ketua_nip'] ?? ''),
                        'signatureUrl' => $resolveUploadedOrField('cert_ketua_ttd_file', 'ketua_signatureUrl', 'ttd-ketua'),
                        'stampUrl' => $resolveUploadedOrField('cert_ketua_stamp_file', 'ketua_stampUrl', 'stempel-ketua'),
                    ],
                    'kepalaMadrasah' => [
                        'roleLabel' => (string)($_POST['kepala_roleLabel'] ?? ''),
                        'name' => (string)($_POST['kepala_name'] ?? ''),
                        'nip' => (string)($_POST['kepala_nip'] ?? ''),
                        'signatureUrl' => $resolveUploadedOrField('cert_kepala_ttd_file', 'kepala_signatureUrl', 'ttd-kepala'),
                        'stampUrl' => $resolveUploadedOrField('cert_kepala_stamp_file', 'kepala_stampUrl', 'stempel-kepala'),
                    ],
                    'rekanan' => [
                        'roleLabel' => (string)($_POST['rekanan_roleLabel'] ?? ''),
                        'subLabel' => (string)($_POST['rekanan_subLabel'] ?? ''),
                        'name' => (string)($_POST['rekanan_name'] ?? ''),
                        'signatureUrl' => $resolveUploadedOrField('cert_rekanan_ttd_file', 'rekanan_signatureUrl', 'ttd-rekanan'),
                        'stampUrl' => $resolveUploadedOrField('cert_rekanan_stamp_file', 'rekanan_stampUrl', 'stempel-rekanan'),
                    ],
                ];
                $this->kompakbima->adminUpdateSettings(['certificate' => $certPayload]);
                if (count($uploadErrors) > 0) {
                    $this->setFlash('error', implode(' ', $uploadErrors));
                } else {
                    $this->setFlash('success', 'Pengaturan sertifikat KOMPAKBIMA (penandatangan, TTD, stempel & logo) berhasil disimpan.');
                }
                $this->redirectToTab('system');

            case 'update_kompakbima_admin_auth':
                if (env_val('KOMPAKBIMA_ADMIN_PASSCODE') !== '') {
                    $this->setFlash('error', 'Password Admin KOMPAKBIMA saat ini dikunci oleh variabel .env KOMPAKBIMA_ADMIN_PASSCODE.');
                    $this->redirectToTab('system');
                }
                $user = sanitize_text($_POST['username'] ?? '', 60);
                $pass = (string)($_POST['password'] ?? '');
                if ($user === '' || strlen($pass) < 6) {
                    $this->setFlash('error', 'Username wajib diisi dan password Admin KOMPAKBIMA minimal 6 karakter.');
                    $this->redirectToTab('system');
                }
                $this->kompakbima->adminUpdateAdminCredentials($user, $pass);
                $this->setFlash('success', 'Kredensial Admin Panitia KOMPAKBIMA berhasil diperbarui.');
                $this->redirectToTab('system');

            case 'update_webmaster_auth':
                if ($this->webmaster->isEnvPasscodeConfigured()) {
                    $this->setFlash('error', 'Password Webmaster saat ini dikunci oleh variabel .env ULTRAMAN_ADMIN_PASSCODE.');
                    $this->redirectToTab('system');
                }
                $user = sanitize_text($_POST['username'] ?? '', 60);
                $pass = (string)($_POST['password'] ?? '');
                if ($user === '' || strlen($pass) < 6) {
                    $this->setFlash('error', 'Username wajib diisi dan password Webmaster minimal 6 karakter.');
                    $this->redirectToTab('system');
                }
                if ($this->webmaster->updateWebmasterCredentials($user, $pass)) {
                    set_webmaster_session($user);
                    $this->setFlash('success', 'Username & password Webmaster berhasil diperbarui.');
                } else {
                    $this->setFlash('error', 'Gagal memperbarui kredensial Webmaster.');
                }
                $this->redirectToTab('system');

            case 'update_credential_key':
                $generateNew = !empty($_POST['generate_random']);
                $rawKey = $generateNew
                    ? bin2hex(random_bytes(32))
                    : str_replace(["\r", "\n", "\0"], '', trim((string)($_POST['credential_key'] ?? '')));
                if (strlen($rawKey) < 16) {
                    $this->setFlash('error', 'Token enkripsi KOMPAKBIMA minimal harus 16 karakter acak.');
                    $this->redirectToTab('system');
                }
                $oldKeyBin = get_credential_key_binary();
                $newKeyBin = derive_credential_key_binary($rawKey);
                $reencryptedCount = $this->kompakbima->reencryptAllPortalPasswords($oldKeyBin, $newKeyBin);
                $savedLocal = save_credential_key_locally($rawKey);
                $this->webmaster->updateCredentialKey($rawKey);
                if ($savedLocal) {
                    $this->setFlash('success', 'Token enkripsi berhasil diperbarui ke .env, penyimpanan kunci & database (' . $reencryptedCount . ' akun dienkripsi ulang dengan aman).');
                } else {
                    $this->setFlash('error', 'Gagal menulis token enkripsi ke file konfigurasi.');
                }
                $this->redirectToTab('system');

            case 'import_config':
                if (empty($_FILES['config_json']['tmp_name']) || !is_uploaded_file($_FILES['config_json']['tmp_name'])) {
                    $this->setFlash('error', 'Pilih file JSON konfigurasi untuk dipulihkan.');
                    $this->redirectToTab('system');
                }
                $raw = (string)file_get_contents($_FILES['config_json']['tmp_name']);
                if ($this->webmaster->importFullConfigJson($raw)) {
                    $this->setFlash('success', 'Konfigurasi situs & seluruh event berhasil dipulihkan dari file backup JSON.');
                } else {
                    $this->setFlash('error', 'Format file JSON backup tidak valid.');
                }
                $this->redirectToTab('system');

            case 'reset_default':
                $this->webmaster->resetToDefaultConfig();
                $this->setFlash('success', 'Pengaturan situs dan daftar cabang lomba dikembalikan ke konfigurasi awal.');
                $this->redirectToTab('system');

            default:
                $this->setFlash('error', 'Aksi Webmaster tidak dikenali.');
                $this->redirectToTab('overview');
        }
    }

    private ?string $lastUploadError = null;

    /**
     * Unggah file PDF / Gambar secara aman ke folder assets yang diizinkan.
     */
    private function handleFileUpload(string $fieldName, array $allowedMimes, string $relativeTargetDir, string $filePrefix, int $maxBytes): ?array
    {
        $this->lastUploadError = null;
        if (empty($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
            return null;
        }
        $file = $_FILES[$fieldName];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            $msg = 'Gagal mengunggah file (' . $fieldName . '). Pastikan ukuran file tidak melebihi batas server.';
            $this->lastUploadError = $msg;
            $this->setFlash('error', $msg);
            return null;
        }
        if ((int)($file['size'] ?? 0) > $maxBytes || (int)($file['size'] ?? 0) <= 0) {
            $msg = 'Ukuran file (' . $fieldName . ') melebihi batas maksimal yang diizinkan.';
            $this->lastUploadError = $msg;
            $this->setFlash('error', $msg);
            return null;
        }

        $detectedMime = '';
        if (class_exists('finfo')) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $detectedMime = strtolower(trim((string)$finfo->file($file['tmp_name'])));
        } else {
            $detectedMime = strtolower(trim((string)($file['type'] ?? '')));
        }
        // Normalisasi alias MIME gambar umum
        $mimeAlias = [
            'image/jpg' => 'image/jpeg',
            'image/pjpeg' => 'image/jpeg',
            'image/x-png' => 'image/png',
            'image/svg' => 'image/svg+xml',
        ];
        $detectedMime = $mimeAlias[$detectedMime] ?? $detectedMime;

        $origName = (string)($file['name'] ?? '');
        $extLower = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $sanitizedSvg = null;

        if (
            in_array('image/svg+xml', $allowedMimes, true) &&
            (
                $detectedMime === 'image/svg+xml' ||
                ($extLower === 'svg' && in_array($detectedMime, ['text/plain', 'text/xml', 'application/xml', 'text/html', 'application/octet-stream', ''], true))
            )
        ) {
            $rawSvg = (string)file_get_contents($file['tmp_name']);
            $sanitizedSvg = sanitize_svg_content($rawSvg);
            if ($sanitizedSvg === null) {
                $msg = 'File SVG tidak valid atau gagal diproses.';
                $this->lastUploadError = $msg;
                $this->setFlash('error', $msg);
                return null;
            }
            $detectedMime = 'image/svg+xml';
        } elseif (in_array($detectedMime, ['image/png', 'image/jpeg', 'image/webp'], true)) {
            $rawBytes = (string)file_get_contents($file['tmp_name']);
            $imgInfo = @getimagesizefromstring($rawBytes);
            if (!is_array($imgInfo) || empty($imgInfo['mime'])) {
                $msg = 'File gambar rusak atau format tidak dikenali.';
                $this->lastUploadError = $msg;
                $this->setFlash('error', $msg);
                return null;
            }
            $detectedMime = strtolower((string)$imgInfo['mime']);
        }

        if (!in_array($detectedMime, $allowedMimes, true)) {
            $msg = 'Tipe file tidak diizinkan (' . $detectedMime . '). Gunakan PNG, JPG, WebP, atau SVG.';
            $this->lastUploadError = $msg;
            $this->setFlash('error', $msg);
            return null;
        }

        // Validasi magic header sederhana untuk PDF
        if ($detectedMime === 'application/pdf') {
            $head = (string)file_get_contents($file['tmp_name'], false, null, 0, 5);
            if ($head !== '%PDF-') {
                $msg = 'File PDF tidak valid.';
                $this->lastUploadError = $msg;
                $this->setFlash('error', $msg);
                return null;
            }
        }

        $extMap = [
            'application/pdf' => 'pdf',
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            'image/svg+xml' => 'svg',
        ];
        $ext = $extMap[$detectedMime] ?? 'bin';
        $safePrefix = sanitize_slug($filePrefix) ?: 'file';
        $destFileName = $safePrefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(2)) . '.' . $ext;
        $cleanRelDir = trim($relativeTargetDir, '/');
        $targetDirAbs = BASE_DIR . '/' . $cleanRelDir;

        if (!is_dir($targetDirAbs)) {
            @mkdir($targetDirAbs, 0755, true);
        }

        $targetAbs = $targetDirAbs . '/' . $destFileName;
        $realDir = realpath($targetDirAbs);
        $realBase = realpath(BASE_DIR);
        if ($realDir === false || $realBase === false || !str_starts_with($realDir, $realBase . DIRECTORY_SEPARATOR)) {
            return null;
        }

        if ($sanitizedSvg !== null) {
            if (@file_put_contents($targetAbs, $sanitizedSvg, LOCK_EX) === false) {
                $msg = 'Gagal menyimpan file SVG ke direktori aset.';
                $this->lastUploadError = $msg;
                $this->setFlash('error', $msg);
                return null;
            }
        } elseif (!move_uploaded_file($file['tmp_name'], $targetAbs)) {
            $msg = 'Gagal menyimpan file ke direktori aset.';
            $this->lastUploadError = $msg;
            $this->setFlash('error', $msg);
            return null;
        }

        $origBase = preg_replace('/[^a-zA-Z0-9_.-]/', '-', basename($origName !== '' ? $origName : $destFileName)) ?: $destFileName;
        return [
            'relativePath' => $cleanRelDir . '/' . $destFileName,
            'downloadName' => $origBase,
        ];
    }
}
