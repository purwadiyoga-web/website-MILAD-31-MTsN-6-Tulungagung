<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$kompakbimaEvent = $kompakbimaEvent ?? get_event_by_slug('kompakbima', true);
$loadKompakbimaLibs = true;

$auth = get_session_auth();
$settings = $repo->getSettings();
$regStatus = $kompakbimaEvent['registrationStatus'] ?? ($settings['registrationOpen'] ? 'open' : 'closed');
$isRegistrationActive = $regStatus === 'open' && !empty($settings['registrationOpen']);

$cpName = $kompakbimaEvent['registration']['contactPersonName'] ?? 'Bu Fatatik Nuriana';
$cpPhone = $kompakbimaEvent['registration']['contactPersonPhone'] ?? '081232676118';
$cpWaUrl = $kompakbimaEvent['registration']['whatsappUrl'] ?? format_whatsapp_url($cpPhone);
$waGroupUrl = $isRegistrationActive ? (string)($kompakbimaEvent['registration']['whatsappGroupUrl'] ?? '') : '';
$waGroupLabel = $kompakbimaEvent['registration']['whatsappGroupLabel'] ?? 'Grup WA KOMPAKBIMA';
$kompakbimaFee = $kompakbimaEvent['registration']['fee'] ?? 'Rp 30.000 / peserta';
$kompakbimaJuknisUrl = !empty($kompakbimaEvent['juknis']['pdfUrl']) ? resolve_media_url((string)$kompakbimaEvent['juknis']['pdfUrl']) : '';
$execMeta = $kompakbimaEvent ? get_execution_status_meta($kompakbimaEvent) : ['code' => 'upcoming', 'label' => 'Terjadwal', 'badgeClass' => 'bg-th-surface-alt text-th-ink-muted border-th-border'];

require __DIR__ . '/../layouts/top.php';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <!-- Breadcrumb & Admin Link -->
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="<?= e(app_url('/')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink-muted hover:text-th-accent-ink transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Kembali ke Beranda Milad
    </a>
    <a href="<?= e(app_url('/kompakbima/admin')) ?>" class="inline-flex items-center gap-1.5 text-xs font-heading font-semibold text-th-ink-subtle hover:text-th-accent-ink transition-colors">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
      Masuk Panel Panitia
    </a>
  </div>

  <?php if ($auth && in_array($auth['role'], ['peserta', 'koordinator'], true)): ?>
    <?php
      $targetDash = $auth['role'] === 'koordinator' ? '/kompakbima/koordinator' : '/kompakbima/peserta';
      $roleLabel = $auth['role'] === 'koordinator' ? 'Koordinator Sekolah' : 'Peserta';
    ?>
    <div class="mb-6 rounded-xl bg-brand-mint/15 border border-brand-mint/40 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-th-accent-ink shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-sm text-th-ink">
          Sesi aktif terdeteksi sebagai <strong><?= e($roleLabel) ?></strong>. Lanjutkan ke dashboard atau keluar untuk ganti akun.
        </p>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <a href="<?= e(app_url($targetDash)) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs transition-colors">
          Buka Dashboard
        </a>
        <button id="btn-banner-logout" type="button" class="inline-flex items-center px-4 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-th-ink font-heading font-semibold text-xs transition-colors">
          Keluar
        </button>
      </div>
    </div>
  <?php endif; ?>

  <!-- Hero Banner KOMPAKBIMA -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/75 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8 mb-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <div class="lg:col-span-7 min-w-0">
        <div class="flex flex-wrap items-center gap-2 mb-2.5">
          <p class="text-xs font-heading font-bold uppercase tracking-[0.16em] text-th-accent-ink">
            Kompetisi Akademik Terpadu · <?= e($kompakbimaEvent['level'] ?? 'MI / SD Sederajat') ?>
          </p>
          <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-heading font-bold <?= e($execMeta['badgeClass']) ?>">
            <?= e($execMeta['label']) ?>
          </span>
        </div>
        <h1 class="font-heading font-black text-2xl sm:text-4xl text-th-ink tracking-tight mb-3 break-words">
          <?= e($kompakbimaEvent['title'] ?? ('Portal Resmi KOMPAKBIMA ' . ($site['year'] ?? '2027'))) ?>
        </h1>
        <p class="text-sm text-th-ink-muted leading-relaxed">
          Tryout bagi <strong class="text-th-ink">siswa aktif SD/MI kelas VI</strong> mata pelajaran <strong class="text-th-ink">Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama</strong>.
          Tersedia kuota <strong class="text-th-accent-ink">Golden Ticket 50% dari jumlah pendaftar</strong> (dinyatakan <strong class="text-th-ink">LOLOS TES TULIS</strong> SPMB MTsN 6 Tulungagung Tahun Ajaran 2027/2028 sehingga hanya mengikuti Tes Baca Al Quran) serta <strong class="text-th-ink">uang pembinaan</strong> bagi Peringkat 1, 2, dan 3.
        </p>
        <?php
          $partnerName = trim((string)($kompakbimaEvent['partner']['name'] ?? ''));
          $partnerLogoRaw = trim((string)($kompakbimaEvent['partner']['logoUrl'] ?? ''));
          $partnerLogoUrl = $partnerLogoRaw !== '' ? resolve_media_url($partnerLogoRaw) : '';
        ?>
        <?php if ($partnerName !== '' || $partnerLogoUrl !== ''): ?>
          <div class="mt-4 pt-4 border-t border-th-border/70 flex flex-wrap items-center gap-3.5">
            <?php if ($partnerLogoUrl !== ''): ?>
              <span class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-th-border shadow-sm shrink-0">
                <img src="<?= e($partnerLogoUrl) ?>" alt="<?= e($partnerName !== '' ? $partnerName : 'Logo Rekanan') ?>" class="h-12 sm:h-14 w-auto max-w-[230px] object-contain" loading="lazy" />
              </span>
            <?php endif; ?>
            <div class="min-w-0">
              <span class="block text-[10px] font-heading font-bold uppercase tracking-[0.14em] text-th-accent-ink">Rekanan Resmi</span>
              <?php if ($partnerName !== ''): ?>
                <p class="text-xs sm:text-sm font-heading font-bold text-th-ink leading-snug mt-0.5"><?= e($partnerName) ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if ($kompakbimaJuknisUrl !== ''): ?>
          <div class="mt-4">
            <a href="<?= e($kompakbimaJuknisUrl) ?>" download="<?= e($kompakbimaEvent['juknis']['pdfFileName'] ?? 'Juknis-KOMPAKBIMA.pdf') ?>" target="_blank" rel="noopener noreferrer" class="ux-btn inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-brand-mint/45 text-xs font-heading font-bold text-th-accent-ink">
              <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3"/></svg>
              <span>Download Juknis KOMPAKBIMA (PDF)</span>
            </a>
          </div>
        <?php endif; ?>
      </div>

      <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-3 min-w-0 text-xs">
        <div class="rounded-xl bg-th-surface-alt/80 border border-th-border px-4 py-3.5 min-w-0">
          <p class="text-th-ink-muted mb-1">Biaya Daftar</p>
          <p class="font-heading font-extrabold text-base text-th-accent-ink break-words leading-snug"><?= e($kompakbimaFee) ?></p>
          <p class="text-[11px] text-th-ink-subtle mt-1"><?= e($kompakbimaEvent['format'] ?? 'Mandiri & Kolektif') ?></p>
        </div>
        <div class="rounded-xl bg-th-surface-alt/80 border border-th-border px-4 py-3.5 min-w-0">
          <p class="text-th-ink-muted mb-1">Kuota Pendaftar</p>
          <p class="font-heading font-extrabold text-sm sm:text-base text-th-ink break-words leading-snug"><?= e($kompakbimaEvent['schedule']['quota'] ?? '50% dari Jumlah Pendaftar') ?></p>
          <p class="text-[11px] text-th-accent-ink mt-1">Kuota 50% Golden Ticket · Juara 1–3 Uang Pembinaan</p>
        </div>
      </div>
    </div>

    <!-- 4-Card Schedule Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-6 pt-6 border-t border-th-border">
      <div class="rounded-xl bg-th-surface-alt/60 border border-th-border px-4 py-3">
        <p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-accent-ink">1. Pendaftaran</p>
        <p class="text-sm font-semibold text-th-ink mt-1"><?= e($settings['registrationDeadlineLabel']) ?></p>
      </div>
      <div class="rounded-xl bg-th-surface-alt/60 border border-th-border px-4 py-3">
        <p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-accent-ink">2. Verifikasi Data</p>
        <p class="text-sm font-semibold text-th-ink mt-1"><?= e($settings['verificationPeriodLabel']) ?></p>
      </div>
      <div class="rounded-xl bg-th-surface-alt/60 border border-th-border px-4 py-3">
        <p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-accent-ink">3. Pelaksanaan Tes</p>
        <p class="text-sm font-semibold text-th-ink mt-1"><?= e($settings['testDateLabel']) ?></p>
      </div>
      <div class="rounded-xl bg-th-surface-alt/60 border border-th-border px-4 py-3">
        <p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-accent-ink">4. Mata Pelajaran</p>
        <p class="text-sm font-semibold text-th-ink mt-1">B. Indo, IPA, Mat, Agama</p>
      </div>
    </div>

    <?php
      $juknisRuleGroups = is_array($kompakbimaEvent['juknis']['generalRules'] ?? null) ? $kompakbimaEvent['juknis']['generalRules'] : [];
      $juknisPrizes = is_array($kompakbimaEvent['juknis']['prizes'] ?? null) ? $kompakbimaEvent['juknis']['prizes'] : [];
    ?>
    <?php if (count($juknisRuleGroups) > 0 || count($juknisPrizes) > 0): ?>
      <details class="mt-4 rounded-xl bg-th-surface-alt/55 border border-th-border px-4 py-3 group">
        <summary class="cursor-pointer list-none flex items-center justify-between gap-3 text-xs font-heading font-bold text-th-ink hover:text-th-accent-ink transition-colors">
          <span class="flex items-center gap-2">
            <svg class="w-4 h-4 text-th-accent-ink shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/></svg>
            <span>Ketentuan &amp; Aturan Resmi KOMPAKBIMA (Sesuai Juknis 2027)</span>
          </span>
          <svg class="w-4 h-4 text-th-ink-muted shrink-0 transition-transform duration-200 group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </summary>
        <div class="mt-4 pt-4 border-t border-th-border space-y-4">
          <?php if (count($juknisPrizes) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
              <?php foreach ($juknisPrizes as $pz): ?>
                <div class="rounded-xl bg-brand-mint/10 border border-brand-mint/35 px-4 py-3">
                  <p class="text-[11px] font-heading font-extrabold uppercase tracking-wider text-th-accent-ink"><?= e((string)($pz['rank'] ?? '')) ?></p>
                  <p class="text-xs text-th-ink mt-1 leading-relaxed"><?= e((string)($pz['reward'] ?? '')) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach ($juknisRuleGroups as $grp): ?>
              <div class="rounded-xl bg-th-surface/85 border border-th-border px-4 py-3.5">
                <h3 class="text-xs font-heading font-extrabold uppercase tracking-wider text-th-accent-ink mb-2"><?= e((string)($grp['title'] ?? 'Ketentuan')) ?></h3>
                <ul class="space-y-1.5 text-xs text-th-ink-muted list-disc pl-4 leading-relaxed">
                  <?php foreach ((array)($grp['items'] ?? []) as $item): ?>
                    <li><?= e((string)$item) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </details>
    <?php endif; ?>

    <!-- Narahubung & Bantuan CP -->
    <div class="mt-4 pt-4 border-t border-th-border flex flex-wrap items-center justify-between gap-3 text-xs">
      <div class="flex flex-wrap items-center gap-2 min-w-0">
        <span class="text-th-ink-muted font-semibold">Narahubung &amp; Bantuan:</span>
        <span class="inline-flex flex-wrap items-center gap-1.5 px-3 py-1.5 rounded-2xl sm:rounded-full bg-brand-mint/15 text-th-accent-ink font-semibold max-w-full break-words">
          <span>CP KOMPAKBIMA: <?= e($cpName) ?></span>
          <a href="<?= e($cpWaUrl) ?>" target="_blank" rel="noopener noreferrer" class="font-mono underline hover:text-th-ink"><?= e($cpPhone) ?></a>
        </span>
        <span class="inline-flex flex-wrap items-center gap-1.5 px-3 py-1.5 rounded-2xl sm:rounded-full bg-th-surface-alt border border-th-border text-th-ink/90 font-semibold max-w-full break-words">
          <span>CP <?= e(strtoupper((string)$site['editionLabel'])) ?>: <?= e($site['secretariatContactPerson'] ?? 'Bapak Komari') ?></span>
          <a href="<?= e($site['secretariatWhatsappUrl'] ?? format_whatsapp_url((string)($site['secretariatPhone'] ?? ''))) ?>" target="_blank" rel="noopener noreferrer" class="font-mono text-th-accent-ink underline hover:text-th-ink"><?= e($site['secretariatPhone']) ?></a>
        </span>
        <?php
          $cp2Name = trim((string)($site['secretariatContactPerson2'] ?? ''));
          $cp2Phone = trim((string)($site['secretariatPhone2'] ?? ''));
          $cp2WaUrl = !empty($site['secretariatWhatsappUrl2']) && $site['secretariatWhatsappUrl2'] !== '#'
            ? (string)$site['secretariatWhatsappUrl2']
            : format_whatsapp_url($cp2Phone);
        ?>
        <?php if ($cp2Name !== '' || $cp2Phone !== ''): ?>
          <span class="inline-flex flex-wrap items-center gap-1.5 px-3 py-1.5 rounded-2xl sm:rounded-full bg-th-surface-alt border border-th-border text-th-ink/90 font-semibold max-w-full break-words">
            <span>CP <?= e(strtoupper((string)$site['editionLabel'])) ?> (2): <?= e($cp2Name !== '' ? $cp2Name : 'Bu Efi Zuliantika') ?></span>
            <?php if ($cp2Phone !== ''): ?>
              <a href="<?= e($cp2WaUrl) ?>" target="_blank" rel="noopener noreferrer" class="font-mono text-th-accent-ink underline hover:text-th-ink"><?= e($cp2Phone) ?></a>
            <?php endif; ?>
          </span>
        <?php endif; ?>
        <?php if ($isRegistrationActive && $waGroupUrl !== ''): ?>
          <a href="<?= e($waGroupUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-brand-mint text-brand-darker font-heading font-bold hover:bg-brand-mintHover">
            <span><?= e($waGroupLabel) ?></span>
          </a>
        <?php endif; ?>
      </div>
      <p class="text-[11px] text-th-ink-subtle">Sekretariat: <?= e($site['schoolName']) ?></p>
    </div>

    <?php if (!$isRegistrationActive): ?>
      <div class="mt-5 rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-300 dark:border-amber-400/40 px-4 py-3 text-sm text-amber-900 dark:text-amber-200 flex items-center gap-2.5">
        <svg class="w-5 h-5 shrink-0 text-amber-600 dark:text-amber-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>
          <?php if ($regStatus === 'upcoming'): ?>
            <strong>Pendaftaran Segera Dibuka</strong>
          <?php else: ?>
            Pendaftaran peserta baru sedang <strong>ditutup oleh panitia</strong>. Peserta/Koordinator yang sudah terdaftar tetap dapat login ke portal.
          <?php endif; ?>
        </span>
      </div>
    <?php endif; ?>
  </section>

  <!-- Segmented Navigation Tabs -->
  <div class="flex flex-wrap justify-center gap-2 mb-6" role="tablist">
    <button type="button" data-tab="login" class="portal-tab w-full sm:w-auto px-5 py-2.5 rounded-full font-heading font-bold text-xs tracking-wide transition-colors bg-brand-mint text-brand-darker">
      Masuk Portal (Siswa / Guru)
    </button>
    <?php if ($isRegistrationActive): ?>
      <button type="button" data-tab="mandiri" class="portal-tab w-full sm:w-auto px-5 py-2.5 rounded-full font-heading font-bold text-xs tracking-wide transition-colors bg-th-surface text-th-ink-muted hover:text-th-ink border border-th-border">
        Daftar Mandiri
      </button>
      <button type="button" data-tab="kolektif" class="portal-tab w-full sm:w-auto px-5 py-2.5 rounded-full font-heading font-bold text-xs tracking-wide transition-colors bg-th-surface text-th-ink-muted hover:text-th-ink border border-th-border">
        Daftar Kolektif (.xlsx)
      </button>
    <?php endif; ?>
  </div>

  <!-- TAB 1: LOGIN PORTAL -->
  <section id="panel-login" class="portal-panel grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8">
      <h2 class="font-heading font-extrabold text-xl text-th-ink mb-2">Masuk ke Dashboard Portal</h2>
      <p class="text-sm text-th-ink-muted mb-6">
        Gunakan <strong class="text-th-ink">Username / Nomor Pendaftaran</strong> (contoh: <code class="text-th-accent-ink">kpb270001</code> atau <code class="text-th-accent-ink">KPB-2027-0001</code>) untuk Peserta Mandiri &amp; Kolektif, atau username Koordinator Sekolah.
      </p>

      <div id="login-error" class="hidden mb-4 rounded-xl bg-red-50 dark:bg-rose-500/15 border border-red-200 dark:border-rose-400/40 px-4 py-3 text-sm text-red-700 dark:text-rose-200"></div>

      <form id="form-login" class="space-y-4">
        <div>
          <label for="login-username" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">
            Username / Nomor Pendaftaran
          </label>
          <input id="login-username" type="text" required autocomplete="username" placeholder="Contoh: kpb270001 / KPB-2027-0001 / koor_sd1" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
        </div>

        <div>
          <label for="login-password" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">
            Password Portal
          </label>
          <div class="relative">
            <input id="login-password" type="password" required autocomplete="current-password" placeholder="Masukkan password portal" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            <button type="button" data-toggle-password="login-password" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink transition-colors">
              <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
            </button>
          </div>
        </div>

        <button id="btn-login-submit" type="submit" class="ux-btn w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-sm tracking-wide shadow-lg shadow-brand-mint/20">
          Masuk Dashboard
        </button>
      </form>

      <!-- Anda belum daftar? Daftar Sekarang -->
      <?php if ($isRegistrationActive): ?>
        <div class="mt-6 pt-5 border-t border-th-border text-center">
          <p class="text-sm text-th-ink-muted">
            Anda belum daftar?
            <button id="btn-toggle-register-options" type="button" class="font-heading font-bold text-th-accent-ink hover:underline ml-1">
              Daftar Sekarang
            </button>
          </p>

          <div id="register-choice-box" class="hidden mt-4 p-4 rounded-xl bg-th-surface-alt/85 border border-brand-mint/40 space-y-3">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-ink/80">Pilih Jalur Pendaftaran KOMPAKBIMA</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <button type="button" data-goto-tab="mandiri" class="ux-btn inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs">
                Daftar Mandiri (Perorangan)
              </button>
              <button type="button" data-goto-tab="kolektif" class="ux-btn inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-th-surface hover:bg-th-hover text-th-ink border border-th-border-strong font-heading font-bold text-xs">
                Daftar Kolektif Sekolah (.xlsx)
              </button>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="mt-6 pt-5 border-t border-th-border text-center">
          <p class="text-xs font-semibold text-amber-800 dark:text-amber-300">
            <?= $regStatus === 'upcoming' ? 'Pendaftaran Segera Dibuka.' : 'Pendaftaran peserta baru saat ini ditutup.' ?>
          </p>
        </div>
      <?php endif; ?>
    </div>

    <aside class="lg:col-span-5 rounded-2xl bg-th-surface/85 dark:bg-th-surface/60 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-7 space-y-5">
      <div>
        <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1">Panduan Cepat Portal</p>
        <h3 class="font-heading font-extrabold text-lg text-th-ink">Alur Peserta &amp; Koordinator</h3>
      </div>

      <ol class="space-y-3 text-xs sm:text-sm text-th-ink-muted">
        <li class="flex items-start gap-3">
          <span class="w-6 h-6 rounded-full bg-brand-mint text-brand-darker font-heading font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
          <span><strong class="text-th-ink">Daftar Mandiri / Kolektif:</strong> isi formulir atau unggah Excel template sekolah untuk memperoleh Username, Password &amp; Bukti PDF.</span>
        </li>
        <li class="flex items-start gap-3">
          <span class="w-6 h-6 rounded-full bg-brand-mint text-brand-darker font-heading font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
          <span><strong class="text-th-ink">Unggah Bukti Bayar:</strong> setelah unggah bukti pembayaran, <strong class="text-th-accent-ink">Kartu &amp; Nomor Tes CBT</strong> langsung dapat diunduh.</span>
        </li>
        <li class="flex items-start gap-3">
          <span class="w-6 h-6 rounded-full bg-brand-mint text-brand-darker font-heading font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
          <span><strong class="text-th-ink">Cetak Bukti, Verifikasi &amp; Pengumuman:</strong> bawa print out PDF &amp; siapkan uang pendaftaran saat Verifikasi Data, lalu pantau hasil nilai, juara 1–3, &amp; status <strong class="text-th-accent-ink">Golden Ticket (Kuota 50% Pendaftar)</strong> di dashboard akun.</span>
        </li>
      </ol>

      <?php if ($isRegistrationActive): ?>
        <div class="pt-4 border-t border-th-border flex flex-col sm:flex-row lg:flex-col gap-2.5">
          <button type="button" data-goto-tab="mandiri" class="ux-btn w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-brand-mint/15 hover:bg-brand-mint/25 border border-brand-mint/40 text-xs font-heading font-bold text-th-accent-ink">
            Pendaftaran Mandiri (1 Siswa)
          </button>
          <button type="button" data-goto-tab="kolektif" class="ux-btn w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink">
            Pendaftaran Kolektif Guru (.xlsx)
          </button>
        </div>
      <?php endif; ?>
    </aside>
  </section>

  <?php if ($isRegistrationActive): ?>
    <!-- TAB 2: DAFTAR MANDIRI -->
    <section id="panel-mandiri" class="portal-panel hidden rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8">
      <div id="mandiri-form-container">
        <div class="mb-6">
          <h2 class="font-heading font-extrabold text-xl text-th-ink mb-1">Formulir Pendaftaran Mandiri</h2>
          <p class="text-sm text-th-ink-muted">
            Diisi untuk 1 peserta perorangan. Setelah mengirim formulir, PDF <strong class="text-th-ink">Bukti Pendaftaran</strong> beserta Username &amp; Password portal akan terunduh otomatis.
          </p>
        </div>

        <div id="mandiri-error" class="hidden mb-4 rounded-xl bg-red-50 dark:bg-rose-500/15 border border-red-200 dark:border-rose-400/40 px-4 py-3 text-sm text-red-700 dark:text-rose-200"></div>

        <form id="form-mandiri" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="m-nama" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Nama Lengkap Peserta *</label>
              <input id="m-nama" type="text" required placeholder="Nama lengkap sesuai akta/rapor" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
            <div>
              <label for="m-sekolah" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Asal Sekolah (MI / SD) *</label>
              <input id="m-sekolah" type="text" required placeholder="Contoh: MI Darul Huda Karangrejo" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="m-tempat-lahir" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Tempat Lahir *</label>
              <input id="m-tempat-lahir" type="text" required placeholder="Contoh: Tulungagung" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
            <div>
              <label for="m-tanggal-lahir" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Tanggal Lahir *</label>
              <input id="m-tanggal-lahir" type="date" required max="2025-12-31" min="2005-01-01" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink focus:outline-none focus:border-brand-mint" />
            </div>
          </div>

          <div>
            <label for="m-alamat" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Alamat Lengkap Rumah *</label>
            <textarea id="m-alamat" rows="2" required placeholder="Dusun/Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint"></textarea>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="m-pj" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Nama Orang Tua / Guru Penanggung Jawab *</label>
              <input id="m-pj" type="text" required placeholder="Nama lengkap orang tua / guru pendamping" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
            <div>
              <label for="m-hp" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">No. HP / WhatsApp Penanggung Jawab *</label>
              <input id="m-hp" type="tel" required placeholder="Contoh: 081234567890" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
          </div>

          <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4">
            <label for="m-proof" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1.5">
              Bukti Pembayaran (<?= e($kompakbimaFee) ?> — Bisa diisi nanti setelah membayar)
            </label>
            <p class="text-xs text-th-ink-muted mb-3">
              Format JPG, PNG, atau PDF maksimal 2,5 MB. Jika belum melakukan pembayaran, kosongkan kolom ini lalu unggah menyusul lewat Dashboard Peserta.
            </p>
            <input id="m-proof" type="file" accept="image/jpeg,image/png,application/pdf" class="block w-full text-xs text-th-ink-muted file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-mint file:text-brand-darker hover:file:bg-brand-mintHover cursor-pointer" />
            <p id="m-proof-name" class="mt-2 text-xs text-th-accent-ink hidden"></p>
          </div>

          <button id="btn-mandiri-submit" type="submit" <?= !$settings['registrationOpen'] ? 'disabled' : '' ?> class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-50 text-brand-darker font-heading font-extrabold text-sm tracking-wide transition-colors shadow-lg shadow-brand-mint/20">
            Daftar &amp; Unduh Bukti Pendaftaran (PDF)
          </button>
        </form>
      </div>

      <!-- Hasil Sukses Mandiri -->
      <div id="mandiri-success" class="hidden space-y-5"></div>
    </section>

    <!-- TAB 3: DAFTAR KOLEKTIF -->
    <section id="panel-kolektif" class="portal-panel hidden rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8">
      <div id="kolektif-form-container">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
          <div>
            <h2 class="font-heading font-extrabold text-xl text-th-ink mb-1">Pendaftaran Kolektif Sekolah (.xlsx)</h2>
            <p class="text-sm text-th-ink-muted">
              Khusus Guru / Koordinator Sekolah untuk mendaftarkan banyak siswa sekaligus menggunakan template Excel resmi.
            </p>
          </div>
          <button id="btn-download-template" type="button" class="w-full sm:w-auto justify-center inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover text-th-ink border border-th-border-strong font-heading font-bold text-xs shrink-0 transition-colors">
            <svg class="w-4 h-4 text-th-accent-ink" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Unduh Template Excel (.xlsx)
          </button>
        </div>

        <div id="kolektif-error" class="hidden mb-4 rounded-xl bg-red-50 dark:bg-rose-500/15 border border-red-200 dark:border-rose-400/40 px-4 py-3 text-sm text-red-700 dark:text-rose-200"></div>

        <form id="form-kolektif" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label for="k-guru" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Nama Guru Penanggung Jawab *</label>
              <input id="k-guru" type="text" required placeholder="Nama guru koordinator" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
            <div>
              <label for="k-sekolah" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Asal Sekolah / MI *</label>
              <input id="k-sekolah" type="text" required placeholder="Contoh: MIN 1 Tulungagung" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
            <div>
              <label for="k-hp" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">No. HP / WhatsApp Guru *</label>
              <input id="k-hp" type="tel" required placeholder="Contoh: 081234567890" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="k-username" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Username Koordinator Diinginkan (Opsional)</label>
              <input id="k-username" type="text" placeholder="Kosongkan untuk dibuatkan otomatis" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
            </div>
            <div>
              <label for="k-password" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1.5">Password Koordinator (Min. 6 karakter, Opsional)</label>
              <div class="relative">
                <input id="k-password" type="password" minlength="6" placeholder="Kosongkan untuk dibuatkan otomatis" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink placeholder:text-th-ink-subtle focus:outline-none focus:border-brand-mint" />
                <button type="button" data-toggle-password="k-password" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink transition-colors">
                  <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                  <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
                </button>
              </div>
            </div>
          </div>

          <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4">
            <label for="k-xlsx" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1.5">
              Unggah File Excel Peserta Kolektif (.xlsx) *
            </label>
            <p class="text-xs text-th-ink-muted mb-3">
              Gunakan template resmi agar kolom Nama, Alamat, Tempat Lahir, Tanggal Lahir (YYYY-MM-DD), Asal Sekolah, PJ, dan No. HP terbaca otomatis.
            </p>
            <input id="k-xlsx" type="file" accept=".xlsx,.xls" class="block w-full text-xs text-th-ink-muted file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-mint file:text-brand-darker hover:file:bg-brand-mintHover cursor-pointer" />
          </div>

          <div id="kolektif-preview-box" class="hidden space-y-3"></div>

          <button id="btn-kolektif-submit" type="submit" disabled class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-50 text-brand-darker font-heading font-extrabold text-sm tracking-wide transition-colors shadow-lg shadow-brand-mint/20">
            Daftarkan Kolektif &amp; Unduh PDF (Halaman 1 PJ + Bukti Siswa)
          </button>
        </form>
      </div>

      <!-- Hasil Sukses Kolektif -->
      <div id="kolektif-success" class="hidden space-y-6"></div>
    </section>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var U = window.KompakbimaUtils;
  var registrationOpen = <?= json_encode((bool)$settings['registrationOpen']) ?>;
  var verificationLabel = <?= json_encode((string)$settings['verificationPeriodLabel']) ?>;

  var tabs = document.querySelectorAll('.portal-tab');
  var panels = {
    login: document.getElementById('panel-login'),
    mandiri: document.getElementById('panel-mandiri'),
    kolektif: document.getElementById('panel-kolektif')
  };

  function switchTab(name) {
    Object.keys(panels).forEach(function (k) {
      var p = panels[k];
      if (!p) return;
      var active = k === name;
      p.classList.toggle('hidden', !active);
      if (active) {
        p.classList.remove('ux-fade-slide');
        void p.offsetWidth;
        p.classList.add('ux-fade-slide');
      }
    });
    tabs.forEach(function (btn) {
      var active = btn.getAttribute('data-tab') === name;
      btn.className = 'portal-tab w-full sm:w-auto px-5 py-2.5 rounded-full font-heading font-bold text-xs tracking-wide transition-colors ' +
        (active ? 'bg-brand-mint text-brand-darker' : 'bg-th-surface text-th-ink-muted hover:text-th-ink border border-th-border');
    });
  }

  tabs.forEach(function (btn) {
    btn.addEventListener('click', function () {
      switchTab(btn.getAttribute('data-tab'));
    });
  });

  var toggleChoiceBtn = document.getElementById('btn-toggle-register-options');
  var choiceBox = document.getElementById('register-choice-box');
  if (toggleChoiceBtn && choiceBox) {
    toggleChoiceBtn.addEventListener('click', function () {
      var opening = choiceBox.classList.contains('hidden');
      choiceBox.classList.toggle('hidden', !opening);
      if (opening) {
        choiceBox.classList.remove('ux-fade-slide');
        void choiceBox.offsetWidth;
        choiceBox.classList.add('ux-fade-slide');
      }
    });
  }

  document.querySelectorAll('[data-goto-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      switchTab(btn.getAttribute('data-goto-tab'));
    });
  });

  var bannerLogoutBtn = document.getElementById('btn-banner-logout');
  if (bannerLogoutBtn) {
    bannerLogoutBtn.addEventListener('click', async function () {
      try {
        await U.apiFetch('/api/kompakbima/logout', { method: 'POST' });
        window.location.reload();
      } catch (err) {
        window.location.reload();
      }
    });
  }

  // ---- TAB LOGIN ----
  var loginForm = document.getElementById('form-login');
  var loginError = document.getElementById('login-error');
  loginForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    loginError.classList.add('hidden');
    var btn = document.getElementById('btn-login-submit');
    btn.disabled = true;
    btn.textContent = 'Memproses...';
    try {
      var res = await U.apiFetch('/api/kompakbima/login', {
        method: 'POST',
        body: JSON.stringify({
          username: document.getElementById('login-username').value.trim(),
          password: document.getElementById('login-password').value
        })
      });
      window.location.href = U.appUrl(res.role === 'koordinator' ? '/kompakbima/koordinator' : '/kompakbima/peserta');
    } catch (err) {
      loginError.textContent = err.message;
      loginError.classList.remove('hidden');
      btn.disabled = false;
      btn.textContent = 'Masuk Dashboard';
    }
  });

  // ---- TAB MANDIRI ----
  var pendingMandiriProof = null;
  var lastMandiriReceipt = null;
  var mProofInput = document.getElementById('m-proof');
  var mProofName = document.getElementById('m-proof-name');
  var mandiriError = document.getElementById('mandiri-error');
  var formMandiri = document.getElementById('form-mandiri');

  if (mProofInput) {
    mProofInput.addEventListener('change', async function () {
      mandiriError.classList.add('hidden');
      var file = mProofInput.files && mProofInput.files[0];
      if (!file) {
        pendingMandiriProof = null;
        mProofName.classList.add('hidden');
        return;
      }
      try {
        pendingMandiriProof = await U.readPaymentProofFile(file);
        mProofName.textContent = 'File siap diunggah: ' + pendingMandiriProof.fileName;
        mProofName.classList.remove('hidden');
      } catch (err) {
        pendingMandiriProof = null;
        mProofInput.value = '';
        mProofName.classList.add('hidden');
        mandiriError.textContent = err.message;
        mandiriError.classList.remove('hidden');
      }
    });
  }

  if (formMandiri) {
    formMandiri.addEventListener('submit', async function (e) {
      e.preventDefault();
      if (!registrationOpen) return;
      mandiriError.classList.add('hidden');
      var btn = document.getElementById('btn-mandiri-submit');
      btn.disabled = true;
      btn.textContent = 'Mendaftarkan...';

    try {
      var res = await U.apiFetch('/api/kompakbima/register/mandiri', {
        method: 'POST',
        body: JSON.stringify({
          biodata: {
            nama: document.getElementById('m-nama').value.trim(),
            asalSekolah: document.getElementById('m-sekolah').value.trim(),
            tempatLahir: document.getElementById('m-tempat-lahir').value.trim(),
            tanggalLahir: document.getElementById('m-tanggal-lahir').value,
            alamat: document.getElementById('m-alamat').value.trim(),
            namaPenanggungJawab: document.getElementById('m-pj').value.trim(),
            noHpPenanggungJawab: document.getElementById('m-hp').value.trim()
          },
          paymentProof: pendingMandiriProof
        })
      });

      lastMandiriReceipt = res.receipt;
      var p = res.receipt.participant;
      var pass = res.receipt.initialPortalPassword;

      try {
        await U.downloadRegistrationProofPdf(
          [{ participant: p, initialPassword: pass }],
          'Bukti-Pendaftaran-' + p.registrationCode + '.pdf'
        );
      } catch (pdfErr) {}

      document.getElementById('mandiri-form-container').classList.add('hidden');
      var successEl = document.getElementById('mandiri-success');
      successEl.classList.remove('hidden');
      successEl.innerHTML =
        '<div class="rounded-xl bg-brand-mint/15 border border-brand-mint/40 p-5">' +
          '<h3 class="font-heading font-extrabold text-lg text-th-accent-ink mb-1">Pendaftaran Mandiri Berhasil!</h3>' +
          '<p class="text-sm text-th-ink/90">File PDF <strong>Bukti Pendaftaran (' + U.escapeHtml(p.registrationCode) + ')</strong> otomatis diunduh. Jika menggunakan HP, silakan cek <strong>Notification Bar HP</strong> atau buka folder <strong>Download / Unduhan</strong>.</p>' +
        '</div>' +
        '<div class="rounded-xl bg-th-surface-alt border border-th-border-strong p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">' +
          '<div><p class="text-xs text-th-ink-muted">Nomor Pendaftaran</p><p class="font-heading font-black text-base text-th-ink mt-0.5"><strong>' + U.escapeHtml(p.registrationCode) + '</strong></p></div>' +
          '<div><p class="text-xs text-th-ink-muted">Username Portal</p><p class="font-heading font-black text-base text-th-accent-ink mt-0.5"><strong>' + U.escapeHtml(p.portalUsername) + '</strong></p></div>' +
          '<div><p class="text-xs text-th-ink-muted">Password Portal</p><p class="font-heading font-black text-base text-th-accent-ink mt-0.5"><strong>' + U.escapeHtml(pass) + '</strong></p></div>' +
        '</div>' +
        '<div class="rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-300 dark:border-amber-400/40 p-4 text-xs sm:text-sm text-amber-900 dark:text-amber-100 space-y-1.5">' +
          '<p class="font-heading font-bold text-amber-800 dark:text-amber-300">PERINGATAN PENTING — JANGAN SAMPAI HILANG &amp; WAJIB DICETAK!</p>' +
          '<p>1. Simpan lembar bukti ini karena memuat <strong>informasi login akun</strong> &amp; <strong>pengumuman hasil tes / Golden Ticket (Kuota 50% Pendaftar)</strong> ada di dalam akun tersebut.</p>' +
          '<p>2. <strong>CETAK (Print) Bukti Pendaftaran ini</strong> untuk dibawa bersama uang pendaftaran saat Verifikasi Data pada jadwal: <strong>' + U.escapeHtml(verificationLabel) + '</strong>.</p>' +
        '</div>' +
        '<div class="flex flex-wrap gap-3">' +
          '<button id="btn-mandiri-redownload" type="button" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs transition-colors">Unduh Ulang Bukti Pendaftaran (PDF)</button>' +
          '<a href="' + U.escapeHtml(U.appUrl('/kompakbima/peserta')) + '" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs transition-colors">Lanjut ke Dashboard Peserta</a>' +
        '</div>';

      document.getElementById('btn-mandiri-redownload').addEventListener('click', async function () {
        if (!lastMandiriReceipt) return;
        await U.downloadRegistrationProofPdf(
          [{ participant: lastMandiriReceipt.participant, initialPassword: lastMandiriReceipt.initialPortalPassword }],
          'Bukti-Pendaftaran-' + lastMandiriReceipt.participant.registrationCode + '.pdf'
        );
      });
    } catch (err) {
      mandiriError.textContent = err.message;
      mandiriError.classList.remove('hidden');
      btn.disabled = !registrationOpen;
      btn.textContent = 'Daftar & Unduh Bukti Pendaftaran (PDF)';
    }
    });
  }

  // ---- TAB KOLEKTIF ----
  var parsedKolektifRows = [];
  var lastKolektifResult = null;
  var kolektifError = document.getElementById('kolektif-error');
  var kolektifPreviewBox = document.getElementById('kolektif-preview-box');
  var btnKolektifSubmit = document.getElementById('btn-kolektif-submit');
  var btnDownloadTemplate = document.getElementById('btn-download-template');
  var kXlsxInput = document.getElementById('k-xlsx');
  var formKolektif = document.getElementById('form-kolektif');

  if (btnDownloadTemplate) {
    btnDownloadTemplate.addEventListener('click', function () {
      U.downloadKolektifTemplate();
    });
  }

  if (kXlsxInput) {
    kXlsxInput.addEventListener('change', async function (e) {
    kolektifError.classList.add('hidden');
    kolektifPreviewBox.classList.add('hidden');
    parsedKolektifRows = [];
    btnKolektifSubmit.disabled = true;

    var file = e.target.files && e.target.files[0];
    if (!file) return;

    try {
      var res = await U.parseKolektifExcel(
        file,
        document.getElementById('k-sekolah').value.trim(),
        document.getElementById('k-guru').value.trim(),
        document.getElementById('k-hp').value.trim()
      );
      if (res.errors.length > 0) {
        kolektifError.innerHTML = res.errors.map(U.escapeHtml).join('<br/>');
        kolektifError.classList.remove('hidden');
      }
      if (res.rows.length > 0) {
        parsedKolektifRows = res.rows;
        btnKolektifSubmit.disabled = !registrationOpen;
        var previewRows = res.rows.slice(0, 8).map(function (r, idx) {
          return '<tr class="border-b border-th-border">' +
            '<td class="py-2 px-3">' + (idx + 1) + '</td>' +
            '<td class="py-2 px-3 font-semibold text-th-ink">' + U.escapeHtml(r.nama) + '</td>' +
            '<td class="py-2 px-3">' + U.escapeHtml(U.formatTtlDisplay(r.tempatLahir, r.tanggalLahir)) + '</td>' +
            '<td class="py-2 px-3">' + U.escapeHtml(r.asalSekolah) + '</td>' +
          '</tr>';
        }).join('');
        var previewCards = res.rows.slice(0, 8).map(function (r, idx) {
          return '<div class="rounded-xl border border-th-border bg-th-surface-alt/70 p-3 text-xs space-y-1">' +
            '<p class="font-semibold text-th-ink">' + (idx + 1) + '. ' + U.escapeHtml(r.nama) + '</p>' +
            '<p class="text-th-ink-muted">' + U.escapeHtml(U.formatTtlDisplay(r.tempatLahir, r.tanggalLahir)) + ' · ' + U.escapeHtml(r.asalSekolah) + '</p>' +
          '</div>';
        }).join('');
        kolektifPreviewBox.innerHTML =
          '<p class="text-xs font-heading font-bold text-th-accent-ink">Pratinjau Data Terbaca: ' + res.rows.length + ' siswa siap didaftarkan</p>' +
          '<div class="hidden sm:block rounded-xl border border-th-border bg-th-surface-alt/70 overflow-hidden">' +
            '<table class="w-full text-left text-xs text-th-ink-muted">' +
              '<thead class="bg-th-hover text-th-ink font-heading"><tr><th class="py-2 px-3">#</th><th class="py-2 px-3">Nama Siswa</th><th class="py-2 px-3">TTL</th><th class="py-2 px-3">Asal Sekolah</th></tr></thead>' +
              '<tbody>' + previewRows + '</tbody>' +
            '</table>' +
          '</div>' +
          '<div class="sm:hidden space-y-2">' + previewCards + '</div>' +
          (res.rows.length > 8 ? '<p class="text-[11px] text-th-ink-subtle">... dan ' + (res.rows.length - 8) + ' siswa lainnya.</p>' : '');
        kolektifPreviewBox.classList.remove('hidden');
      }
    } catch (err) {
      kolektifError.textContent = err.message;
      kolektifError.classList.remove('hidden');
    }
    });
  }

  if (formKolektif) {
    formKolektif.addEventListener('submit', async function (e) {
    e.preventDefault();
    if (!registrationOpen || parsedKolektifRows.length === 0) return;
    kolektifError.classList.add('hidden');
    btnKolektifSubmit.disabled = true;
    btnKolektifSubmit.textContent = 'Mendaftarkan ' + parsedKolektifRows.length + ' siswa...';

    try {
      var res = await U.apiFetch('/api/kompakbima/register/kolektif', {
        method: 'POST',
        body: JSON.stringify({
          namaGuru: document.getElementById('k-guru').value.trim(),
          asalSekolah: document.getElementById('k-sekolah').value.trim(),
          noHpGuru: document.getElementById('k-hp').value.trim(),
          preferredUsername: document.getElementById('k-username').value.trim(),
          customPassword: document.getElementById('k-password').value,
          rows: parsedKolektifRows
        })
      });

      lastKolektifResult = res;
      var coordHeader = {
        namaGuru: res.coordinator.namaGuru,
        asalSekolah: res.coordinator.asalSekolah,
        noHpGuru: res.coordinator.noHpGuru,
        coordinatorUsername: res.coordinatorUsername,
        coordinatorPassword: res.coordinatorPassword
      };
      var pdfItems = res.receipts.map(function (r) {
        return { participant: r.participant, initialPassword: r.initialPortalPassword };
      });
      var safeSchool = (res.coordinator.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');

      try {
        await U.downloadRegistrationProofPdf(
          pdfItems,
          'Bukti-Pendaftaran-Kolektif-' + safeSchool + '.pdf',
          coordHeader
        );
      } catch (pdfErr) {}

      document.getElementById('kolektif-form-container').classList.add('hidden');
      var successEl = document.getElementById('kolektif-success');
      successEl.classList.remove('hidden');

      var studentRowsHtml = res.receipts.map(function (r, idx) {
        return '<tr class="border-b border-th-border">' +
          '<td class="py-2 px-3">' + (idx + 1) + '</td>' +
          '<td class="py-2 px-3 font-bold text-th-ink">' + U.escapeHtml(r.participant.registrationCode) + '</td>' +
          '<td class="py-2 px-3 text-th-ink">' + U.escapeHtml(r.participant.nama) + '</td>' +
          '<td class="py-2 px-3 font-bold text-th-accent-ink">' + U.escapeHtml(r.participant.portalUsername) + '</td>' +
          '<td class="py-2 px-3 font-bold text-th-accent-ink">' + U.escapeHtml(r.initialPortalPassword) + '</td>' +
        '</tr>';
      }).join('');

      var studentCardsHtml = res.receipts.map(function (r, idx) {
        return '<div class="rounded-xl border border-th-border bg-th-surface-alt/70 p-3.5 text-xs space-y-1">' +
          '<div class="flex items-center justify-between gap-2">' +
            '<span class="font-bold text-th-ink">' + (idx + 1) + '. ' + U.escapeHtml(r.participant.nama) + '</span>' +
            '<span class="font-mono font-bold text-th-ink-muted">' + U.escapeHtml(r.participant.registrationCode) + '</span>' +
          '</div>' +
          '<p class="text-th-ink-muted">User: <strong class="text-th-accent-ink">' + U.escapeHtml(r.participant.portalUsername) + '</strong> · Pass: <strong class="text-th-accent-ink">' + U.escapeHtml(r.initialPortalPassword) + '</strong></p>' +
        '</div>';
      }).join('');

      successEl.innerHTML =
        '<div class="rounded-xl bg-brand-mint/15 border border-brand-mint/40 p-5">' +
          '<h3 class="font-heading font-extrabold text-lg text-th-accent-ink mb-1">Pendaftaran Kolektif Berhasil (' + res.receipts.length + ' Siswa)!</h3>' +
          '<p class="text-sm text-th-ink/90">File PDF kolektif otomatis terunduh (Halaman 1 khusus Kredensial Login Guru Penanggung Jawab, Halaman 2 dst Bukti Pendaftaran masing-masing siswa). Cek Notification Bar HP / folder Download Anda.</p>' +
        '</div>' +
        '<div class="rounded-xl bg-th-surface-alt border border-th-border-strong p-5">' +
          '<p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-3">Kredensial Login Guru Penanggung Jawab (Koordinator Sekolah)</p>' +
          '<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">' +
            '<div><p class="text-xs text-th-ink-muted">Sekolah</p><p class="font-bold text-th-ink">' + U.escapeHtml(res.coordinator.asalSekolah) + '</p></div>' +
            '<div><p class="text-xs text-th-ink-muted">Username Koordinator</p><p class="font-black text-th-accent-ink"><strong>' + U.escapeHtml(res.coordinatorUsername) + '</strong></p></div>' +
            '<div><p class="text-xs text-th-ink-muted">Password Koordinator</p><p class="font-black text-th-accent-ink"><strong>' + U.escapeHtml(res.coordinatorPassword) + '</strong></p></div>' +
          '</div>' +
        '</div>' +
        '<div class="flex flex-wrap gap-3">' +
          '<button id="btn-k-pdf-all" type="button" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Unduh Ulang PDF Kolektif</button>' +
          '<button id="btn-k-pdf-pj" type="button" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Unduh Kredensial PJ (PDF)</button>' +
          '<button id="btn-k-xlsx-acc" type="button" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Unduh Rekap Akun Siswa (.xlsx)</button>' +
          '<a href="' + U.escapeHtml(U.appUrl('/kompakbima/koordinator')) + '" class="w-full sm:w-auto text-center px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Buka Dashboard Koordinator</a>' +
        '</div>' +
        '<div class="hidden sm:block rounded-xl border border-th-border bg-th-surface-alt/70 overflow-hidden">' +
          '<table class="w-full text-left text-xs text-th-ink-muted">' +
            '<thead class="bg-th-hover text-th-ink font-heading"><tr><th class="py-2.5 px-3">#</th><th class="py-2.5 px-3">No. Daftar</th><th class="py-2.5 px-3">Nama Peserta</th><th class="py-2.5 px-3">Username</th><th class="py-2.5 px-3">Password</th></tr></thead>' +
            '<tbody>' + studentRowsHtml + '</tbody>' +
          '</table>' +
        '</div>' +
        '<div class="sm:hidden space-y-2.5">' + studentCardsHtml + '</div>';

      document.getElementById('btn-k-pdf-all').addEventListener('click', async function () {
        if (!lastKolektifResult) return;
        await U.downloadRegistrationProofPdf(
          lastKolektifResult.receipts.map(function (r) {
            return { participant: r.participant, initialPassword: r.initialPortalPassword };
          }),
          'Bukti-Pendaftaran-Kolektif-' + safeSchool + '.pdf',
          coordHeader
        );
      });
      document.getElementById('btn-k-pdf-pj').addEventListener('click', async function () {
        await U.downloadCoordinatorCredentialPdf(coordHeader, lastKolektifResult.receipts.length);
      });
      document.getElementById('btn-k-xlsx-acc').addEventListener('click', function () {
        U.downloadCollectiveAccountsExcel(lastKolektifResult.receipts, lastKolektifResult.coordinator.asalSekolah);
      });
    } catch (err) {
      kolektifError.textContent = err.message;
      kolektifError.classList.remove('hidden');
      btnKolektifSubmit.disabled = false;
      btnKolektifSubmit.textContent = 'Daftarkan Kolektif & Unduh PDF (Halaman 1 PJ + Bukti Siswa)';
    }
    });
  }
});
</script>

<?php require __DIR__ . '/../layouts/bottom.php'; ?>
