<?php
declare(strict_types=1);

$site = get_site_config();
$pageTitle = $pageTitle ?? 'MILAD Ke-31 MTsN 6 Tulungagung';
$pageDescription = $pageDescription ?? 'Portal resmi rangkaian lomba dan informasi MILAD Ke-31 MTsN 6 Tulungagung: KOMPAKBIMA, Kaligrafi, Menyanyi Islami, Pidato Bahasa Inggris, dan Hadroh.';
$currentPath = $currentPath ?? '/';
$hideNavbar = $hideNavbar ?? false;
$loadKompakbimaLibs = $loadKompakbimaLibs ?? false;

$isHome = $currentPath === '/';
$isKompakbima = str_starts_with($currentPath, '/kompakbima');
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
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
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
            },
          },
        },
      };
    </script>
    <style>
      html {
        background-color: #1e1338;
        color: #ffffff;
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
      <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
      <script>
        window.KOMPAKBIMA_BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
      </script>
      <script src="<?= e(asset_url('assets/js/kompakbima-utils.js')) ?>"></script>
    <?php endif; ?>
  </head>
  <body class="min-h-screen flex flex-col bg-brand-dark text-white font-body relative overflow-x-hidden">
    <!-- Subtle Vertical Editorial Grid Lines -->
    <div aria-hidden="true" class="fixed inset-0 pointer-events-none z-0 max-w-6xl mx-auto px-4 sm:px-8 flex justify-between">
      <div class="w-px h-full bg-white/[0.04]"></div>
      <div class="w-px h-full bg-white/[0.04] hidden sm:block"></div>
      <div class="w-px h-full bg-white/[0.04] hidden md:block"></div>
      <div class="w-px h-full bg-white/[0.04]"></div>
    </div>

    <?php if (!$hideNavbar): ?>
      <?php require __DIR__ . '/navbar.php'; ?>
    <?php endif; ?>

    <main class="relative z-10 flex-1">
