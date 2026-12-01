<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $site = get_site_config();
        $events = get_all_events(false);
        $topRowEvents = array_slice($events, 0, 3);
        $bottomRowEvents = array_slice($events, 3);

        $this->view('home/index', [
            'site' => $site,
            'events' => $events,
            'topRowEvents' => $topRowEvents,
            'bottomRowEvents' => $bottomRowEvents,
            'pageTitle' => $site['eventName'] ?: 'MILAD MTsN 6 Tulungagung',
            'hideNavbar' => true,
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->view('errors/404', [
            'pageTitle' => 'Halaman Tidak Ditemukan',
        ]);
    }
}
