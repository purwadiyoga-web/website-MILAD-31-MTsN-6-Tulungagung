<?php
declare(strict_types=1);

function format_whatsapp_url(string $phone, string $prefillText = ''): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if ($digits === '') {
        return '#';
    }
    if (str_starts_with($digits, '0062')) {
        $digits = substr($digits, 2);
    } elseif (str_starts_with($digits, '0')) {
        $digits = '62' . ltrim($digits, '0');
    } elseif (str_starts_with($digits, '8')) {
        $digits = '62' . $digits;
    }
    $url = 'https://wa.me/' . $digits;
    if ($prefillText !== '') {
        $url .= '?text=' . rawurlencode($prefillText);
    }
    return $url;
}

function get_site_config(): array
{
    static $cached = null;
    if (is_array($cached) && empty($GLOBALS['__webmaster_cache_dirty'])) {
        return $cached;
    }
    $model = new WebmasterModel();
    $config = $model->getSiteConfig();
    $cached = $config;
    unset($GLOBALS['__webmaster_cache_dirty']);
    return $config;
}

function get_all_events(bool $includeHidden = false): array
{
    static $cachedAll = null;
    if (!is_array($cachedAll) || !empty($GLOBALS['__webmaster_cache_dirty'])) {
        $model = new WebmasterModel();
        $cachedAll = $model->getEvents();
        unset($GLOBALS['__webmaster_cache_dirty']);
    }
    if ($includeHidden) {
        return $cachedAll;
    }
    return array_values(array_filter($cachedAll, fn(array $ev) => ($ev['isVisible'] ?? true) === true));
}

function get_event_by_slug(string $slug, bool $includeHidden = false): ?array
{
    foreach (get_all_events($includeHidden) as $event) {
        if (($event['slug'] ?? '') === $slug) {
            return $event;
        }
    }
    return null;
}

function invalidate_webmaster_cache(): void
{
    $GLOBALS['__webmaster_cache_dirty'] = true;
}

function get_registration_status_meta(array $event): array
{
    $status = $event['registrationStatus'] ?? (($event['status'] ?? 'open') === 'open' ? 'open' : 'upcoming');
    switch ($status) {
        case 'closed':
            return [
                'code' => 'closed',
                'label' => 'Pendaftaran Ditutup',
                'badgeClass' => 'bg-red-500/15 text-red-700 dark:text-rose-300 border-red-500/30',
                'isOpen' => false,
            ];
        case 'upcoming':
            return [
                'code' => 'upcoming',
                'label' => 'Pendaftaran Segera Dibuka',
                'badgeClass' => 'bg-amber-500/15 text-amber-800 dark:text-amber-300 border-amber-500/30',
                'isOpen' => false,
            ];
        default:
            return [
                'code' => 'open',
                'label' => 'Pendaftaran Dibuka',
                'badgeClass' => 'bg-brand-mint/15 text-th-accent-ink border-brand-mint/40',
                'isOpen' => true,
            ];
    }
}

function get_execution_status_meta(array $event): array
{
    $status = $event['executionStatus'] ?? 'upcoming';
    switch ($status) {
        case 'ongoing':
            return [
                'code' => 'ongoing',
                'label' => 'Pelaksanaan Berlangsung',
                'badgeClass' => 'bg-brand-mint/20 text-th-accent-ink border-brand-mint/50',
            ];
        case 'paused':
            return [
                'code' => 'paused',
                'label' => 'Pelaksanaan Dijeda / Ditunda',
                'badgeClass' => 'bg-amber-500/15 text-amber-800 dark:text-amber-300 border-amber-500/35',
            ];
        case 'finished':
            return [
                'code' => 'finished',
                'label' => 'Pelaksanaan Selesai',
                'badgeClass' => 'bg-th-surface-alt text-th-ink-muted border-th-border-strong',
            ];
        default:
            return [
                'code' => 'upcoming',
                'label' => 'Terjadwal',
                'badgeClass' => 'bg-th-surface-alt text-th-ink-muted border-th-border',
            ];
    }
}

function get_available_event_icons(): array
{
    return [
        'kompakbima' => 'Buku Olimpiade / Akademik',
        'kaligrafi' => 'Kaligrafi & Seni Khat',
        'menyanyi-islami' => 'Mikrofon / Vokal',
        'pidato-inggris' => 'Pidato & Bahasa',
        'hadroh' => 'Rebana / Festival Hadrah',
        'trophy' => 'Piala Kejuaraan / Umum',
        'quran' => 'Keagamaan / MTQ / MHQ',
        'science' => 'Sains / Matematika / KSM',
        'sports' => 'Olahraga & Ketangkasan',
    ];
}

function render_madrasah_logo_blob(string $className = 'w-11 h-11'): string
{
    $site = get_site_config();
    $cls = e($className);
    $logoRaw = !empty($site['logoUrl']) ? (string)$site['logoUrl'] : 'assets/images/logo-milad-31.png';
    $logoUrl = e(resolve_media_url($logoRaw));
    $alt = e('Logo ' . ($site['editionLabel'] ?? 'MILAD') . ' ' . ($site['schoolName'] ?? 'MTsN 6 Tulungagung'));
    return <<<HTML
<div class="relative flex items-center justify-center shrink-0 rounded-full overflow-hidden ring-2 ring-brand-mint/45 shadow-md shadow-black/30 bg-brand-darker transition-transform duration-300 group-hover:scale-105 {$cls}">
  <img src="{$logoUrl}" alt="{$alt}" class="w-full h-full object-cover scale-[1.03]" />
</div>
HTML;
}

function render_madrasah_dome_icon(string $className = 'w-11 h-8'): string
{
    $cls = e($className);
    return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <path d="M32 6C24 14 22 22 22 26H42C42 22 40 14 32 6Z" />
  <path d="M32 2V6" />
  <path d="M12 26V38H52V26" />
  <path d="M8 38H56" />
  <path d="M18 26V38M27 26V38M37 26V38M46 26V38" />
  <path d="M16 20C14 22 14 26 14 26H22" />
  <path d="M48 20C50 22 50 26 50 26H42" />
</svg>
HTML;
}

function render_event_icon(string $iconKey, string $className = 'w-16 h-16'): string
{
    $cls = e($className);
    switch ($iconKey) {
        case 'kompakbima':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <path d="M12 22C12 20.8954 12.8954 20 14 20H28C30.2091 20 32 21.7909 32 24V48C32 45.7909 30.2091 44 28 44H14C12.8954 44 12 43.1046 12 42V22Z" />
  <path d="M52 22C52 20.8954 51.1046 20 50 20H36C33.7909 20 32 21.7909 32 24V48C32 45.7909 33.7909 44 36 44H50C51.1046 44 52 43.1046 52 42V22Z" />
  <path d="M17 27H26M17 32H24M17 37H26" />
  <path d="M38 28H46M42 24V32" stroke="#28d08a" />
  <path d="M38 37H46" stroke="#28d08a" />
  <path d="M32 8L33.5 11.5L37 13L33.5 14.5L32 18L30.5 14.5L27 13L30.5 11.5L32 8Z" stroke="#28d08a" />
</svg>
HTML;
        case 'kaligrafi':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <circle cx="26" cy="24" r="12" />
  <circle cx="38" cy="24" r="12" />
  <circle cx="32" cy="35" r="12" />
  <path d="M32 27L28 37L32 41L36 37L32 27Z" stroke="#28d08a" />
  <circle cx="32" cy="34" r="1.2" fill="#28d08a" />
</svg>
HTML;
        case 'menyanyi-islami':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <rect x="26" y="12" width="12" height="22" rx="6" />
  <path d="M20 28C20 34.6274 25.3726 40 32 40C38.6274 40 44 34.6274 44 28" />
  <path d="M32 40V50" />
  <path d="M24 50H40" />
  <path d="M14 22C12.5 25 12.5 29 14 32" stroke="#28d08a" />
  <path d="M50 22C51.5 25 51.5 29 50 32" stroke="#28d08a" />
</svg>
HTML;
        case 'pidato-inggris':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <rect x="12" y="14" width="24" height="16" rx="4" />
  <path d="M18 30L14 35V30" />
  <rect x="28" y="26" width="24" height="16" rx="4" />
  <path d="M46 42L50 47V42" />
  <path d="M18 20H30M18 24H25" stroke="#28d08a" />
  <path d="M34 32H46M34 36H41" stroke="#28d08a" />
</svg>
HTML;
        case 'trophy':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <path d="M20 14H44V26C44 32.6274 38.6274 38 32 38C25.3726 38 20 32.6274 20 26V14Z" />
  <path d="M20 18H12C12 24 15 28 20 28" />
  <path d="M44 18H52C52 24 49 28 44 28" />
  <path d="M32 38V48" />
  <path d="M22 52H42L40 48H24L22 52Z" stroke="#28d08a" />
</svg>
HTML;
        case 'quran':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <path d="M12 18L32 24L52 18V44L32 50L12 44V18Z" />
  <path d="M32 24V50" />
  <path d="M22 10L32 15L42 10" stroke="#28d08a" />
  <circle cx="32" cy="10" r="2" fill="#28d08a" />
</svg>
HTML;
        case 'science':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <circle cx="32" cy="32" r="4" fill="#28d08a" stroke="none" />
  <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(30 32 32)" />
  <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(-30 32 32)" />
  <ellipse cx="32" cy="32" rx="9" ry="22" stroke="#28d08a" />
</svg>
HTML;
        case 'sports':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <circle cx="32" cy="32" r="18" />
  <polygon points="32,20 40,26 37,36 27,36 24,26" stroke="#28d08a" />
  <path d="M32 14V20M49 26L40 26M43 46L37 36M21 46L27 36M15 26L24 26" />
</svg>
HTML;
        default:
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <circle cx="28" cy="34" r="14" />
  <circle cx="28" cy="34" r="10" />
  <circle cx="28" cy="18" r="1.5" fill="currentColor" />
  <circle cx="42" cy="26" r="1.5" fill="currentColor" />
  <circle cx="42" cy="42" r="1.5" fill="currentColor" />
  <circle cx="28" cy="50" r="1.5" fill="currentColor" />
  <circle cx="14" cy="42" r="1.5" fill="currentColor" />
  <circle cx="14" cy="26" r="1.5" fill="currentColor" />
  <path d="M44 18V10L52 8V16" stroke="#28d08a" />
  <circle cx="42" cy="18" r="2" stroke="#28d08a" />
  <circle cx="50" cy="16" r="2" stroke="#28d08a" />
</svg>
HTML;
    }
}
