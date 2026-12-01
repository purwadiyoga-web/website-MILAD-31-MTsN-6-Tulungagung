<?php
declare(strict_types=1);

class EventController extends Controller
{
    public function detail(string $slug): void
    {
        $event = get_event_by_slug($slug, false);
        if (!$event) {
            $this->redirect('/');
        }
        if (!empty($event['isStandalonePortal'])) {
            $this->redirect($event['routePath']);
        }

        $site = get_site_config();
        $otherEvents = array_values(array_filter(
            get_all_events(false),
            fn(array $item) => $item['slug'] !== $event['slug']
        ));

        $this->view('events/detail', [
            'site' => $site,
            'event' => $event,
            'otherEvents' => $otherEvents,
            'pageTitle' => $event['title'] . ' · ' . ($site['editionLabel'] ?? 'MILAD'),
            'pageDescription' => $event['summary'],
        ]);
    }
}
