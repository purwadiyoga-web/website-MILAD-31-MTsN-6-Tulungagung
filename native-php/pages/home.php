<?php
declare(strict_types=1);

$site = get_site_config();
$events = get_all_events();
$topRowEvents = array_slice($events, 0, 3);
$bottomRowEvents = array_slice($events, 3);

$pageTitle = 'MILAD Ke-31 MTsN 6 Tulungagung';
$hideNavbar = true;
require __DIR__ . '/../templates/layout_top.php';
?>

<div class="relative z-10 w-full overflow-hidden">
  <!-- Layered Deep Violet Atmospheric Backdrop & Mint Smoke Glow -->
  <div class="absolute inset-0 z-0 pointer-events-none" aria-hidden="true">
    <div
      class="w-full h-full opacity-20"
      style="background-image: radial-gradient(circle at 20% 25%, rgba(165, 152, 199, 0.18) 0%, transparent 45%), radial-gradient(circle at 80% 30%, rgba(40, 208, 138, 0.14) 0%, transparent 40%);"
    ></div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#1e1338]/85 via-[#241644]/90 to-[#1e1338]"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/3 w-[280px] sm:w-[460px] h-[220px] sm:h-[320px] bg-brand-mint/25 rounded-full blur-[85px] sm:blur-[110px]"></div>
  </div>

  <?php require __DIR__ . '/../templates/navbar.php'; ?>

  <section id="beranda" class="relative z-20 max-w-4xl mx-auto px-4 sm:px-8 pt-10 pb-20 sm:pt-16 sm:pb-28 text-center flex flex-col items-center">
    <div class="mb-4 text-white/85">
      <?= render_madrasah_dome_icon('w-12 h-9 mx-auto') ?>
    </div>

    <p class="font-heading text-xs font-bold tracking-[0.18em] text-white/90 mb-4">
      <?= e($site['editionLabel']) ?> · <?= e($site['city']) ?> · <?= e($site['year']) ?>
    </p>

    <h1 class="font-heading font-black text-4xl sm:text-6xl md:text-[64px] text-white uppercase leading-[1.06] tracking-[-0.02em] mb-8 drop-shadow-sm max-w-3xl">
      MILAD KE-31<br />MTsN 6<br />TULUNGAGUNG.
    </h1>

    <p class="text-sm sm:text-base text-brand-lavender max-w-xl leading-relaxed mb-8">
      Temukan petunjuk teknis (Juknis), brosur resmi, jadwal pelaksanaan, dan tautan pendaftaran untuk setiap cabang lomba MILAD Ke-31.
    </p>

    <a href="#mata-lomba" class="inline-flex items-center justify-center px-8 py-3.5 sm:px-10 sm:py-4 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-[0.12em] uppercase transition-all duration-200 shadow-xl shadow-brand-mint/20 hover:-translate-y-0.5">
      Rangkaian Lomba
    </a>

    <a href="#mata-lomba" aria-label="Gulir ke daftar mata lomba" class="mt-12 sm:mt-16 inline-flex items-center justify-center w-6 h-10 rounded-full border border-white/40 hover:border-brand-mint transition-colors">
      <span class="w-1 h-2 rounded-full bg-white animate-bounce"></span>
    </a>
  </section>
</div>

<section id="mata-lomba" class="relative z-10 max-w-5xl mx-auto px-4 sm:px-8 py-14 sm:py-20">
  <div class="text-center max-w-2xl mx-auto mb-14">
    <p class="font-heading text-xs font-bold tracking-[0.16em] uppercase text-brand-mint mb-2">
      Cabang Kompetisi
    </p>
    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-white tracking-tight">
      Pilih Mata Lomba MILAD Ke-31
    </h2>
  </div>

  <!-- Row 1: 3 Columns -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-12 sm:gap-10">
    <?php foreach ($topRowEvents as $ev): ?>
      <?php $isComingSoon = $ev['status'] === 'coming-soon'; ?>
      <a href="<?= e(app_url($ev['routePath'])) ?>" class="flex flex-col items-center text-center group rounded-2xl p-4 -m-2 transition-colors hover:bg-white/[0.025]">
        <div class="w-20 h-20 mb-5 flex items-center justify-center text-white group-hover:text-brand-mint transition-colors duration-200">
          <?= render_event_icon($ev['iconKey'], 'w-16 h-16') ?>
        </div>
        <p class="text-xs text-brand-mint/90 font-heading font-semibold tracking-wide mb-1.5">
          <?= $isComingSoon ? 'Segera Hadir · Portal Khusus' : e($ev['level'] . ' · ' . $ev['format']) ?>
        </p>
        <h2 class="font-heading font-bold text-lg text-white mb-2.5 tracking-tight group-hover:text-brand-mint transition-colors">
          <?= e($ev['title']) ?>
        </h2>
        <p class="text-[13px] text-brand-lavender leading-[1.75] max-w-[280px] mb-5">
          <?= e($ev['summary']) ?>
        </p>
        <div class="mt-auto inline-flex items-center gap-2.5 text-xs font-heading font-bold tracking-wide text-white/85 group-hover:text-brand-mint transition-colors">
          <span><?= $isComingSoon ? 'Info Portal KOMPAKBIMA' : 'Juknis, Brosur & Daftar' ?></span>
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-brand-surface text-white/90 group-hover:bg-brand-mint group-hover:text-brand-darker transition-colors duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
          </span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Row 2 -->
  <?php if (count($bottomRowEvents) > 0): ?>
    <div class="grid grid-cols-1 <?= count($bottomRowEvents) === 2 ? 'md:grid-cols-2 max-w-3xl' : 'md:grid-cols-3 max-w-5xl' ?> gap-12 sm:gap-10 mx-auto mt-14 sm:mt-16">
      <?php foreach ($bottomRowEvents as $ev): ?>
        <?php $isComingSoon = $ev['status'] === 'coming-soon'; ?>
        <a href="<?= e(app_url($ev['routePath'])) ?>" class="flex flex-col items-center text-center group rounded-2xl p-4 -m-2 transition-colors hover:bg-white/[0.025]">
          <div class="w-20 h-20 mb-5 flex items-center justify-center text-white group-hover:text-brand-mint transition-colors duration-200">
            <?= render_event_icon($ev['iconKey'], 'w-16 h-16') ?>
          </div>
          <p class="text-xs text-brand-mint/90 font-heading font-semibold tracking-wide mb-1.5">
            <?= $isComingSoon ? 'Segera Hadir · Portal Khusus' : e($ev['level'] . ' · ' . $ev['format']) ?>
          </p>
          <h2 class="font-heading font-bold text-lg text-white mb-2.5 tracking-tight group-hover:text-brand-mint transition-colors">
            <?= e($ev['title']) ?>
          </h2>
          <p class="text-[13px] text-brand-lavender leading-[1.75] max-w-[280px] mb-5">
            <?= e($ev['summary']) ?>
          </p>
          <div class="mt-auto inline-flex items-center gap-2.5 text-xs font-heading font-bold tracking-wide text-white/85 group-hover:text-brand-mint transition-colors">
            <span><?= $isComingSoon ? 'Info Portal KOMPAKBIMA' : 'Juknis, Brosur & Daftar' ?></span>
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-brand-surface text-white/90 group-hover:bg-brand-mint group-hover:text-brand-darker transition-colors duration-200">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Thin Horizontal Divider -->
<div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-8">
  <div class="w-full h-px bg-white/[0.07]"></div>
</div>

<section id="info-milad" class="relative z-10 max-w-5xl mx-auto px-4 sm:px-8 py-16 sm:py-24">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-stretch">
    <div class="lg:col-span-5 flex flex-col justify-center text-left">
      <p class="font-heading text-xs font-bold tracking-[0.14em] text-white/80 uppercase mb-3">
        <?= e($site['eventName']) ?>
      </p>
      <h3 class="font-heading font-extrabold text-2xl sm:text-[28px] text-brand-mint uppercase leading-[1.2] tracking-tight mb-5">
        Ajang Kreativitas, Sportivitas dan Syiar Pelajar Berprestasi.
      </h3>
      <p class="text-sm text-brand-lavender leading-[1.8] mb-6">
        Seluruh cabang lomba seni, bahasa, dan keagamaan kini telah memiliki halaman informasi masing-masing lengkap dengan petunjuk teknis (Juknis), brosur resmi, serta tautan pendaftaran Google Form. Khusus KOMPAKBIMA telah dibuka melalui portal pendaftaran Mandiri dan Kolektif (.xlsx).
      </p>

      <div class="flex flex-wrap items-center gap-4">
        <a href="<?= e(app_url('/event/kaligrafi')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-white hover:text-brand-mint transition-colors">
          <span>Lihat Juknis Lomba</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
        <span class="text-white/20" aria-hidden="true">/</span>
        <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-brand-lavender hover:text-brand-mint transition-colors">
          <span>Buka Portal KOMPAKBIMA</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
      </div>
    </div>

    <div class="lg:col-span-7">
      <div class="relative h-full min-h-[280px] sm:min-h-[340px] w-full overflow-hidden rounded-2xl bg-[#3c2473] border border-white/10 shadow-2xl flex flex-col justify-between p-6 sm:p-8">
        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-tr from-[#281854] via-[#5b2c86] to-[#93469b] opacity-90"></div>
        <svg aria-hidden="true" viewBox="0 0 600 380" class="absolute inset-0 w-full h-full object-cover opacity-20 text-white" fill="none" stroke="currentColor" stroke-width="1.2">
          <path d="M80 380V190C80 120 140 70 210 70C280 70 340 120 340 190V380" />
          <path d="M260 380V210C260 140 320 90 390 90C460 90 520 140 520 210V380" />
          <circle cx="300" cy="190" r="110" stroke-dasharray="6 6" />
          <circle cx="300" cy="190" r="155" stroke-dasharray="3 8" />
          <path d="M0 330H600" />
        </svg>

        <div class="relative z-10 flex items-start justify-between gap-4">
          <div>
            <p class="font-heading font-bold text-xs tracking-[0.16em] uppercase text-brand-mint">
              Edisi <?= e($site['year']) ?>
            </p>
            <p class="font-heading font-extrabold text-xl sm:text-2xl text-white mt-1">
              31 Tahun Menginspirasi
            </p>
          </div>
          <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-brand-mint text-brand-darker flex flex-col items-center justify-center shadow-xl shadow-black/30 shrink-0">
            <span class="font-heading font-black text-xl sm:text-2xl leading-none tabular-nums">31</span>
            <span class="font-heading font-bold text-[10px] tracking-widest uppercase mt-0.5">THN</span>
          </div>
        </div>

        <div class="relative z-10 pt-8 mt-8 border-t border-white/15 grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <p class="font-heading font-extrabold text-lg text-white tabular-nums">5 Cabang</p>
            <p class="text-xs text-white/80 mt-0.5">Akademik, Seni, Vokal &amp; Pidato</p>
          </div>
          <div>
            <p class="font-heading font-extrabold text-lg text-brand-mint tabular-nums">KOMPAKBIMA</p>
            <p class="text-xs text-white/80 mt-0.5">Portal Mandiri &amp; Kolektif (.xlsx)</p>
          </div>
          <div>
            <p class="font-heading font-extrabold text-lg text-white">SD / MI</p>
            <p class="text-xs text-white/80 mt-0.5">Terbuka Pelajar Negeri &amp; Swasta</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../templates/layout_bottom.php'; ?>
