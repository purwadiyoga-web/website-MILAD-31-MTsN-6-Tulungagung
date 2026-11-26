<?php
declare(strict_types=1);

$currentPath = $currentPath ?? '/';
$isHome = $currentPath === '/';
$isKompakbima = str_starts_with($currentPath, '/kompakbima');
?>
<header class="relative z-30 max-w-6xl mx-auto px-4 sm:px-8 pt-5 pb-4">
  <div class="flex items-center justify-between gap-8">
    <a href="<?= e(app_url('/')) ?>" class="flex items-center gap-3 group whitespace-nowrap shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint rounded-lg" aria-label="Beranda MILAD Ke-31 MTsN 6 Tulungagung">
      <?= render_madrasah_logo_blob('w-11 h-11') ?>
      <span class="font-heading font-extrabold text-sm tracking-tight text-white">Milad Ke-31</span>
    </a>

    <nav class="hidden md:flex items-center gap-7 font-heading text-xs font-semibold tracking-wide">
      <a href="<?= e(app_url('/')) ?>" class="whitespace-nowrap shrink-0 py-1 border-b-2 transition-colors <?= $isHome ? 'text-brand-mint border-brand-mint' : 'text-white/80 border-transparent hover:text-white hover:border-white/30' ?>">
        Beranda
      </a>
      <a href="<?= e(app_url('/')) ?>#mata-lomba" class="whitespace-nowrap shrink-0 py-1 border-b-2 border-transparent text-white/80 hover:text-white hover:border-white/30 transition-colors">
        Mata Lomba
      </a>
      <a href="<?= e(app_url('/kompakbima')) ?>" class="whitespace-nowrap shrink-0 py-1 border-b-2 transition-colors <?= $isKompakbima ? 'text-brand-mint border-brand-mint' : 'text-white/80 border-transparent hover:text-white hover:border-white/30' ?>">
        KOMPAKBIMA
      </a>
      <a href="<?= e(app_url('/')) ?>#info-milad" class="whitespace-nowrap shrink-0 py-1 border-b-2 border-transparent text-white/80 hover:text-white hover:border-white/30 transition-colors">
        Tentang Milad
      </a>
      <a href="<?= e(app_url('/')) ?>#kontak" class="whitespace-nowrap shrink-0 py-1 border-b-2 border-transparent text-white/80 hover:text-white hover:border-white/30 transition-colors">
        Sekretariat
      </a>
    </nav>

    <div class="flex items-center gap-3 shrink-0">
      <a href="<?= e(app_url('/')) ?>#mata-lomba" class="hidden sm:inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs tracking-wide whitespace-nowrap shrink-0 transition-colors shadow-lg shadow-brand-mint/20">
        Daftar Lomba
      </a>
      <button id="mobile-menu-toggle" type="button" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg bg-brand-surface text-white hover:text-brand-mint transition-colors" aria-label="Buka menu navigasi" aria-expanded="false">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>

  <nav id="mobile-nav-drawer" aria-label="Navigasi seluler" class="hidden md:hidden mt-4 p-4 rounded-xl bg-brand-surface border border-white/10 flex flex-col gap-2">
    <a href="<?= e(app_url('/')) ?>" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5">Beranda</a>
    <a href="<?= e(app_url('/')) ?>#mata-lomba" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5">Mata Lomba</a>
    <a href="<?= e(app_url('/kompakbima')) ?>" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-brand-mint hover:bg-white/5">KOMPAKBIMA</a>
    <a href="<?= e(app_url('/')) ?>#info-milad" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5">Tentang Milad</a>
    <a href="<?= e(app_url('/')) ?>#kontak" class="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5">Sekretariat</a>
    <a href="<?= e(app_url('/')) ?>#mata-lomba" class="mt-2 inline-flex items-center justify-center px-5 py-3 rounded-full bg-brand-mint text-brand-darker font-heading font-bold text-xs tracking-wide">Daftar Lomba</a>
  </nav>
</header>
