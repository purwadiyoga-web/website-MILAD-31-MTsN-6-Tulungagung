<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$events = $events ?? get_all_events(false);
$topRowEvents = $topRowEvents ?? array_slice($events, 0, 3);
$bottomRowEvents = $bottomRowEvents ?? array_slice($events, 3);
$totalEvents = count($events);
$miladNum = (int)($site['miladNumber'] ?? 31);
$heroHeadlineHtml = nl2br(e((string)($site['heroHeadline'] ?? "MILAD KE-{$miladNum}\nMTsN 6\nTULUNGAGUNG.")));

require __DIR__ . '/../layouts/top.php';
?>

<div class="relative z-10 w-full overflow-hidden">
  <!-- Layered Atmospheric Backdrop & Mint Glow -->
  <div class="absolute inset-0 z-0 pointer-events-none" aria-hidden="true">
    <div
      class="w-full h-full opacity-20"
      style="background-image: radial-gradient(circle at 20% 25%, rgba(165, 152, 199, 0.25) 0%, transparent 45%), radial-gradient(circle at 80% 30%, rgba(40, 208, 138, 0.16) 0%, transparent 40%);"
    ></div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#f6f4fb]/85 via-[#ece6fa]/90 to-[#f6f4fb] dark:from-[#1e1338]/85 dark:via-[#241644]/90 dark:to-[#1e1338]"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/3 w-[280px] sm:w-[460px] h-[220px] sm:h-[320px] bg-brand-mint/20 dark:bg-brand-mint/25 rounded-full blur-[85px] sm:blur-[110px]"></div>
  </div>
  <canvas id="hero-neural-canvas" class="absolute inset-0 w-full h-full pointer-events-auto z-0 opacity-40 dark:opacity-60"></canvas>

  <?php require __DIR__ . '/../layouts/navbar.php'; ?>

  <section id="beranda" class="relative z-20 max-w-4xl mx-auto px-4 sm:px-8 pt-8 pb-16 sm:pt-14 sm:pb-24 text-center flex flex-col items-center">
    <div class="mb-5" data-reveal="pending" data-reveal-delay="0">
      <?= render_madrasah_logo_blob('w-20 h-20 sm:w-28 sm:h-28 mx-auto ring-brand-mint/60 shadow-2xl shadow-brand-mint/20') ?>
    </div>

    <p class="font-heading text-[11px] sm:text-xs font-bold tracking-[0.16em] text-th-ink/90 mb-3.5" data-reveal="pending" data-reveal-delay="50">
      <?= e($site['editionLabel']) ?> · <?= e($site['city']) ?> · <?= e($site['year']) ?>
    </p>

    <h1 class="font-heading font-black text-[28px] sm:text-5xl md:text-[62px] text-th-ink uppercase leading-[1.08] tracking-[-0.02em] mb-6 sm:mb-7 drop-shadow-sm max-w-3xl break-words" data-reveal="pending" data-reveal-delay="90">
      <?= $heroHeadlineHtml ?>
    </h1>

    <p class="text-sm sm:text-base text-th-ink-muted max-w-xl leading-relaxed mb-8" data-reveal="pending" data-reveal-delay="130">
      <?= e($site['heroSubtitle']) ?>
    </p>

    <div class="w-full sm:w-auto flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-center gap-3" data-reveal="pending" data-reveal-delay="170">
      <a href="#mata-lomba" class="ux-btn w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 sm:px-9 sm:py-4 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-[0.12em] uppercase shadow-xl shadow-brand-mint/20 hover:-translate-y-0.5 whitespace-nowrap">
        Rangkaian Lomba
      </a>
      <button type="button" data-open-juknis-popup class="ux-btn w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 sm:px-7 sm:py-4 rounded-full bg-th-surface hover:bg-th-hover border border-th-border-strong text-th-ink font-heading font-extrabold text-xs tracking-[0.08em] uppercase whitespace-nowrap">
        <svg class="w-4 h-4 text-th-accent-ink shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
        <span>Download Juknis (PDF)</span>
      </button>
      <?php if (!empty($site['whatsappGroupEnabled']) && !empty($site['whatsappGroupUrl'])): ?>
        <a href="<?= e($site['whatsappGroupUrl']) ?>" target="_blank" rel="noopener noreferrer" class="ux-btn w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 sm:px-7 sm:py-4 rounded-full bg-th-surface hover:bg-th-hover border border-brand-mint/45 text-th-accent-ink font-heading font-extrabold text-xs tracking-[0.08em] uppercase whitespace-nowrap">
          <span>Grup WA Resmi</span>
        </a>
      <?php endif; ?>
    </div>

    <a href="#mata-lomba" aria-label="Gulir ke daftar mata lomba" class="mt-10 sm:mt-14 inline-flex items-center justify-center w-6 h-10 rounded-full border border-th-border-strong hover:border-brand-mint transition-colors">
      <span class="w-1 h-2 rounded-full bg-th-ink animate-bounce"></span>
    </a>
  </section>
</div>

<section id="mata-lomba" class="relative z-10 max-w-5xl mx-auto px-4 sm:px-8 py-12 sm:py-20">
  <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
    <p class="font-heading text-xs font-bold tracking-[0.16em] uppercase text-th-accent-ink mb-2">
      Cabang Kompetisi
    </p>
    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-th-ink tracking-tight">
      Pilih Mata Lomba <?= e($site['editionLabel']) ?>
    </h2>
  </div>

  <!-- Row 1: 3 Columns -->
  <?php
    $topRowHasPartner = false;
    foreach ($topRowEvents as $_ev) {
        if (trim((string)($_ev['partner']['logoUrl'] ?? '')) !== '') {
            $topRowHasPartner = true;
            break;
        }
    }
  ?>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 items-stretch">
    <?php foreach ($topRowEvents as $rowIdx => $ev): ?>
      <?php
        $regMeta = get_registration_status_meta($ev);
        $execMeta = get_execution_status_meta($ev);
        $pName = trim((string)($ev['partner']['name'] ?? ''));
        $pLogoRaw = trim((string)($ev['partner']['logoUrl'] ?? ''));
        $pLogoUrl = $pLogoRaw !== '' ? resolve_media_url($pLogoRaw) : '';
      ?>
      <div data-reveal="pending" data-reveal-delay="<?= (int)($rowIdx * 55) ?>" class="ux-card flex flex-col justify-between h-full group rounded-2xl p-6 bg-th-surface/80 dark:bg-th-surface/55 border border-th-border hover:border-brand-mint/50 shadow-sm dark:shadow-none hover:shadow-lg hover:shadow-brand-mint/10 hover:bg-th-surface">
        <a href="<?= e(app_url($ev['routePath'])) ?>" class="grid <?= $topRowHasPartner ? 'grid-rows-[auto_minmax(2.25rem,auto)_minmax(3.8rem,auto)_auto_auto_1fr]' : 'grid-rows-[auto_minmax(2.25rem,auto)_minmax(3.8rem,auto)_auto_1fr]' ?> items-center text-center w-full flex-1 pb-4">
          <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 flex items-center justify-center text-th-ink group-hover:text-th-accent-ink transition-colors duration-200">
            <?= render_event_icon($ev['iconKey'], 'w-14 h-14 sm:w-16 sm:h-16') ?>
          </div>
          <div class="flex items-center justify-center mb-1.5 w-full">
            <p class="text-xs text-th-accent-ink font-heading font-semibold tracking-wide leading-snug">
              <?= e($ev['level'] . ' · ' . $ev['format']) ?>
            </p>
          </div>
          <div class="flex items-center justify-center mb-2.5 w-full px-1">
            <h2 class="font-heading font-bold text-lg text-th-ink tracking-tight group-hover:text-th-accent-ink transition-colors line-clamp-2 leading-snug">
              <?= e($ev['title']) ?>
            </h2>
          </div>
          <?php if ($topRowHasPartner): ?>
            <?php if ($pLogoUrl !== ''): ?>
              <div class="h-[52px] mb-2.5 flex items-center justify-center w-full">
                <span class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-xl bg-white border border-th-border shadow-sm">
                  <img src="<?= e($pLogoUrl) ?>" alt="<?= e($pName !== '' ? $pName : 'Logo Rekanan') ?>" class="h-8 sm:h-9 w-auto max-w-[175px] object-contain" loading="lazy" />
                </span>
              </div>
            <?php else: ?>
              <div class="hidden md:flex md:h-[52px] md:mb-2.5 w-full" aria-hidden="true"></div>
            <?php endif; ?>
          <?php endif; ?>
          <div class="min-h-[1.75rem] flex flex-wrap items-center justify-center gap-1.5 mb-3">
            <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-heading font-bold <?= e($regMeta['badgeClass']) ?>">
              <?= e($regMeta['label']) ?>
            </span>
            <?php if (($execMeta['code'] ?? 'upcoming') !== 'upcoming'): ?>
              <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-heading font-bold <?= e($execMeta['badgeClass']) ?>">
                <?= e($execMeta['label']) ?>
              </span>
            <?php endif; ?>
          </div>
          <p class="self-start text-[13px] text-th-ink-muted leading-[1.7] max-w-[290px] mx-auto w-full">
            <?= e($ev['summary']) ?>
          </p>
        </a>
        <div class="pt-3 border-t border-th-border/40 text-center shrink-0">
          <a href="<?= e(app_url($ev['routePath'])) ?>" class="inline-flex items-center justify-center gap-2.5 text-xs font-heading font-bold tracking-wide text-th-ink/85 hover:text-th-accent-ink transition-colors">
            <span><?= !empty($ev['isStandalonePortal']) ? 'Buka Portal KOMPAKBIMA' : 'Juknis, Brosur & Daftar' ?></span>
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-th-surface-alt border border-th-border text-th-ink/90 group-hover:bg-brand-mint group-hover:border-brand-mint group-hover:text-brand-darker transition-colors duration-200">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Row 2+ -->
  <?php if (count($bottomRowEvents) > 0): ?>
    <?php
      $bottomRowHasPartner = false;
      foreach ($bottomRowEvents as $_ev) {
          if (trim((string)($_ev['partner']['logoUrl'] ?? '')) !== '') {
              $bottomRowHasPartner = true;
              break;
          }
      }
    ?>
    <div class="grid grid-cols-1 <?= count($bottomRowEvents) === 2 ? 'md:grid-cols-2 max-w-3xl' : 'md:grid-cols-3 max-w-5xl' ?> gap-5 sm:gap-6 mx-auto mt-5 sm:mt-6 items-stretch">
      <?php foreach ($bottomRowEvents as $rowIdx => $ev): ?>
        <?php
          $regMeta = get_registration_status_meta($ev);
          $execMeta = get_execution_status_meta($ev);
          $pName = trim((string)($ev['partner']['name'] ?? ''));
          $pLogoRaw = trim((string)($ev['partner']['logoUrl'] ?? ''));
          $pLogoUrl = $pLogoRaw !== '' ? resolve_media_url($pLogoRaw) : '';
        ?>
        <div data-reveal="pending" data-reveal-delay="<?= (int)($rowIdx * 55) ?>" class="ux-card flex flex-col justify-between h-full group rounded-2xl p-6 bg-th-surface/80 dark:bg-th-surface/55 border border-th-border hover:border-brand-mint/50 shadow-sm dark:shadow-none hover:shadow-lg hover:shadow-brand-mint/10 hover:bg-th-surface">
          <a href="<?= e(app_url($ev['routePath'])) ?>" class="grid <?= $bottomRowHasPartner ? 'grid-rows-[auto_minmax(2.25rem,auto)_minmax(3.8rem,auto)_auto_auto_1fr]' : 'grid-rows-[auto_minmax(2.25rem,auto)_minmax(3.8rem,auto)_auto_1fr]' ?> items-center text-center w-full flex-1 pb-4">
            <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 flex items-center justify-center text-th-ink group-hover:text-th-accent-ink transition-colors duration-200">
              <?= render_event_icon($ev['iconKey'], 'w-14 h-14 sm:w-16 sm:h-16') ?>
            </div>
            <div class="flex items-center justify-center mb-1.5 w-full">
              <p class="text-xs text-th-accent-ink font-heading font-semibold tracking-wide leading-snug">
                <?= e($ev['level'] . ' · ' . $ev['format']) ?>
              </p>
            </div>
            <div class="flex items-center justify-center mb-2.5 w-full px-1">
              <h2 class="font-heading font-bold text-lg text-th-ink tracking-tight group-hover:text-th-accent-ink transition-colors line-clamp-2 leading-snug">
                <?= e($ev['title']) ?>
              </h2>
            </div>
            <?php if ($bottomRowHasPartner): ?>
              <?php if ($pLogoUrl !== ''): ?>
                <div class="h-[52px] mb-2.5 flex items-center justify-center w-full">
                  <span class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-xl bg-white border border-th-border shadow-sm">
                    <img src="<?= e($pLogoUrl) ?>" alt="<?= e($pName !== '' ? $pName : 'Logo Rekanan') ?>" class="h-8 sm:h-9 w-auto max-w-[175px] object-contain" loading="lazy" />
                  </span>
                </div>
              <?php else: ?>
                <div class="hidden md:flex md:h-[52px] md:mb-2.5 w-full" aria-hidden="true"></div>
              <?php endif; ?>
            <?php endif; ?>
            <div class="min-h-[1.75rem] flex flex-wrap items-center justify-center gap-1.5 mb-3">
              <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-heading font-bold <?= e($regMeta['badgeClass']) ?>">
                <?= e($regMeta['label']) ?>
              </span>
              <?php if (($execMeta['code'] ?? 'upcoming') !== 'upcoming'): ?>
                <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-heading font-bold <?= e($execMeta['badgeClass']) ?>">
                  <?= e($execMeta['label']) ?>
                </span>
              <?php endif; ?>
            </div>
            <p class="self-start text-[13px] text-th-ink-muted leading-[1.7] max-w-[290px] mx-auto w-full">
              <?= e($ev['summary']) ?>
            </p>
          </a>
          <div class="pt-3 border-t border-th-border/40 text-center shrink-0">
            <a href="<?= e(app_url($ev['routePath'])) ?>" class="inline-flex items-center justify-center gap-2.5 text-xs font-heading font-bold tracking-wide text-th-ink/85 hover:text-th-accent-ink transition-colors">
              <span><?= !empty($ev['isStandalonePortal']) ? 'Buka Portal KOMPAKBIMA' : 'Juknis, Brosur & Daftar' ?></span>
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-th-surface-alt border border-th-border text-th-ink/90 group-hover:bg-brand-mint group-hover:border-brand-mint group-hover:text-brand-darker transition-colors duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
              </span>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Thin Horizontal Divider -->
<div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-8">
  <div class="w-full h-px bg-th-border"></div>
</div>

<section id="info-milad" class="relative z-10 max-w-5xl mx-auto px-4 sm:px-8 py-12 sm:py-20">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">
    <div class="lg:col-span-5 flex flex-col justify-center text-left min-w-0" data-reveal="pending" data-reveal-delay="0">
      <p class="font-heading text-xs font-bold tracking-[0.14em] text-th-ink/80 uppercase mb-3">
        <?= e($site['eventName']) ?>
      </p>
      <h3 class="font-heading font-extrabold text-2xl sm:text-[28px] text-th-accent-ink uppercase leading-[1.2] tracking-tight mb-5">
        Ajang Kreativitas, Sportivitas dan Syiar Pelajar Berprestasi.
      </h3>
      <p class="text-sm text-th-ink-muted leading-[1.8] mb-6">
        Seluruh cabang lomba seni, bahasa, dan keagamaan kini telah memiliki halaman informasi masing-masing lengkap dengan petunjuk teknis (Juknis), brosur resmi, serta tautan pendaftaran Google Form. Khusus KOMPAKBIMA telah dibuka melalui portal pendaftaran Mandiri dan Kolektif (.xlsx).
      </p>

      <div class="flex flex-wrap items-center gap-3 sm:gap-4">
        <a href="#mata-lomba" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink hover:text-th-accent-ink transition-colors">
          <span>Lihat Semua Lomba</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
        <span class="text-th-ink-subtle" aria-hidden="true">/</span>
        <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink-muted hover:text-th-accent-ink transition-colors">
          <span>Buka Portal KOMPAKBIMA</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
      </div>
    </div>

    <div class="lg:col-span-7 min-w-0" data-reveal="pending" data-reveal-delay="80">
      <div class="relative h-full min-h-[280px] sm:min-h-[360px] w-full overflow-hidden rounded-2xl bg-[#3c2473] border border-white/10 shadow-2xl flex flex-col justify-between p-5 sm:p-8">
        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-tr from-[#281854] via-[#5b2c86] to-[#93469b] opacity-90"></div>
        <svg aria-hidden="true" viewBox="0 0 600 380" class="absolute inset-0 w-full h-full object-cover opacity-20 text-white" fill="none" stroke="currentColor" stroke-width="1.2">
          <path d="M80 380V190C80 120 140 70 210 70C280 70 340 120 340 190V380" />
          <path d="M260 380V210C260 140 320 90 390 90C460 90 520 140 520 210V380" />
          <circle cx="300" cy="190" r="110" stroke-dasharray="6 6" />
          <circle cx="300" cy="190" r="155" stroke-dasharray="3 8" />
          <path d="M0 330H600" />
        </svg>

        <div class="relative z-10 flex items-center justify-between gap-3">
          <div class="min-w-0">
            <p class="font-heading font-bold text-xs tracking-[0.16em] uppercase text-brand-mint">
              Edisi <?= e($site['year']) ?>
            </p>
            <p class="font-heading font-extrabold text-lg sm:text-2xl text-white mt-1">
              <?= $miladNum ?> Tahun Menginspirasi
            </p>
          </div>
          <?= render_madrasah_logo_blob('w-14 h-14 sm:w-20 sm:h-20 ring-brand-mint/60 shadow-xl shadow-black/40 shrink-0') ?>
        </div>

        <div class="relative z-10 pt-5 mt-5 border-t border-white/15">
          <p class="font-heading font-bold text-[11px] tracking-[0.14em] uppercase text-brand-mint mb-3">
            <?= $totalEvents ?> Cabang Lomba <?= e(strtoupper((string)$site['editionLabel'])) ?>
          </p>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5">
            <?php foreach ($events as $idx => $ev): ?>
              <?php $isOddLast = ($idx === $totalEvents - 1) && ($totalEvents % 2 === 1); ?>
              <a href="<?= e(app_url($ev['routePath'])) ?>" class="group flex items-center justify-between gap-3 pb-2 border-b border-white/10 hover:border-brand-mint/60 transition-colors <?= $isOddLast ? 'sm:col-span-2' : '' ?>">
                <div class="min-w-0">
                  <p class="font-heading font-bold text-sm text-white group-hover:text-brand-mint transition-colors truncate">
                    <span class="font-mono tabular-nums text-[11px] text-brand-mint/90 mr-2"><?= e(str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)) ?>.</span><?= e($ev['shortTitle']) ?>
                  </p>
                  <p class="text-[11px] text-white/75 truncate mt-0.5">
                    <?= e($ev['category'] . ' · ' . $ev['format']) ?>
                  </p>
                </div>
                <svg class="w-3.5 h-3.5 text-white/55 group-hover:text-brand-mint group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
              </a>
            <?php endforeach; ?>
          </div>

          <div class="pt-4 mt-3 border-t border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-white/80 tabular-nums">
            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
              <span class="font-semibold text-white">SD / MI Negeri &amp; Swasta</span>
              <span class="text-white/30" aria-hidden="true">·</span>
              <span>Juknis, Brosur &amp; Pendaftaran Online</span>
            </div>
            <button type="button" data-open-juknis-popup class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs transition-colors whitespace-nowrap shrink-0 shadow-md shadow-black/25">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3"/></svg>
              <span>Download Juknis (PDF)</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../layouts/bottom.php'; ?>

<script>
  (function () {
    var canvas = document.getElementById('hero-neural-canvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    if (!ctx) return;

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var width = 0, height = 0;
    var particles = [];
    var numParticles = 38;
    var mouse = { x: -1000, y: -1000, active: false };
    var animId = null;
    var isVisible = true;

    function resize() {
      var rect = canvas.getBoundingClientRect();
      width = canvas.width = rect.width * window.devicePixelRatio;
      height = canvas.height = rect.height * window.devicePixelRatio;
      ctx.scale(window.devicePixelRatio, window.devicePixelRatio);
    }

    function initParticles() {
      particles = [];
      var w = canvas.width / window.devicePixelRatio;
      var h = canvas.height / window.devicePixelRatio;
      for (var i = 0; i < numParticles; i++) {
        particles.push({
          x: Math.random() * w,
          y: Math.random() * h,
          vx: (Math.random() - 0.5) * 0.5,
          vy: (Math.random() - 0.5) * 0.5,
          radius: Math.random() * 2 + 1.2,
          baseAlpha: Math.random() * 0.4 + 0.25
        });
      }
    }

    function render() {
      if (!isVisible) return;
      var w = canvas.width / window.devicePixelRatio;
      var h = canvas.height / window.devicePixelRatio;
      ctx.clearRect(0, 0, w, h);

      var isDark = document.documentElement.classList.contains('dark');
      var nodeColor = isDark ? '40, 208, 138' : '12, 133, 84';
      var lineColor = isDark ? '165, 152, 199' : '90, 76, 124';

      for (var i = 0; i < particles.length; i++) {
        var p = particles[i];
        if (!reduceMotion) {
          p.x += p.vx;
          p.y += p.vy;
          if (p.x < 0 || p.x > w) p.vx *= -1;
          if (p.y < 0 || p.y > h) p.vy *= -1;

          if (mouse.active) {
            var dx = mouse.x - p.x;
            var dy = mouse.y - p.y;
            var dist = Math.sqrt(dx * dx + dy * dy);
            if (dist < 130) {
              var force = (130 - dist) / 130;
              p.x += (dx / dist) * force * 1.1;
              p.y += (dy / dist) * force * 1.1;
            }
          }
        }

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(' + nodeColor + ',' + p.baseAlpha + ')';
        ctx.fill();

        for (var j = i + 1; j < particles.length; j++) {
          var p2 = particles[j];
          var d2 = (p.x - p2.x) * (p.x - p2.x) + (p.y - p2.y) * (p.y - p2.y);
          if (d2 < 12500) {
            var alpha = (1 - Math.sqrt(d2) / 111) * 0.3;
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p2.x, p2.y);
            ctx.strokeStyle = 'rgba(' + lineColor + ',' + alpha + ')';
            ctx.lineWidth = 0.75;
            ctx.stroke();
          }
        }

        if (mouse.active) {
          var dm = (mouse.x - p.x) * (mouse.x - p.x) + (mouse.y - p.y) * (mouse.y - p.y);
          if (dm < 15000) {
            var mAlpha = (1 - Math.sqrt(dm) / 122) * 0.4;
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(mouse.x, mouse.y);
            ctx.strokeStyle = 'rgba(' + nodeColor + ',' + mAlpha + ')';
            ctx.lineWidth = 0.9;
            ctx.stroke();
          }
        }
      }

      animId = requestAnimationFrame(render);
    }

    window.addEventListener('resize', function () {
      resize();
      initParticles();
    });

    var heroWrap = document.getElementById('beranda');
    if (heroWrap) {
      heroWrap.addEventListener('mousemove', function (e) {
        var rect = canvas.getBoundingClientRect();
        mouse.x = e.clientX - rect.left;
        mouse.y = e.clientY - rect.top;
        mouse.active = true;
      });
      heroWrap.addEventListener('mouseleave', function () {
        mouse.active = false;
      });
      heroWrap.addEventListener('touchmove', function (e) {
        if (e.touches && e.touches[0]) {
          var rect = canvas.getBoundingClientRect();
          mouse.x = e.touches[0].clientX - rect.left;
          mouse.y = e.touches[0].clientY - rect.top;
          mouse.active = true;
        }
      }, { passive: true });
      heroWrap.addEventListener('touchend', function () {
        mouse.active = false;
      }, { passive: true });
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        isVisible = entry.isIntersecting;
        if (isVisible && !animId) {
          animId = requestAnimationFrame(render);
        } else if (!isVisible && animId) {
          cancelAnimationFrame(animId);
          animId = null;
        }
      });
    }, { threshold: 0.05 });

    observer.observe(canvas);

    resize();
    initParticles();
    animId = requestAnimationFrame(render);
  })();
</script>
