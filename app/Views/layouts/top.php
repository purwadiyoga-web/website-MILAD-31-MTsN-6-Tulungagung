<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$pageTitle = $pageTitle ?? ($site['eventName'] ?? 'MILAD MTsN 6 Tulungagung');
$pageDescription = $pageDescription ?? ($site['websiteNote'] ?? 'Portal resmi rangkaian lomba dan informasi MILAD MTsN 6 Tulungagung.');
$currentPath = $currentPath ?? '/';
$hideNavbar = $hideNavbar ?? false;
$loadKompakbimaLibs = $loadKompakbimaLibs ?? false;

$isHome = $currentPath === '/';
$isKompakbima = str_starts_with($currentPath, '/kompakbima');
$logoRaw = !empty($site['logoUrl']) ? (string)$site['logoUrl'] : 'assets/images/logo-milad-31.png';
$faviconRaw = ($logoRaw === 'assets/images/logo-milad-31.png') ? 'assets/images/favicon.png' : $logoRaw;
$faviconUrl = resolve_media_url($faviconRaw);
?>
<!doctype html>
<html lang="id" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>" />
    <meta property="og:title" content="<?= e($pageTitle) ?>" />
    <meta property="og:description" content="<?= e($pageDescription) ?>" />
    <meta property="og:type" content="website" />
    <?php if ($faviconUrl !== ''): ?>
      <link rel="icon" type="image/png" href="<?= e($faviconUrl) ?>" />
      <link rel="shortcut icon" href="<?= e($faviconUrl) ?>" />
      <link rel="apple-touch-icon" href="<?= e($faviconUrl) ?>" />
      <meta property="og:image" content="<?= e($faviconUrl) ?>" />
    <?php endif; ?>
    <?php if (str_starts_with($currentPath, '/ultraman')): ?>
      <meta name="robots" content="noindex, nofollow" />
    <?php endif; ?>
    <script>
      (function () {
        var key = 'milad31_theme';
        var mode = 'auto';
        try {
          var saved = localStorage.getItem(key);
          if (saved === 'light' || saved === 'dark' || saved === 'auto') mode = saved;
        } catch (e) {}
        var isDark = mode === 'dark' || (mode === 'auto' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', isDark);
        document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
      })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            fontFamily: {
              heading: ['Montserrat', 'sans-serif'],
              body: ['Open Sans', 'sans-serif'],
            },
            colors: {
              brand: {
                dark: '#1e1338',
                darker: '#170e2c',
                surface: '#291c4a',
                mint: '#28d08a',
                mintHover: '#20b677',
                lavender: '#a598c7',
              },
              th: {
                bg: 'rgb(var(--th-bg-rgb) / <alpha-value>)',
                surface: 'rgb(var(--th-surface-rgb) / <alpha-value>)',
                'surface-alt': 'rgb(var(--th-surface-alt-rgb) / <alpha-value>)',
                ink: 'rgb(var(--th-ink-rgb) / <alpha-value>)',
                'ink-muted': 'rgb(var(--th-ink-muted-rgb) / <alpha-value>)',
                'ink-subtle': 'var(--th-ink-subtle)',
                'accent-ink': 'rgb(var(--th-accent-ink-rgb) / <alpha-value>)',
                border: 'var(--th-border)',
                'border-strong': 'var(--th-border-strong)',
                hover: 'var(--th-hover)',
                grid: 'var(--th-grid)',
              },
            },
          },
        },
      };
    </script>
    <style>
      :root {
        color-scheme: light;
        --th-bg: #f6f4fb;
        --th-bg-rgb: 246 244 251;
        --th-surface: #ffffff;
        --th-surface-rgb: 255 255 255;
        --th-surface-alt: #ede9f7;
        --th-surface-alt-rgb: 237 233 247;
        --th-ink: #1e1338;
        --th-ink-rgb: 30 19 56;
        --th-ink-muted: #5a4c7c;
        --th-ink-muted-rgb: 90 76 124;
        --th-ink-subtle: #6e618f;
        --th-accent-ink: #0c8554;
        --th-accent-ink-rgb: 12 133 84;
        --th-border: rgba(30, 19, 56, 0.12);
        --th-border-strong: rgba(30, 19, 56, 0.22);
        --th-hover: rgba(30, 19, 56, 0.05);
        --th-grid: rgba(30, 19, 56, 0.05);
      }
      .dark {
        color-scheme: dark;
        --th-bg: #1e1338;
        --th-bg-rgb: 30 19 56;
        --th-surface: #291c4a;
        --th-surface-rgb: 41 28 74;
        --th-surface-alt: #170e2c;
        --th-surface-alt-rgb: 23 14 44;
        --th-ink: #ffffff;
        --th-ink-rgb: 255 255 255;
        --th-ink-muted: #a598c7;
        --th-ink-muted-rgb: 165 152 199;
        --th-ink-subtle: rgba(255, 255, 255, 0.55);
        --th-accent-ink: #28d08a;
        --th-accent-ink-rgb: 40 208 138;
        --th-border: rgba(255, 255, 255, 0.1);
        --th-border-strong: rgba(255, 255, 255, 0.18);
        --th-hover: rgba(255, 255, 255, 0.06);
        --th-grid: rgba(255, 255, 255, 0.04);
      }
      html {
        background-color: var(--th-bg);
        color: var(--th-ink);
        font-family: "Open Sans", sans-serif;
      }
      body {
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
      }
      ::selection {
        background-color: #28d08a;
        color: #170e2c;
      }
      @keyframes uxFadeSlide {
        from {
          opacity: 0;
          transform: translateY(8px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      .ux-fade-slide {
        animation: uxFadeSlide 240ms cubic-bezier(0.22, 1, 0.36, 1) both;
      }
      [data-reveal] {
        transition: opacity 420ms cubic-bezier(0.22, 1, 0.36, 1), transform 420ms cubic-bezier(0.22, 1, 0.36, 1);
      }
      [data-reveal="pending"] {
        opacity: 0;
        transform: translateY(14px);
      }
      [data-reveal="visible"] {
        opacity: 1;
        transform: translateY(0);
      }
      .ux-card {
        transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), border-color 200ms ease, background-color 200ms ease, box-shadow 240ms ease;
      }
      .ux-card:hover {
        transform: translateY(-3px);
      }
      .ux-btn {
        transition: transform 160ms cubic-bezier(0.22, 1, 0.36, 1), background-color 180ms ease, border-color 180ms ease, color 180ms ease, box-shadow 200ms ease, opacity 180ms ease;
      }
      .ux-btn:active:not(:disabled) {
        transform: scale(0.98);
      }
      @media (prefers-reduced-motion: reduce) {
        html {
          scroll-behavior: auto !important;
        }
        .ux-fade-slide {
          animation: none !important;
        }
        [data-reveal] {
          opacity: 1 !important;
          transform: none !important;
          transition: none !important;
        }
        .ux-card,
        .ux-btn {
          transition: none !important;
          transform: none !important;
        }
      }
      @media print {
        body {
          background: #ffffff !important;
          color: #111827 !important;
        }
        header,
        footer,
        .no-print {
          display: none !important;
        }
        .print-surface {
          background: #ffffff !important;
          color: #111827 !important;
          border-color: #d1d5db !important;
          box-shadow: none !important;
        }
        .print-text-dark {
          color: #111827 !important;
        }
      }
    </style>
    <?php if ($loadKompakbimaLibs): ?>
      <?php
        $kpbMetaEv = function_exists('get_event_by_slug') ? get_event_by_slug('kompakbima', true) : null;
        $kpbRegOpen = is_array($kpbMetaEv) && (($kpbMetaEv['registrationStatus'] ?? '') === 'open');
        if (isset($repo) && is_object($repo) && method_exists($repo, 'getSettings')) {
            $kpbSettingsMeta = $repo->getSettings();
            $kpbRegOpen = $kpbRegOpen && !empty($kpbSettingsMeta['registrationOpen']);
        }
        $kpbPartnerLogoRaw = trim((string)($kpbMetaEv['partner']['logoUrl'] ?? ''));
        $kpbPortalMeta = [
            'whatsappGroupUrl' => $kpbRegOpen ? (string)($kpbMetaEv['registration']['whatsappGroupUrl'] ?? '') : '',
            'whatsappGroupLabel' => (string)($kpbMetaEv['registration']['whatsappGroupLabel'] ?? 'Grup WA Info KOMPAKBIMA'),
            'partnerName' => trim((string)($kpbMetaEv['partner']['name'] ?? '')),
            'hasPartnerLogo' => $kpbPartnerLogoRaw !== '',
            'partnerLogoProxyUrl' => $kpbPartnerLogoRaw !== '' ? asset_url('api/kompakbima/partner-logo') : '',
        ];
      ?>
      <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
      <script>
        window.KOMPAKBIMA_BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
        window.KOMPAKBIMA_PORTAL_META = <?= json_encode($kpbPortalMeta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
      </script>
      <script src="<?= e(asset_url('assets/js/kompakbima-utils.js')) ?>"></script>
    <?php endif; ?>
  </head>
  <body class="min-h-screen flex flex-col bg-th-bg text-th-ink font-body relative overflow-x-hidden">
    <!-- Subtle Vertical Editorial Grid Lines -->
    <div aria-hidden="true" class="fixed inset-0 pointer-events-none z-0 max-w-6xl mx-auto px-4 sm:px-8 flex justify-between">
      <div class="w-px h-full bg-th-grid"></div>
      <div class="w-px h-full bg-th-grid hidden sm:block"></div>
      <div class="w-px h-full bg-th-grid hidden md:block"></div>
      <div class="w-px h-full bg-th-grid"></div>
    </div>

    <?php if (!empty($site['announcementEnabled']) && !empty($site['announcementText']) && !str_starts_with($currentPath, '/ultraman')): ?>
      <div class="no-print relative z-40 bg-brand-mint text-brand-darker text-xs font-heading font-bold py-2 px-4 text-center">
        <?= e($site['announcementText']) ?>
      </div>
    <?php endif; ?>

    <?php if (!$hideNavbar): ?>
      <?php require __DIR__ . '/navbar.php'; ?>
    <?php endif; ?>

    <main class="relative z-10 flex-1">
