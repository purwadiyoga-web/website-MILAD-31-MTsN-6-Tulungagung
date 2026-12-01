<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$currentPath = $currentPath ?? '/';
$isHome = $currentPath === '/';
$isKompakbima = str_starts_with($currentPath, '/kompakbima');
$navEvents = get_all_events(false);
?>
<header class="relative z-30 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-5 pb-3 sm:pb-4">
  <div class="flex items-center justify-between gap-2 lg:gap-3 xl:gap-5">
    <a href="<?= e(app_url('/')) ?>" class="flex items-center gap-2 sm:gap-2.5 group min-w-0 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint rounded-lg" aria-label="Beranda <?= e($site['eventName']) ?>">
      <?= render_madrasah_logo_blob('w-9 h-9 sm:w-10 sm:h-10 xl:w-11 xl:h-11 shrink-0') ?>
      <span class="font-heading font-extrabold text-xs xl:text-sm tracking-tight text-th-ink whitespace-nowrap"><?= e($site['editionLabel']) ?></span>
    </a>

    <nav aria-label="Navigasi utama" class="hidden lg:flex flex-nowrap items-center justify-center gap-x-2.5 xl:gap-x-4 font-heading text-[11px] xl:text-xs font-semibold tracking-wide min-w-0">
      <a href="<?= e(app_url('/')) ?>" class="whitespace-nowrap py-1 border-b-2 transition-colors <?= $isHome ? 'text-th-accent-ink border-brand-mint' : 'text-th-ink/80 border-transparent hover:text-th-ink hover:border-th-border-strong' ?>">
        Beranda
      </a>
      <?php foreach ($navEvents as $ev): ?>
        <?php
          $evActive = !empty($ev['isStandalonePortal'])
            ? $isKompakbima
            : ($currentPath === $ev['routePath']);
        ?>
        <a href="<?= e(app_url($ev['routePath'])) ?>" class="whitespace-nowrap py-1 border-b-2 transition-colors <?= $evActive ? 'text-th-accent-ink border-brand-mint' : 'text-th-ink/80 border-transparent hover:text-th-ink hover:border-th-border-strong' ?>">
          <?= e($ev['shortTitle']) ?>
        </a>
      <?php endforeach; ?>
      <a href="<?= e(app_url('/')) ?>#kontak" class="whitespace-nowrap py-1 border-b-2 border-transparent text-th-ink/80 hover:text-th-ink hover:border-th-border-strong transition-colors">
        Sekretariat
      </a>
    </nav>

    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
      <div role="group" aria-label="Pilih tema tampilan" class="hidden sm:inline-flex items-center p-0.5 rounded-full bg-th-surface border border-th-border shadow-sm dark:shadow-none shrink-0">
        <button type="button" data-theme-mode="auto" title="Mode Auto (Ikuti Perangkat)" aria-label="Mode Auto (Ikuti Perangkat)" aria-pressed="false" class="inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
          <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4"/></svg>
          <span class="hidden xl:inline">Auto</span>
        </button>
        <button type="button" data-theme-mode="light" title="Mode Terang (Light)" aria-label="Mode Terang (Light)" aria-pressed="false" class="inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
          <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/></svg>
        </button>
        <button type="button" data-theme-mode="dark" title="Mode Gelap (Dark)" aria-label="Mode Gelap (Dark)" aria-pressed="false" class="inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
          <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        </button>
      </div>

      <a href="<?= e(app_url('/')) ?>#mata-lomba" class="hidden sm:inline-flex items-center justify-center px-3.5 xl:px-5 py-2 xl:py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-[11px] xl:text-xs tracking-wide whitespace-nowrap shrink-0 transition-colors shadow-lg shadow-brand-mint/20">
        Daftar Lomba
      </a>
      <button id="mobile-menu-toggle" type="button" class="lg:hidden inline-flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 rounded-lg bg-th-surface border border-th-border text-th-ink hover:text-th-accent-ink transition-colors" aria-label="Buka menu navigasi" aria-expanded="false">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>

  <nav id="mobile-nav-drawer" aria-label="Navigasi seluler" class="hidden lg:hidden mt-3 p-4 rounded-2xl bg-th-surface border border-th-border shadow-xl dark:shadow-none">
    <div class="flex flex-col gap-1">
      <a href="<?= e(app_url('/')) ?>" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold hover:bg-th-hover <?= $isHome ? 'text-th-accent-ink bg-th-hover' : 'text-th-ink' ?>">Beranda</a>
      <p class="px-3 pt-2 pb-1 text-[11px] font-heading font-bold uppercase tracking-wider text-th-ink-muted">Cabang Lomba</p>
      <?php foreach ($navEvents as $ev): ?>
        <?php
          $evActive = !empty($ev['isStandalonePortal'])
            ? $isKompakbima
            : ($currentPath === $ev['routePath']);
        ?>
        <a href="<?= e(app_url($ev['routePath'])) ?>" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold hover:bg-th-hover <?= $evActive ? 'text-th-accent-ink bg-th-hover' : 'text-th-ink' ?>">
          <?= e($ev['shortTitle']) ?>
        </a>
      <?php endforeach; ?>
      <div class="my-1.5 border-t border-th-border"></div>
      <a href="<?= e(app_url('/')) ?>#info-milad" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-th-ink hover:bg-th-hover">Tentang Milad</a>
      <a href="<?= e(app_url('/')) ?>#kontak" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-th-ink hover:bg-th-hover">Sekretariat</a>
      <div class="mt-2 pt-3 border-t border-th-border flex flex-wrap items-center justify-between gap-2 px-1">
        <span class="text-xs font-heading font-bold text-th-ink-muted">Tema Tampilan</span>
        <div role="group" aria-label="Pilih tema tampilan seluler" class="inline-flex items-center p-0.5 rounded-full bg-th-surface-alt border border-th-border shrink-0">
          <button type="button" data-theme-mode="auto" title="Mode Auto (Ikuti Perangkat)" aria-pressed="false" class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4"/></svg>
            <span>Auto</span>
          </button>
          <button type="button" data-theme-mode="light" title="Mode Terang (Light)" aria-pressed="false" class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/></svg>
            <span>Light</span>
          </button>
          <button type="button" data-theme-mode="dark" title="Mode Gelap (Dark)" aria-pressed="false" class="inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            <span>Dark</span>
          </button>
        </div>
      </div>
      <a href="<?= e(app_url('/')) ?>#mata-lomba" class="mt-2.5 inline-flex items-center justify-center px-5 py-3 rounded-full bg-brand-mint text-brand-darker font-heading font-bold text-xs tracking-wide">Daftar Lomba</a>
    </div>
  </nav>
</header>
