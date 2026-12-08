<?php
declare(strict_types=1);

class KompakbimaController extends Controller
{
    private KompakbimaModel $repo;

    public function __construct(string $currentPath = '/kompakbima')
    {
        parent::__construct($currentPath);
        $this->repo = new KompakbimaModel();
    }

    public function portal(): void
    {
        $site = get_site_config();
        $this->view('kompakbima/portal', [
            'repo' => $this->repo,
            'site' => $site,
            'kompakbimaEvent' => get_event_by_slug('kompakbima', true),
            'pageTitle' => 'Portal KOMPAKBIMA — ' . ($site['eventName'] ?? 'MTsN 6 Tulungagung'),
            'pageDescription' => 'Pendaftaran Mandiri, Kolektif Sekolah (.xlsx), Verifikasi Data, Kartu Tes, dan Pengumuman Golden Ticket (Kuota 50% Pendaftar) KOMPAKBIMA.',
            'loadKompakbimaLibs' => true,
        ]);
    }

    public function peserta(): void
    {
        $auth = get_session_auth();
        if (!$auth || $auth['role'] !== 'peserta') {
            $this->redirect('/kompakbima');
        }
        $this->view('kompakbima/peserta', [
            'repo' => $this->repo,
            'pageTitle' => 'Dashboard Peserta KOMPAKBIMA',
            'pageDescription' => 'Lengkapi biodata, unggah bukti pembayaran, cetak bukti pendaftaran, unduh Nomor Tes, dan pantau hasil Golden Ticket (Kuota 50% Pendaftar).',
            'loadKompakbimaLibs' => true,
        ]);
    }

    public function koordinator(): void
    {
        $auth = get_session_auth();
        if (!$auth || $auth['role'] !== 'koordinator') {
            $this->redirect('/kompakbima');
        }
        $this->view('kompakbima/koordinator', [
            'repo' => $this->repo,
            'pageTitle' => 'Dashboard Koordinator Sekolah — KOMPAKBIMA',
            'pageDescription' => 'Kelola peserta kolektif sekolah, kredensial Guru Penanggung Jawab, bukti pembayaran kolektif, dan unduh Kartu & Nomor Tes.',
            'loadKompakbimaLibs' => true,
        ]);
    }

    public function admin(): void
    {
        $this->view('kompakbima/admin', [
            'repo' => $this->repo,
            'pageTitle' => 'Panel Admin Panitia — KOMPAKBIMA',
            'pageDescription' => 'Verifikasi data & bukti pembayaran peserta, cetak bukti pendaftaran, kelola kredensial tes, peringkat Golden Ticket (Kuota 50% Pendaftar), dan link ujian.',
            'loadKompakbimaLibs' => true,
        ]);
    }

    public function fallback(): void
    {
        $this->redirect('/kompakbima');
    }

    public function api(string $subpath = ''): never
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $fullApiPath = '/api/kompakbima/' . ltrim($subpath, '/');
        handle_kompakbima_api($method, $fullApiPath, $this->repo);
    }
}
