<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$events = $events ?? [];
$actionUrl = app_url($formActionBase ?? '/ultraman.php');
$nextMiladNum = (int)($site['miladNumber'] ?? 31) + 1;

$tabs = [
    'overview' => 'Ringkasan',
    'milad'    => 'Set Milad & Beranda',
    'events'   => 'Kelola Event (' . count($events) . ')',
    'juknis'   => 'Link Juknis & Brosur',
    'contacts' => 'CP & Grup WA',
    'system'   => 'Sistem & Sub-Portal',
];

require __DIR__ . '/../layouts/top.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <!-- Standalone Master Webmaster Top Bar -->
  <header class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-6 border-b border-th-border">
    <div class="flex items-center gap-3 min-w-0">
      <?= render_madrasah_logo_blob('w-10 h-10 shrink-0') ?>
      <div class="min-w-0">
        <p class="font-heading font-black text-sm sm:text-base text-th-ink tracking-tight truncate">
          Ultraman Webmaster
        </p>
        <p class="text-[11px] font-heading font-semibold text-th-accent-ink uppercase tracking-wider truncate">
          Master Admin Utama · <?= e($site['editionLabel']) ?>
        </p>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <div role="group" aria-label="Pilih tema tampilan" class="inline-flex items-center p-0.5 rounded-full bg-th-surface border border-th-border shadow-sm dark:shadow-none shrink-0">
        <button type="button" data-theme-mode="auto" title="Mode Auto (Ikuti Perangkat)" aria-label="Mode Auto (Ikuti Perangkat)" aria-pressed="false" class="inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
          <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4"/></svg>
          <span class="hidden sm:inline">Auto</span>
        </button>
        <button type="button" data-theme-mode="light" title="Mode Terang (Light)" aria-label="Mode Terang (Light)" aria-pressed="false" class="inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
          <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/></svg>
        </button>
        <button type="button" data-theme-mode="dark" title="Mode Gelap (Dark)" aria-label="Mode Gelap (Dark)" aria-pressed="false" class="inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full font-heading font-bold text-[11px] whitespace-nowrap shrink-0 transition-colors text-th-ink-muted hover:text-th-ink">
          <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        </button>
      </div>

      <a href="<?= e(app_url('/')) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink-muted hover:text-th-accent-ink transition-colors whitespace-nowrap">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        <span>Lihat Website</span>
      </a>

      <?php if ($isAuthenticated): ?>
        <form method="post" action="<?= e($actionUrl) ?>" class="inline">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="logout" />
          <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs transition-colors whitespace-nowrap">
            Keluar (<?= e($webmasterUser) ?>)
          </button>
        </form>
      <?php endif; ?>
    </div>
  </header>

  <!-- Flash Notification -->
  <?php if (!empty($flash)): ?>
    <div class="mb-6 rounded-xl px-5 py-3.5 text-sm border <?= ($flash['type'] ?? '') === 'error'
      ? 'bg-red-50 dark:bg-rose-500/15 border-red-200 dark:border-rose-400/40 text-red-700 dark:text-rose-200'
      : 'bg-brand-mint/15 border-brand-mint/45 text-th-accent-ink font-semibold' ?>">
      <?= e((string)($flash['message'] ?? '')) ?>
    </div>
  <?php endif; ?>

  <?php if (!$isAuthenticated && !$isClaimed): ?>
    <!-- FIRST-RUN WEBMASTER CLAIM -->
    <section class="max-w-md mx-auto rounded-2xl bg-th-surface/95 dark:bg-th-surface/80 border border-th-border shadow-lg p-6 sm:p-8 mt-6">
      <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1">Aktivasi Perdana Webmaster</p>
      <h1 class="font-heading font-black text-2xl text-th-ink mb-2">Buat Akun Ultraman Webmaster</h1>
      <p class="text-xs text-th-ink-muted leading-relaxed mb-6">
        Belum ada password Webmaster yang disetel di <code class="text-th-accent-ink">.env</code> maupun penyimpanan lokal. Silakan buat akun Webmaster pertama kali untuk mengunci dashboard manajemen ini.
      </p>

      <form method="post" action="<?= e($actionUrl) ?>" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
        <input type="hidden" name="action" value="claim_webmaster" />

        <div>
          <label for="wm-claim-user" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Username Webmaster *</label>
          <input id="wm-claim-user" name="username" type="text" required value="<?= e($webmasterUser ?: 'ultraman') ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink" />
        </div>

        <div>
          <label for="wm-claim-pass" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Password Baru (Min. 6 Karakter) *</label>
          <div class="relative">
            <input id="wm-claim-pass" name="password" type="password" required minlength="6" placeholder="Masukkan password webmaster" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink" />
            <button type="button" data-toggle-password="wm-claim-pass" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink">
              <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
            </button>
          </div>
        </div>

        <div>
          <label for="wm-claim-confirm" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Ulangi Password *</label>
          <div class="relative">
            <input id="wm-claim-confirm" name="password_confirm" type="password" required minlength="6" placeholder="Ketik ulang password" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink" />
            <button type="button" data-toggle-password="wm-claim-confirm" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink">
              <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="w-full py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-sm transition-colors shadow-lg shadow-brand-mint/20">
          Simpan &amp; Aktifkan Webmaster
        </button>
      </form>
    </section>

  <?php elseif (!$isAuthenticated): ?>
    <!-- LOGIN WEBMASTER -->
    <section class="max-w-md mx-auto rounded-2xl bg-th-surface/95 dark:bg-th-surface/80 border border-th-border shadow-lg p-6 sm:p-8 mt-6">
      <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1">Admin Webmaster · Ultraman</p>
      <h1 class="font-heading font-black text-2xl text-th-ink mb-2">Masuk Dashboard Webmaster</h1>
      <p class="text-xs text-th-ink-muted leading-relaxed mb-6">
        Kelola edisi Milad tahunan, tambah/kurangi event lomba, buka/tutup pendaftaran &amp; pelaksanaan, link Juknis PDF, serta Contact Person &amp; Grup WhatsApp.
      </p>

      <form method="post" action="<?= e($actionUrl) ?>" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
        <input type="hidden" name="action" value="login" />

        <div>
          <label for="wm-login-user" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Username Webmaster</label>
          <input id="wm-login-user" name="username" type="text" required autocomplete="username" value="<?= e($webmasterUser ?: 'ultraman') ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink" />
        </div>

        <div>
          <label for="wm-login-pass" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Password Webmaster</label>
          <div class="relative">
            <input id="wm-login-pass" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password webmaster" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink" />
            <button type="button" data-toggle-password="wm-login-pass" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink">
              <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="w-full py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-sm transition-colors shadow-lg shadow-brand-mint/20">
          Masuk Ultraman Dashboard
        </button>
      </form>
    </section>

  <?php else: ?>
    <!-- DASHBOARD WEBMASTER HEADER -->
    <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/80 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8 mb-6">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
          <?= render_madrasah_logo_blob('w-16 h-16 shrink-0') ?>
          <div>
            <p class="text-xs font-heading font-bold uppercase tracking-[0.18em] text-th-accent-ink">
              Ultraman Webmaster Center · <?= e($site['editionLabel']) ?> (<?= e($site['year']) ?>)
            </p>
            <h1 class="font-heading font-black text-2xl sm:text-3xl text-th-ink mt-1">
              Manajemen Website <?= e($site['schoolName']) ?>
            </h1>
            <p class="text-xs text-th-ink-muted mt-1">
              Atur tahun edisi Milad, cabang lomba, status pendaftaran &amp; pelaksanaan, Juknis PDF, serta CP &amp; Grup WhatsApp dari satu tempat.
            </p>
          </div>
        </div>

        <form method="post" action="<?= e($actionUrl) ?>" class="shrink-0" onsubmit="return confirm('Naikkan seluruh website ke Milad Ke-<?= $nextMiladNum ?>? Anda tetap bisa mengubah detailnya kapan saja.');">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="advance_milad" />
          <input type="hidden" name="update_event_years" value="1" />
          <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide shadow-lg shadow-brand-mint/20 transition-colors whitespace-nowrap">
            <span>Naikkan ke Milad Ke-<?= $nextMiladNum ?> →</span>
          </button>
        </form>
      </div>
    </section>

    <!-- NAVIGATION TABS -->
    <div class="flex flex-wrap gap-2 mb-6" role="tablist">
      <?php foreach ($tabs as $tabKey => $tabLabel): ?>
        <?php $isAct = $activeTab === $tabKey; ?>
        <a href="<?= e($actionUrl . '?tab=' . urlencode($tabKey)) ?>" class="px-4 py-2.5 rounded-full font-heading font-bold text-xs transition-colors <?= $isAct
          ? 'bg-brand-mint text-brand-darker shadow-sm'
          : 'bg-th-surface text-th-ink-muted hover:text-th-ink border border-th-border' ?>">
          <?= e($tabLabel) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- ACTIVE TAB CONTENT -->
    <?php
      $tabPartial = __DIR__ . '/tab_' . $activeTab . '.php';
      if (is_file($tabPartial)) {
          require $tabPartial;
      } else {
          require __DIR__ . '/tab_overview.php';
      }
    ?>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/bottom.php'; ?>
