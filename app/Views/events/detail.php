<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$otherEvents = $otherEvents ?? array_values(array_filter(get_all_events(false), fn($item) => $item['slug'] !== $event['slug']));

$brosurUrl = !empty($event['brosur']['imageUrl']) ? resolve_media_url((string)$event['brosur']['imageUrl']) : '';
$brosurDownloadUrl = !empty($event['brosur']['downloadUrl']) ? resolve_media_url((string)$event['brosur']['downloadUrl']) : $brosurUrl;
$juknisPdfUrl = !empty($event['juknis']['pdfUrl']) ? resolve_media_url((string)$event['juknis']['pdfUrl']) : '';

$hasImageFile = $brosurUrl !== '';
$hasScoring = count($event['juknis']['scoringCriteria'] ?? []) > 0;
$hasPrizes = count($event['juknis']['prizes'] ?? []) > 0;
$isJuknisPending = isset($event['juknis']['isJuknisReady']) && $event['juknis']['isJuknisReady'] === false;

$regMeta = get_registration_status_meta($event);
$execMeta = get_execution_status_meta($event);
$isRegOpen = (bool)$regMeta['isOpen'];
$hasWaGroup = $isRegOpen && !empty($event['registration']['whatsappGroupUrl']);

require __DIR__ . '/../layouts/top.php';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <!-- Breadcrumb -->
  <nav aria-label="Breadcrumb" class="no-print mb-8">
    <ol class="flex flex-wrap items-center gap-2 text-xs text-th-ink-muted">
      <li>
        <a href="<?= e(app_url('/')) ?>" class="hover:text-th-accent-ink transition-colors inline-flex items-center gap-1.5">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>
          <span>Beranda</span>
        </a>
      </li>
      <li aria-hidden="true">/</li>
      <li><a href="<?= e(app_url('/')) ?>#mata-lomba" class="hover:text-th-accent-ink transition-colors">Mata Lomba</a></li>
      <li aria-hidden="true">/</li>
      <li class="text-th-ink font-semibold" aria-current="page"><?= e($event['title']) ?></li>
    </ol>
  </nav>

  <!-- Event Hero Header -->
  <header class="pb-8 border-b border-th-border">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 md:gap-8">
      <div class="flex flex-col sm:flex-row items-start gap-4 sm:gap-5 flex-1 min-w-0">
        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-th-surface border border-th-border flex items-center justify-center text-th-accent-ink shrink-0">
          <?= render_event_icon($event['iconKey'], 'w-11 h-11 sm:w-14 sm:h-14') ?>
        </div>
        <div class="min-w-0">
          <p class="text-xs font-heading font-bold tracking-wide text-th-accent-ink mb-1.5">
            <?= e($event['category']) ?> · <?= e($event['level']) ?> · <?= e($event['format']) ?>
          </p>
          <h1 class="font-heading font-black text-2xl sm:text-4xl text-th-ink tracking-tight mb-3 print-text-dark break-words">
            <?= e($event['title']) ?>
          </h1>
          <div class="no-print flex flex-wrap items-center gap-2 mb-3">
            <span class="px-3 py-1 rounded-full border text-[11px] font-heading font-bold <?= e($regMeta['badgeClass']) ?>">
              <?= e($regMeta['label']) ?>
            </span>
            <span class="px-3 py-1 rounded-full border text-[11px] font-heading font-bold <?= e($execMeta['badgeClass']) ?>">
              <?= e($execMeta['label']) ?>
            </span>
          </div>
          <p class="text-sm sm:text-base text-th-ink-muted leading-relaxed max-w-2xl print-text-dark">
            <?= nl2br(e((string)$event['description'])) ?>
          </p>
          <?php
            $evPartnerName = trim((string)($event['partner']['name'] ?? ''));
            $evPartnerLogoRaw = trim((string)($event['partner']['logoUrl'] ?? ''));
            $evPartnerLogoUrl = $evPartnerLogoRaw !== '' ? resolve_media_url($evPartnerLogoRaw) : '';
          ?>
          <?php if ($evPartnerName !== '' || $evPartnerLogoUrl !== ''): ?>
            <div class="mt-4 pt-4 border-t border-th-border/70 flex flex-wrap items-center gap-3.5 max-w-2xl">
              <?php if ($evPartnerLogoUrl !== ''): ?>
                <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-th-border shadow-sm shrink-0">
                  <img src="<?= e($evPartnerLogoUrl) ?>" alt="<?= e($evPartnerName !== '' ? $evPartnerName : 'Logo Rekanan') ?>" class="h-12 sm:h-14 w-auto max-w-[230px] object-contain" loading="lazy" />
                </span>
              <?php endif; ?>
              <div class="min-w-0">
                <span class="block text-[10px] font-heading font-bold uppercase tracking-[0.14em] text-th-accent-ink">Rekanan Resmi</span>
                <?php if ($evPartnerName !== ''): ?>
                  <p class="text-xs sm:text-sm font-heading font-bold text-th-ink leading-snug mt-0.5"><?= e($evPartnerName) ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="no-print w-full md:w-auto flex flex-col sm:flex-row md:flex-col gap-3 shrink-0">
        <?php if (!$isRegOpen): ?>
          <span class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-th-surface-alt border border-th-border-strong text-th-ink-muted font-heading font-bold text-xs tracking-wide uppercase cursor-not-allowed whitespace-nowrap">
            <span><?= e($regMeta['label']) ?></span>
          </span>
          <a href="<?= e($event['registration']['whatsappUrl']) ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-accent-ink transition-colors whitespace-nowrap">
            <span>Tanya Panitia via WhatsApp</span>
          </a>
        <?php elseif (!empty($event['registration']['isFormLive']) && !empty($event['registration']['googleFormUrl'])): ?>
          <a href="<?= e($event['registration']['googleFormUrl']) ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-all shadow-lg shadow-brand-mint/20 whitespace-nowrap">
            <span>Daftar via Google Form</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6m4-3h6v6m-11 5L21 3"/></svg>
          </a>
          <button type="button" id="copy-form-link-btn" data-url="<?= e($event['registration']['googleFormUrl']) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink transition-colors whitespace-nowrap">
            <span>Salin Link Pendaftaran</span>
          </button>
        <?php else: ?>
          <a href="<?= e($event['registration']['whatsappUrl']) ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-all shadow-lg shadow-brand-mint/20 whitespace-nowrap">
            <span>Daftar via WhatsApp Panitia</span>
          </a>
          <p class="text-[11px] text-center text-th-ink-muted">Tautan Google Form menyusul</p>
        <?php endif; ?>

        <?php if ($juknisPdfUrl !== ''): ?>
          <a href="<?= e($juknisPdfUrl) ?>" download="<?= e($event['juknis']['pdfFileName'] ?? ('Juknis-' . $event['slug'] . '.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-th-surface hover:bg-th-hover border border-brand-mint/45 text-xs font-heading font-bold text-th-accent-ink transition-colors whitespace-nowrap">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3"/></svg>
            <span>Unduh Juknis (PDF)</span>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- 4-Column Schedule Strip -->
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-reveal="pending" data-reveal-delay="40">
      <div class="ux-card p-4 rounded-xl bg-th-surface/80 dark:bg-th-surface/60 border border-th-border print-surface">
        <p class="text-xs font-heading font-bold text-th-accent-ink mb-1">Pendaftaran</p>
        <p class="text-sm text-th-ink font-semibold tabular-nums print-text-dark"><?= e($event['schedule']['registrationPeriod']) ?></p>
        <p class="text-xs text-th-ink-muted mt-1 print-text-dark"><?= e($event['registration']['fee']) ?></p>
      </div>
      <div class="p-4 rounded-xl bg-th-surface/80 dark:bg-th-surface/60 border border-th-border print-surface">
        <p class="text-xs font-heading font-bold text-th-accent-ink mb-1">Technical Meeting</p>
        <p class="text-sm text-th-ink font-semibold tabular-nums print-text-dark"><?= e($event['schedule']['technicalMeeting']) ?></p>
        <p class="text-xs text-th-ink-muted mt-1 print-text-dark">Wajib diikuti perwakilan/pembina</p>
      </div>
      <div class="p-4 rounded-xl bg-th-surface/80 dark:bg-th-surface/60 border border-th-border print-surface">
        <p class="text-xs font-heading font-bold text-th-accent-ink mb-1">Hari Pelaksanaan</p>
        <p class="text-sm text-th-ink font-semibold tabular-nums print-text-dark"><?= e($event['schedule']['competitionDate']) ?></p>
        <p class="text-xs text-th-ink-muted mt-1 print-text-dark">Hadir 30 menit sebelum dimulai</p>
      </div>
      <div class="p-4 rounded-xl bg-th-surface/80 dark:bg-th-surface/60 border border-th-border print-surface">
        <p class="text-xs font-heading font-bold text-th-accent-ink mb-1">Lokasi &amp; Cakupan</p>
        <p class="text-sm text-th-ink font-semibold print-text-dark"><?= e($event['schedule']['venue']) ?></p>
        <p class="text-xs text-th-ink-muted mt-1 tabular-nums print-text-dark"><?= e($event['schedule']['quota']) ?></p>
      </div>
    </div>
  </header>

  <!-- Main Content Grid -->
  <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Left 7 cols: Juknis -->
    <div class="lg:col-span-7">
      <section aria-labelledby="juknis-heading" class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 sm:p-8 print-surface">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 pb-6 border-b border-th-border">
          <div class="min-w-0">
            <p class="text-xs text-th-accent-ink font-heading font-bold uppercase tracking-wider mb-1">Petunjuk Teknis (Juknis)</p>
            <h2 id="juknis-heading" class="font-heading font-extrabold text-xl sm:text-2xl text-th-ink print-text-dark break-words">
              Pedoman Pelaksanaan <?= e($event['title']) ?>
            </h2>
            <p class="text-xs text-th-ink-muted mt-1 tabular-nums print-text-dark">
              Kode Dokumen: <?= e($event['juknis']['documentCode']) ?> · <?= e($event['juknis']['lastUpdated']) ?>
            </p>
          </div>
          <div class="no-print flex flex-col items-stretch sm:items-end gap-2 shrink-0 w-full md:w-auto">
            <?php if ($juknisPdfUrl !== ''): ?>
              <a href="<?= e($juknisPdfUrl) ?>" download="<?= e($event['juknis']['pdfFileName'] ?? ('Juknis-' . $event['slug'] . '.pdf')) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs shadow-sm shadow-brand-mint/20 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3"/></svg>
                <span>Unduh Juknis PDF</span>
              </a>
            <?php endif; ?>
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-th-surface-alt hover:bg-th-hover border border-th-border-strong text-th-ink font-heading font-bold text-xs whitespace-nowrap">
              Cetak / Simpan PDF
            </button>
          </div>
        </div>

        <?php if ($isJuknisPending): ?>
          <div class="mt-6 p-4 rounded-xl bg-th-surface-alt/70 border border-brand-mint/40">
            <p class="font-heading font-bold text-sm text-th-ink">Dokumen Juknis Lengkap Segera Rilis</p>
            <p class="text-xs text-th-ink-muted leading-relaxed mt-1">
              Saat ini informasi resmi yang telah dirilis berasal dari Brosur Resmi <?= e($event['title']) ?>.
            </p>
          </div>
        <?php endif; ?>

        <!-- Juknis Filter Tabs -->
        <div role="tablist" aria-label="Bagian Petunjuk Teknis" class="no-print flex flex-wrap items-center gap-2 py-4 border-b border-th-border">
          <button type="button" data-juknis-tab="semua" class="juknis-tab-btn px-3.5 py-2 rounded-lg text-xs font-heading font-bold bg-brand-mint text-brand-darker">Semua Bagian</button>
          <?php if (count($event['juknis']['generalRules']) > 0): ?>
            <button type="button" data-juknis-tab="ketentuan" class="juknis-tab-btn px-3.5 py-2 rounded-lg text-xs font-heading font-bold bg-th-surface-alt border border-th-border text-th-ink-muted hover:text-th-ink">Ketentuan &amp; Teknis</button>
          <?php endif; ?>
          <?php if ($hasScoring): ?>
            <button type="button" data-juknis-tab="penilaian" class="juknis-tab-btn px-3.5 py-2 rounded-lg text-xs font-heading font-bold bg-th-surface-alt border border-th-border text-th-ink-muted hover:text-th-ink">Kriteria Penilaian</button>
          <?php endif; ?>
          <?php if ($hasPrizes): ?>
            <button type="button" data-juknis-tab="hadiah" class="juknis-tab-btn px-3.5 py-2 rounded-lg text-xs font-heading font-bold bg-th-surface-alt border border-th-border text-th-ink-muted hover:text-th-ink">Hadiah &amp; Penghargaan</button>
          <?php endif; ?>
        </div>

        <div class="pt-6 space-y-8">
          <?php if (count($event['juknis']['generalRules']) > 0): ?>
            <div data-juknis-section="ketentuan" class="space-y-6">
              <?php foreach ($event['juknis']['generalRules'] as $idx => $group): ?>
                <div>
                  <h3 class="font-heading font-bold text-base text-th-ink mb-3 print-text-dark">
                    <?= e(str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)) ?>. <?= e($group['title']) ?>
                  </h3>
                  <ul class="space-y-2.5">
                    <?php foreach ($group['items'] as $item): ?>
                      <li class="flex items-start gap-3 text-sm text-th-ink-muted leading-relaxed print-text-dark">
                        <span class="text-th-accent-ink font-bold mt-0.5" aria-hidden="true">✓</span>
                        <span><?= e($item) ?></span>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php if ($hasScoring): ?>
            <div data-juknis-section="penilaian" class="pt-6 border-t border-th-border">
              <h3 class="font-heading font-bold text-base text-th-ink mb-4 print-text-dark">Aspek &amp; Bobot Penilaian Dewan Juri</h3>
              <div class="hidden sm:block rounded-xl border border-th-border overflow-hidden">
                <table class="w-full text-left border-collapse text-sm">
                  <thead>
                    <tr class="bg-th-surface-alt text-xs font-heading uppercase tracking-wider text-th-ink/90 border-b border-th-border">
                      <th class="py-3 px-4">Aspek Penilaian</th>
                      <th class="py-3 px-4 w-24 text-right">Bobot</th>
                      <th class="py-3 px-4">Indikator</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-th-border">
                    <?php foreach ($event['juknis']['scoringCriteria'] as $criterion): ?>
                      <tr class="hover:bg-th-hover">
                        <td class="py-3.5 px-4 font-semibold text-th-ink print-text-dark"><?= e($criterion['aspect']) ?></td>
                        <td class="py-3.5 px-4 text-right font-heading font-bold text-th-accent-ink tabular-nums"><?= e($criterion['weight']) ?></td>
                        <td class="py-3.5 px-4 text-th-ink-muted print-text-dark"><?= e($criterion['description']) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <div class="sm:hidden space-y-2.5">
                <?php foreach ($event['juknis']['scoringCriteria'] as $criterion): ?>
                  <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5 space-y-1 print-surface">
                    <div class="flex items-start justify-between gap-3">
                      <p class="font-heading font-bold text-sm text-th-ink print-text-dark"><?= e($criterion['aspect']) ?></p>
                      <span class="px-2.5 py-0.5 rounded-full bg-brand-mint/15 border border-brand-mint/35 font-heading font-bold text-xs text-th-accent-ink tabular-nums shrink-0"><?= e($criterion['weight']) ?></span>
                    </div>
                    <p class="text-xs text-th-ink-muted leading-relaxed print-text-dark"><?= e($criterion['description']) ?></p>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($hasPrizes): ?>
            <div data-juknis-section="hadiah" class="pt-6 border-t border-th-border">
              <h3 class="font-heading font-bold text-base text-th-ink mb-4 print-text-dark">Hadiah &amp; Apresiasi Kejuaraan</h3>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <?php foreach ($event['juknis']['prizes'] as $prize): ?>
                  <div class="p-4 rounded-xl bg-th-surface-alt/70 border border-th-border print-surface">
                    <p class="font-heading font-bold text-sm text-th-accent-ink mb-1"><?= e($prize['rank']) ?></p>
                    <p class="text-sm text-th-ink/90 leading-relaxed print-text-dark"><?= e($prize['reward']) ?></p>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>

    <!-- Right 5 cols: Brochure + Registration Guide -->
    <aside class="lg:col-span-5 space-y-6">
      <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5 print-surface">
        <div class="flex items-center justify-between gap-3 mb-4">
          <div>
            <p class="font-heading font-bold text-xs uppercase tracking-wider text-th-accent-ink">Brosur Resmi</p>
            <h3 class="font-heading font-bold text-base text-th-ink print-text-dark">Poster Informasi <?= e($event['shortTitle']) ?></h3>
          </div>
          <button type="button" id="open-brochure-lightbox" class="no-print inline-flex items-center justify-center w-10 h-10 rounded-lg bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink hover:text-th-accent-ink" aria-label="Perbesar tampilan brosur">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
          </button>
        </div>

        <div id="brochure-preview-box" class="<?= $hasImageFile ? 'aspect-[9/16]' : 'aspect-[3/4]' ?> w-full rounded-xl overflow-hidden border border-th-border-strong cursor-pointer">
          <?php if ($hasImageFile): ?>
            <div class="w-full h-full bg-brand-darker flex items-center justify-center">
              <img src="<?= e($brosurUrl) ?>" alt="Brosur resmi <?= e($event['title']) ?>" class="w-full h-full object-contain" />
            </div>
          <?php else: ?>
            <div class="relative w-full h-full bg-gradient-to-br <?= e($event['brosur']['accentGradient']) ?> p-6 sm:p-7 flex flex-col justify-between text-white overflow-hidden">
              <div class="relative z-10 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                  <?= render_madrasah_logo_blob('w-9 h-9') ?>
                  <div>
                    <p class="font-heading font-bold text-[10px] tracking-[0.14em] uppercase text-brand-mint"><?= e($site['editionLabel']) ?></p>
                    <p class="font-heading font-bold text-xs text-white"><?= e($site['schoolName']) ?></p>
                  </div>
                </div>
                <span class="font-heading font-bold text-xs text-white/80 tabular-nums"><?= e($site['year']) ?></span>
              </div>
              <div class="relative z-10 my-auto py-6 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-2xl bg-white/[0.06] border border-white/15 flex items-center justify-center text-brand-mint mb-4">
                  <?= render_event_icon($event['iconKey'], 'w-14 h-14') ?>
                </div>
                <p class="font-heading text-[11px] font-bold tracking-[0.14em] uppercase text-brand-mint mb-1.5"><?= e($event['level'] . ' · ' . $event['format']) ?></p>
                <h4 class="font-heading font-black text-2xl leading-tight uppercase tracking-tight text-white mb-2"><?= e($event['brosur']['headline']) ?></h4>
                <p class="text-xs text-white/85 max-w-[260px] leading-relaxed mb-5"><?= e($event['brosur']['subheadline']) ?></p>
                <ul class="w-full space-y-1.5 text-left bg-brand-darker/50 border border-white/10 rounded-xl p-3.5 text-xs">
                  <?php foreach ($event['brosur']['highlights'] as $hl): ?>
                    <li class="flex items-start gap-2 text-white/90">
                      <span class="text-brand-mint font-bold mt-0.5">•</span>
                      <span><?= e($hl) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="relative z-10 pt-3 border-t border-white/15 flex items-center justify-between gap-2 text-[11px] text-white/85">
                <span class="truncate"><?= e($event['schedule']['competitionDate']) ?></span>
                <span class="font-heading font-bold text-brand-mint shrink-0">RESMI</span>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <div class="no-print mt-4 flex flex-wrap items-center gap-3">
          <button type="button" id="open-brochure-lightbox-btn" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink whitespace-nowrap">
            Lihat Penuh
          </button>
          <?php if ($brosurDownloadUrl !== ''): ?>
            <a href="<?= e($brosurDownloadUrl) ?>" download="Brosur-<?= e($event['slug']) ?>-<?= e($site['schoolName']) ?>.jpeg" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker text-xs font-heading font-bold whitespace-nowrap">
              Unduh Brosur
            </a>
          <?php else: ?>
            <button type="button" onclick="window.print()" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker text-xs font-heading font-bold whitespace-nowrap">
              Simpan / Cetak
            </button>
          <?php endif; ?>
        </div>
      </div>

      <div class="no-print rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6">
        <p class="font-heading font-bold text-xs uppercase tracking-wider text-th-accent-ink mb-1">Alur Pendaftaran</p>
        <h3 class="font-heading font-bold text-lg text-th-ink mb-4">Cara Mendaftar <?= e($event['shortTitle']) ?></h3>
        <ol class="space-y-3 mb-6">
          <?php foreach ($event['registration']['quickSteps'] as $i => $step): ?>
            <li class="flex items-start gap-3 text-sm text-th-ink-muted">
              <span class="font-heading font-bold text-xs text-brand-darker bg-brand-mint w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 tabular-nums"><?= $i + 1 ?></span>
              <span class="leading-relaxed"><?= e($step) ?></span>
            </li>
          <?php endforeach; ?>
        </ol>

        <?php if ($isRegOpen && !empty($event['registration']['isFormLive']) && !empty($event['registration']['googleFormUrl'])): ?>
          <a href="<?= e($event['registration']['googleFormUrl']) ?>" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase">
            <span>Buka Formulir Google Form</span>
          </a>
        <?php elseif (!$isRegOpen): ?>
          <div class="rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-300 dark:border-amber-400/40 px-4 py-3 text-xs text-amber-900 dark:text-amber-200">
            Status saat ini: <strong><?= e($regMeta['label']) ?></strong>. Hubungi panitia di bawah untuk informasi lebih lanjut.
          </div>
        <?php endif; ?>

        <div class="mt-5 pt-5 border-t border-th-border">
          <p class="text-xs font-heading font-bold text-th-ink/80 uppercase tracking-wider mb-2">Narahubung<?= $hasWaGroup ? ' &amp; Grup WhatsApp' : '' ?></p>
          <p class="text-sm font-semibold text-th-ink"><?= e($event['registration']['contactPersonName']) ?></p>
          <p class="text-xs text-th-ink-muted tabular-nums mb-3">WhatsApp: <?= e($event['registration']['contactPersonPhone']) ?></p>
          <div class="flex flex-wrap gap-2">
            <a href="<?= e($event['registration']['whatsappUrl']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-accent-ink">
              <span>Hubungi CP via WA</span>
            </a>
            <?php if ($hasWaGroup): ?>
              <a href="<?= e($event['registration']['whatsappGroupUrl']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker text-xs font-heading font-extrabold">
                <span><?= e($event['registration']['whatsappGroupLabel'] ?: 'Gabung Grup WA') ?></span>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </aside>
  </div>

  <!-- Other Competitions Switcher -->
  <section class="no-print mt-16 pt-12 border-t border-th-border">
    <div class="flex items-center justify-between gap-4 mb-6">
      <h2 class="font-heading font-bold text-lg sm:text-xl text-th-ink">Cabang Lomba Lainnya</h2>
      <a href="<?= e(app_url('/')) ?>#mata-lomba" class="text-xs font-heading font-bold text-th-accent-ink hover:underline whitespace-nowrap">Lihat Semua</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($otherEvents as $other): ?>
        <?php $otherReg = get_registration_status_meta($other); ?>
        <a href="<?= e(app_url($other['routePath'])) ?>" class="p-4 rounded-xl bg-th-surface/80 dark:bg-th-surface/50 hover:bg-th-surface border border-th-border hover:border-brand-mint/60 transition-colors flex flex-col justify-between group">
          <div>
            <p class="text-[11px] font-heading font-semibold text-th-accent-ink mb-1">
              <?= e($other['category']) ?> · <?= e($otherReg['label']) ?>
            </p>
            <h3 class="font-heading font-bold text-sm text-th-ink group-hover:text-th-accent-ink transition-colors"><?= e($other['title']) ?></h3>
          </div>
          <div class="mt-4 inline-flex items-center gap-1.5 text-xs text-th-ink-muted group-hover:text-th-ink">
            <span><?= !empty($other['isStandalonePortal']) ? 'Info Portal' : 'Buka Halaman' ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<!-- Lightbox Modal -->
<div id="brochure-lightbox" class="no-print hidden opacity-0 transition-opacity duration-200 fixed inset-0 z-[70] bg-black/85 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true">
  <div id="brochure-lightbox-card" class="relative w-full <?= $hasImageFile ? 'max-w-lg max-h-[90vh]' : 'max-w-md aspect-[3/4]' ?> rounded-2xl overflow-hidden shadow-2xl border border-white/20 bg-brand-darker opacity-0 scale-95 translate-y-2 transition-all duration-200 ease-out" onclick="event.stopPropagation()">
    <button type="button" id="close-brochure-lightbox" class="absolute top-3 right-3 z-20 inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand-darker/85 text-white hover:text-brand-mint" aria-label="Tutup pratinjau">✕</button>
    <?php if ($hasImageFile): ?>
      <img src="<?= e($brosurUrl) ?>" alt="Brosur resmi <?= e($event['title']) ?>" class="w-full h-full max-h-[85vh] object-contain" />
    <?php else: ?>
      <div class="w-full h-full p-8 bg-gradient-to-br <?= e($event['brosur']['accentGradient']) ?> flex flex-col items-center justify-center text-center">
        <h4 class="font-heading font-black text-2xl text-white mb-2"><?= e($event['brosur']['headline']) ?></h4>
        <p class="text-sm text-white/85 mb-4"><?= e($event['brosur']['subheadline']) ?></p>
        <ul class="space-y-2 text-left text-xs text-white/90 bg-brand-darker/60 rounded-xl p-4 w-full">
          <?php foreach ($event['brosur']['highlights'] as $hl): ?>
            <li>• <?= e($hl) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var copyBtn = document.getElementById('copy-form-link-btn');
    if (copyBtn) {
      copyBtn.addEventListener('click', async function () {
        try {
          await navigator.clipboard.writeText(copyBtn.getAttribute('data-url') || '');
          copyBtn.innerHTML = '<span class="text-th-accent-ink">Tautan Form Disalin</span>';
          setTimeout(function () { copyBtn.innerHTML = '<span>Salin Link Pendaftaran</span>'; }, 2500);
        } catch (e) {}
      });
    }

    document.querySelectorAll('.juknis-tab-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var tab = btn.getAttribute('data-juknis-tab');
        document.querySelectorAll('.juknis-tab-btn').forEach(function (b) {
          var active = b === btn;
          b.className = 'juknis-tab-btn px-3.5 py-2 rounded-lg text-xs font-heading font-bold transition-colors ' +
            (active ? 'bg-brand-mint text-brand-darker' : 'bg-th-surface-alt border border-th-border text-th-ink-muted hover:text-th-ink');
        });
        document.querySelectorAll('[data-juknis-section]').forEach(function (sec) {
          var secName = sec.getAttribute('data-juknis-section');
          var show = tab === 'semua' || secName === tab;
          sec.classList.toggle('hidden', !show);
          if (show) {
            sec.classList.remove('ux-fade-slide');
            void sec.offsetWidth;
            sec.classList.add('ux-fade-slide');
          }
        });
      });
    });

    var lightbox = document.getElementById('brochure-lightbox');
    var lightboxCard = document.getElementById('brochure-lightbox-card');
    var lbTimer = null;
    function openLightbox() {
      if (!lightbox || !lightboxCard) return;
      if (lbTimer) { clearTimeout(lbTimer); lbTimer = null; }
      lightbox.classList.remove('hidden');
      requestAnimationFrame(function () {
        lightbox.classList.remove('opacity-0');
        lightbox.classList.add('opacity-100');
        lightboxCard.classList.remove('opacity-0', 'scale-95', 'translate-y-2');
        lightboxCard.classList.add('opacity-100', 'scale-100', 'translate-y-0');
      });
    }
    function closeLightbox() {
      if (!lightbox || !lightboxCard) return;
      lightbox.classList.remove('opacity-100');
      lightbox.classList.add('opacity-0');
      lightboxCard.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
      lightboxCard.classList.add('opacity-0', 'scale-95', 'translate-y-2');
      if (lbTimer) clearTimeout(lbTimer);
      lbTimer = setTimeout(function () {
        lightbox.classList.add('hidden');
      }, 190);
    }
    var openTriggers = [
      document.getElementById('open-brochure-lightbox'),
      document.getElementById('open-brochure-lightbox-btn'),
      document.getElementById('brochure-preview-box')
    ];
    openTriggers.forEach(function (el) {
      if (el) el.addEventListener('click', openLightbox);
    });
    var closeBtn = document.getElementById('close-brochure-lightbox');
    if (closeBtn && lightbox) {
      closeBtn.addEventListener('click', closeLightbox);
      lightbox.addEventListener('click', closeLightbox);
    }
    window.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lightbox && !lightbox.classList.contains('hidden')) closeLightbox();
    });
  });
</script>

<?php require __DIR__ . '/../layouts/bottom.php'; ?>
