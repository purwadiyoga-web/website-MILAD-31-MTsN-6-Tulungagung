<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$pageTitle = 'Halaman Tidak Ditemukan · ' . ($site['eventName'] ?? 'MILAD MTsN 6 Tulungagung');
require __DIR__ . '/../layouts/top.php';
?>
<div class="max-w-3xl mx-auto px-4 sm:px-8 py-24 text-center">
  <p class="font-heading text-xs font-bold tracking-[0.16em] uppercase text-th-accent-ink mb-3">Halaman Tidak Ditemukan</p>
  <h1 class="font-heading font-black text-3xl sm:text-5xl text-th-ink mb-4">Tautan Lomba Tidak Tersedia</h1>
  <p class="text-sm sm:text-base text-th-ink-muted leading-relaxed max-w-md mx-auto mb-8">
    Halaman yang Anda tuju tidak tersedia atau telah dipindahkan. Silakan kembali ke beranda untuk melihat rangkaian lomba <?= e($site['eventName']) ?>.
  </p>
  <a href="<?= e(app_url('/')) ?>" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-colors">
    <span>Kembali ke Beranda</span>
  </a>
</div>
<?php require __DIR__ . '/../layouts/bottom.php'; ?>
