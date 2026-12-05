<?php
declare(strict_types=1);

$kSettings = $kompakbimaOverview['settings'] ?? [
    'registrationOpen' => true,
    'examLink' => 'https://cbt.mtsn6tulungagung.sch.id/kompakbima',
    'examLinkEnabled' => false,
];
$exportUrl = ($formActionBase ?? '/ultraman.php') === '/ultraman.php'
    ? app_url('/ultraman.php?route=/ultraman/export')
    : app_url('/ultraman/export');
?>

<div class="space-y-6">
  <!-- 1. Kontrol Master Webmaster -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Kredensial Master Webmaster -->
    <section class="lg:col-span-5 rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5 sm:p-6">
      <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
        <h2 class="font-heading font-extrabold text-base text-th-ink">Akses Master Webmaster</h2>
        <span class="px-2.5 py-0.5 rounded-full bg-brand-mint/15 border border-brand-mint/40 text-[10px] font-heading font-bold text-th-accent-ink uppercase">
          <?= e($dbDriver ?? 'json') ?>
        </span>
      </div>
      <p class="text-xs text-th-ink-muted mb-4">Username &amp; password utama untuk mengelola seluruh website melalui URL langsung <code>/ultraman</code>.</p>

      <?php if (!empty($envPassConfigured)): ?>
        <div class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-4 text-xs text-amber-800 dark:text-amber-200">
          Kredensial Webmaster dikunci oleh <code>ULTRAMAN_ADMIN_PASSCODE</code> di file <code>.env</code> server. Ubah langsung melalui <code>.env</code> jika ingin mengganti.
        </div>
      <?php else: ?>
        <form method="post" action="<?= e($actionUrl) ?>" class="space-y-3">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="update_webmaster_auth" />

          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Username Webmaster</label>
            <input name="username" type="text" required value="<?= e($webmasterUser ?? 'ultraman') ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Password Baru (Min. 6 Karakter)</label>
            <div class="relative">
              <input id="sys-wm-pass" name="password" type="password" required minlength="6" placeholder="Password baru webmaster" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-3.5 pr-11 py-2.5 text-sm text-th-ink" />
              <button type="button" data-toggle-password="sys-wm-pass" aria-label="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink">
                <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
              </button>
            </div>
          </div>
          <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
            Perbarui Password Webmaster
          </button>
        </form>
      <?php endif; ?>
    </section>

    <!-- Backup, Restore & Reset Konfigurasi -->
    <section class="lg:col-span-7 rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5 sm:p-6 space-y-4">
      <div>
        <h2 class="font-heading font-extrabold text-base text-th-ink">Backup, Pulihkan &amp; Reset Pengaturan Web</h2>
        <p class="text-xs text-th-ink-muted">Ekspor konfigurasi edisi Milad &amp; daftar seluruh event ke file JSON sebelum pergantian tahun ajaran (tanpa menyertakan password admin).</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-start">
        <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 space-y-2.5">
          <p class="font-heading font-bold text-xs text-th-ink">1. Unduh Backup JSON</p>
          <p class="text-[11px] text-th-ink-muted">Simpan salinan konfigurasi situs dan seluruh cabang lomba.</p>
          <a href="<?= e($exportUrl) ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs w-full text-center">
            Export JSON
          </a>
        </div>

        <form method="post" action="<?= e($actionUrl) ?>" enctype="multipart/form-data" class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 space-y-2.5">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="import_config" />
          <p class="font-heading font-bold text-xs text-th-ink">2. Pulihkan JSON</p>
          <input name="config_json" type="file" accept="application/json,.json" required class="w-full text-[11px] text-th-ink-muted file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
          <button type="submit" class="w-full px-4 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">
            Import &amp; Terapkan
          </button>
        </form>

        <form method="post" action="<?= e($actionUrl) ?>" onsubmit="return confirm('Kembalikan seluruh pengaturan web, Milad, dan daftar event ke bawaan awal? Data pendaftar KOMPAKBIMA tidak terhapus.');" class="rounded-xl bg-red-500/10 border border-red-500/30 p-4 space-y-2.5">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="reset_default" />
          <p class="font-heading font-bold text-xs text-red-700 dark:text-rose-200">3. Reset Awal</p>
          <p class="text-[11px] text-th-ink-muted">Kembalikan situs &amp; daftar 5 lomba awal (peserta aman).</p>
          <button type="submit" class="w-full px-4 py-2 rounded-full bg-red-500/20 hover:bg-red-500/30 border border-red-500/40 text-red-700 dark:text-rose-200 font-heading font-bold text-xs">
            Reset Web
          </button>
        </form>
      </div>
    </section>
  </div>

  <!-- 1B. Token Enkripsi Kredensial KOMPAKBIMA (.env & DB) -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
      <h2 class="font-heading font-extrabold text-base text-th-ink">Token Enkripsi Kredensial (<code>KOMPAKBIMA_CREDENTIAL_KEY</code>)</h2>
      <?php if (!empty($isCredentialKeyEnv)): ?>
        <span class="px-2.5 py-0.5 rounded-full bg-brand-mint/15 border border-brand-mint/40 text-[10px] font-heading font-bold text-th-accent-ink">Tersimpan di .env</span>
      <?php else: ?>
        <span class="px-2.5 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/35 text-[10px] font-heading font-bold text-amber-800 dark:text-amber-300">Auto storage/.credential.key</span>
      <?php endif; ?>
    </div>
    <p class="text-xs text-th-ink-muted mb-4">
      Digunakan untuk mengenkripsi password portal peserta &amp; koordinator (AES-256-GCM). Saat token diganti, seluruh password terenkripsi yang sudah ada otomatis dienkripsi ulang agar tetap dapat dibaca &amp; diekspor panitia.
    </p>

    <form method="post" action="<?= e($actionUrl) ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
      <input type="hidden" name="action" value="update_credential_key" />

      <div class="lg:col-span-6">
        <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Token Enkripsi Aktif (Min. 16 Karakter Acak)</label>
        <div class="relative">
          <input id="sys-cred-key" name="credential_key" type="password" required minlength="16" value="<?= e((string)($credentialKeyValue ?? '')) ?>" placeholder="Masukkan min. 16 karakter token atau klik Generate" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-3.5 pr-11 py-2.5 text-sm font-mono text-th-ink" />
          <button type="button" data-toggle-password="sys-cred-key" aria-label="Lihat token" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink">
            <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
          </button>
        </div>
      </div>

      <div class="lg:col-span-6 flex flex-wrap gap-2.5">
        <button type="button" onclick="(function(){var arr=new Uint8Array(32);window.crypto.getRandomValues(arr);var hex=Array.from(arr,function(b){return b.toString(16).padStart(2,'0');}).join('');var inp=document.getElementById('sys-cred-key');if(inp){inp.value=hex;inp.type='text';}})();" class="px-4 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border-strong text-xs font-heading font-bold text-th-ink">
          Generate Token Acak (64-Hex)
        </button>
        <button type="submit" class="px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
          Simpan &amp; Terapkan Token
        </button>
      </div>
    </form>
  </section>

  <!-- 2. Sub-Portal Event Terkelola: KOMPAKBIMA -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5 sm:p-6 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-th-border">
      <div>
        <p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-accent-ink">Sub-Portal Event di Bawah Webmaster</p>
        <h2 class="font-heading font-extrabold text-lg text-th-ink">Manajemen Portal KOMPAKBIMA</h2>
        <p class="text-xs text-th-ink-muted mt-0.5">
          Mengatur portal khusus KOMPAKBIMA (pendaftaran peserta/kolektif, link CBT, serta akun sub-admin panitia pelaksana KOMPAKBIMA).
        </p>
      </div>
      <a href="<?= e(app_url('/kompakbima/admin')) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs font-heading font-bold text-th-ink hover:text-th-accent-ink transition-colors whitespace-nowrap">
        <span>Buka Panel Panitia KOMPAKBIMA</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
      <!-- Pengaturan Portal & Ujian KOMPAKBIMA -->
      <div class="rounded-xl bg-th-surface-alt/50 border border-th-border p-5">
        <h3 class="font-heading font-extrabold text-sm text-th-ink mb-1">Status Pendaftaran &amp; Link Ujian / CBT</h3>
        <p class="text-xs text-th-ink-muted mb-4">
          Tautan CBT muncul otomatis pada dashboard peserta KOMPAKBIMA yang telah diverifikasi &amp; lunas.
        </p>

        <form method="post" action="<?= e($actionUrl) ?>" class="space-y-4">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="update_kompakbima_settings" />

          <div class="space-y-2.5">
            <label class="flex items-center gap-2.5 text-xs font-heading font-bold text-th-ink cursor-pointer">
              <input type="checkbox" name="registrationOpen" value="1" <?= !empty($kSettings['registrationOpen']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
              <span>Pendaftaran Portal KOMPAKBIMA Dibuka</span>
            </label>

            <label class="flex items-center gap-2.5 text-xs font-heading font-bold text-th-ink cursor-pointer">
              <input type="checkbox" name="examLinkEnabled" value="1" <?= !empty($kSettings['examLinkEnabled']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
              <span>Aktifkan Tombol Link Ujian / CBT di Portal Peserta</span>
            </label>
          </div>

          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">URL Aplikasi Ujian / CBT KOMPAKBIMA</label>
            <input name="examLink" type="url" required value="<?= e((string)($kSettings['examLink'] ?? '')) ?>" placeholder="https://cbt.mtsn6tulungagung.sch.id/kompakbima" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
          </div>

          <button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
            Simpan Pengaturan KOMPAKBIMA
          </button>
        </form>
      </div>

      <!-- Kredensial Sub-Admin Panitia KOMPAKBIMA -->
      <div class="rounded-xl bg-th-surface-alt/50 border border-th-border p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
          <h3 class="font-heading font-extrabold text-sm text-th-ink">Akses Sub-Admin Panitia KOMPAKBIMA</h3>
          <?php if (empty($kompakbimaAdminClaimed)): ?>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/35 text-[10px] font-heading font-bold text-amber-800 dark:text-amber-300">Belum Diaktifkan</span>
          <?php else: ?>
            <span class="px-2.5 py-0.5 rounded-full bg-brand-mint/15 border border-brand-mint/40 text-[10px] font-heading font-bold text-th-accent-ink">Aktif</span>
          <?php endif; ?>
        </div>
        <p class="text-xs text-th-ink-muted mb-4">Username &amp; password panitia pelaksana khusus cabang KOMPAKBIMA (<code>/kompakbima/admin</code>).</p>

        <?php if (!empty($kompakbimaEnvPassConfigured)): ?>
          <div class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-4 text-xs text-amber-800 dark:text-amber-200">
            Kredensial Admin KOMPAKBIMA dikunci oleh <code>KOMPAKBIMA_ADMIN_PASSCODE</code> di file <code>.env</code> server. Ubah langsung melalui <code>.env</code> jika ingin mengganti.
          </div>
        <?php else: ?>
          <form method="post" action="<?= e($actionUrl) ?>" class="space-y-3">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
            <input type="hidden" name="action" value="update_kompakbima_admin_auth" />

            <div>
              <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Username Admin KOMPAKBIMA</label>
              <input name="username" type="text" required value="<?= e($kompakbimaAdminUsername ?? 'admin') ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
            </div>
            <div>
              <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Password Baru (Min. 6 Karakter)</label>
              <div class="relative">
                <input id="sys-kpb-pass" name="password" type="password" required minlength="6" placeholder="Password admin panitia" class="w-full rounded-xl bg-th-surface border border-th-border-strong pl-3.5 pr-11 py-2.5 text-sm text-th-ink" />
                <button type="button" data-toggle-password="sys-kpb-pass" aria-label="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink">
                  <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                  <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
                </button>
              </div>
            </div>
            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
              <?= empty($kompakbimaAdminClaimed) ? 'Buat &amp; Aktifkan Password Admin KOMPAKBIMA' : 'Perbarui Password Admin KOMPAKBIMA' ?>
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>
