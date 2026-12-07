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

    <!-- Pengaturan Sertifikat Otomatis KOMPAKBIMA -->
    <?php
      $certCfg = $kSettings['certificate'] ?? KompakbimaModel::defaultCertificateSettings();
      $ketua = $certCfg['ketuaPanitia'] ?? [];
      $kepala = $certCfg['kepalaMadrasah'] ?? [];
      $rekanan = $certCfg['rekanan'] ?? [];
      $resolvePreviewSrc = static function (string $val): string {
          $v = trim($val);
          if ($v === '') return '';
          if (str_starts_with($v, 'data:image/')) return $v;
          return resolve_media_url($v);
      };
    ?>
    <div class="rounded-xl bg-th-surface-alt/50 border border-th-border p-5 sm:p-6 space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-th-border">
        <div>
          <h3 class="font-heading font-extrabold text-base text-th-ink">Pengaturan Sertifikat KOMPAKBIMA (PDF &amp; Cetak Otomatis)</h3>
          <p class="text-xs text-th-ink-muted mt-0.5">
            Atur format nomor sertifikat, 4 logo header (Kemenag, MTsN 6, Milad 31, Genza), serta 3 penandatangan dengan stempel (layer bawah kiri, 20% menumpuk sisi kiri TTD).
          </p>
        </div>
      </div>

      <form method="post" action="<?= e($actionUrl) ?>" enctype="multipart/form-data" class="space-y-6">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
        <input type="hidden" name="action" value="update_kompakbima_certificate" />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="md:col-span-2 lg:col-span-4 flex flex-wrap items-center justify-between gap-4">
            <label class="inline-flex items-center gap-2.5 text-xs font-heading font-bold text-th-ink cursor-pointer">
              <input type="checkbox" name="certificateEnabled" value="1" <?= !empty($certCfg['certificateEnabled']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
              <span>Aktifkan Unduh PDF &amp; Cetak Sertifikat di Portal Peserta / Koordinator (saat hasil sudah diunggah)</span>
            </label>
            <div class="flex items-center gap-2">
              <label class="text-xs font-heading font-bold text-th-ink-muted whitespace-nowrap">Tampilan Nilai Sertifikat:</label>
              <select name="scoreDisplayMode" class="rounded-xl bg-th-surface border border-th-border-strong px-3 py-1.5 text-xs font-semibold text-th-ink">
                <option value="detail" <?= (($certCfg['scoreDisplayMode'] ?? 'detail') === 'detail') ? 'selected' : '' ?>>Nilai Detail Mapel + Skor Akhir</option>
                <option value="total" <?= (($certCfg['scoreDisplayMode'] ?? 'detail') === 'total') ? 'selected' : '' ?>>Skor Total / Akhir Saja</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Judul Sertifikat Golden Ticket</label>
            <input name="goldenTitle" type="text" required value="<?= e((string)($certCfg['goldenTitle'] ?? 'Sertifikat Golden Ticket')) ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" />
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Judul Sertifikat Peserta Biasa</label>
            <input name="regularTitle" type="text" required value="<?= e((string)($certCfg['regularTitle'] ?? 'Sertifikat Peserta Kompak Bima')) ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" />
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Template Nomor Sertifikat</label>
            <input name="numberTemplate" type="text" required value="<?= e((string)($certCfg['numberTemplate'] ?? '{NO}/KPB-31/MTsN6.TA/I/2027')) ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2 text-xs font-mono text-th-ink" />
            <p class="text-[10px] text-th-ink-subtle mt-1">Placeholder: <code>{NO}</code>, <code>{KODE}</code>, <code>{RANK}</code>, <code>{TAHUN}</code></p>
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Kota &amp; Tanggal Penetapan</label>
            <input name="cityDate" type="text" required value="<?= e((string)($certCfg['cityDate'] ?? 'Tulungagung, 24 Januari 2027')) ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" />
          </div>
        </div>

        <!-- 4 Logo Sertifikat -->
        <div class="rounded-xl bg-th-surface border border-th-border p-4 space-y-3">
          <p class="text-xs font-heading font-extrabold uppercase tracking-wider text-th-accent-ink">4 Logo Header Sertifikat</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php
              $logoSlots = [
                ['label' => 'Logo Kemenag RI', 'field' => 'kemenagLogoUrl', 'file' => 'cert_kemenag_logo_file', 'val' => (string)($certCfg['kemenagLogoUrl'] ?? 'assets/images/cert/logo-kemenag.svg')],
                ['label' => 'Logo MTsN 6 Tulungagung', 'field' => 'madrasahLogoUrl', 'file' => 'cert_madrasah_logo_file', 'val' => (string)($certCfg['madrasahLogoUrl'] ?? 'assets/images/cert/logo-mtsn6.png')],
                ['label' => 'Logo Milad 31', 'field' => 'miladLogoUrl', 'file' => 'cert_milad_logo_file', 'val' => (string)($certCfg['miladLogoUrl'] ?? 'assets/images/favicon.png')],
                ['label' => 'Logo Genza (Kosong = Auto Rekanan)', 'field' => 'partnerLogoUrl', 'file' => 'cert_partner_logo_file', 'val' => (string)($certCfg['partnerLogoUrl'] ?? '')],
              ];
            ?>
            <?php foreach ($logoSlots as $ls): ?>
              <?php
                $previewSrc = $resolvePreviewSrc($ls['val']);
                if ($ls['field'] === 'partnerLogoUrl' && $previewSrc === '') {
                    $previewSrc = asset_url('api/kompakbima/partner-logo');
                }
              ?>
              <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3 space-y-2">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-[11px] font-heading font-bold text-th-ink"><?= e($ls['label']) ?></span>
                  <?php if ($previewSrc !== ''): ?>
                    <img src="<?= e($previewSrc) ?>" alt="<?= e($ls['label']) ?>" class="h-8 w-8 object-contain rounded bg-white p-0.5 border border-th-border shrink-0" />
                  <?php endif; ?>
                </div>
                <input name="<?= e($ls['field']) ?>" type="text" value="<?= e($ls['val']) ?>" placeholder="assets/... atau URL" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-[11px] text-th-ink" />
                <input name="<?= e($ls['file']) ?>" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml,.png,.jpg,.jpeg,.webp,.svg" class="wm-cert-file-input w-full text-[10px] text-th-ink-muted file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 3 Penandatangan -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
          <?php
            $signers = [
              [
                'key' => 'ketua',
                'heading' => '1. Ketua Panitia KOMPAKBIMA',
                'hasNip' => true,
                'hasSub' => false,
                'roleLabel' => (string)($ketua['roleLabel'] ?? 'Ketua Panitia KOMPAKBIMA'),
                'subLabel' => '',
                'name' => (string)($ketua['name'] ?? 'Fatatik Nuriana'),
                'nip' => (string)($ketua['nip'] ?? ''),
                'ttd' => (string)($ketua['signatureUrl'] ?? ''),
                'stamp' => (string)($ketua['stampUrl'] ?? ''),
              ],
              [
                'key' => 'kepala',
                'heading' => '2. Kepala Madrasah',
                'hasNip' => true,
                'hasSub' => false,
                'roleLabel' => (string)($kepala['roleLabel'] ?? 'Kepala MTsN 6 Tulungagung'),
                'subLabel' => '',
                'name' => (string)($kepala['name'] ?? 'Sri Utami, M.Pd.I'),
                'nip' => (string)($kepala['nip'] ?? '19731209 199903 2 001'),
                'ttd' => (string)($kepala['signatureUrl'] ?? 'assets/images/cert/ttd-kepala-madrasah.png'),
                'stamp' => (string)($kepala['stampUrl'] ?? 'assets/images/cert/stempel-madrasah.png'),
              ],
              [
                'key' => 'rekanan',
                'heading' => '3. Branch Manager Genza',
                'hasNip' => false,
                'hasSub' => true,
                'roleLabel' => (string)($rekanan['roleLabel'] ?? 'Branch Manager Genza Education'),
                'subLabel' => (string)($rekanan['subLabel'] ?? 'Cabang Kalangbret, Kabupaten Tulungagung'),
                'name' => (string)($rekanan['name'] ?? 'Atik Agustina, M.Pd'),
                'nip' => '',
                'ttd' => (string)($rekanan['signatureUrl'] ?? 'assets/images/cert/ttd-genza.png'),
                'stamp' => (string)($rekanan['stampUrl'] ?? 'assets/images/cert/stempel-genza.png'),
              ],
            ];
          ?>
          <?php foreach ($signers as $sg): ?>
            <?php
              $k = $sg['key'];
              $ttdPrev = $resolvePreviewSrc($sg['ttd']);
              $stPrev = $resolvePreviewSrc($sg['stamp']);
            ?>
            <div class="rounded-xl bg-th-surface border border-th-border p-4 space-y-3">
              <p class="text-xs font-heading font-extrabold text-th-accent-ink"><?= e($sg['heading']) ?></p>

              <div>
                <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Label Jabatan</label>
                <input name="<?= e($k) ?>_roleLabel" type="text" value="<?= e($sg['roleLabel']) ?>" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs text-th-ink" />
              </div>
              <?php if ($sg['hasSub']): ?>
                <div>
                  <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Sub-Jabatan / Cabang</label>
                  <input name="<?= e($k) ?>_subLabel" type="text" value="<?= e($sg['subLabel']) ?>" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs text-th-ink" />
                </div>
              <?php endif; ?>
              <div>
                <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Nama Penandatangan</label>
                <input name="<?= e($k) ?>_name" type="text" value="<?= e($sg['name']) ?>" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs text-th-ink" />
              </div>
              <?php if ($sg['hasNip']): ?>
                <div>
                  <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">NIP (Opsional — kosongkan jika belum ada)</label>
                  <input name="<?= e($k) ?>_nip" type="text" value="<?= e($sg['nip']) ?>" placeholder="Kosongkan jika belum ada NIP" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs font-mono text-th-ink" />
                </div>
              <?php endif; ?>

              <!-- Preview Overlap 20% Stempel + TTD -->
              <div class="rounded-lg bg-white border border-slate-200 p-2">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1 text-center">Pratinjau Tumpuk 20% (Stempel Bawah Kiri · TTD Atas Kanan)</p>
                <div class="relative mx-auto w-[144px] h-[72px] flex items-center justify-center">
                  <img id="wm-prev-stamp-<?= e($k) ?>" src="<?= e($stPrev) ?>" alt="Stempel" class="<?= $stPrev === '' ? 'hidden ' : '' ?>absolute left-[6px] top-[4px] w-[72px] h-[64px] object-contain z-10 mix-blend-multiply opacity-90" />
                  <img id="wm-prev-ttd-<?= e($k) ?>" src="<?= e($ttdPrev) ?>" alt="TTD" class="<?= $ttdPrev === '' ? 'hidden ' : '' ?>absolute right-[6px] top-[4px] w-[78px] h-[64px] object-contain z-20 mix-blend-multiply" />
                  <?php if ($stPrev === '' && $ttdPrev === ''): ?>
                    <span class="text-[10px] text-slate-400">Belum ada TTD / Stempel</span>
                  <?php endif; ?>
                </div>
              </div>

              <!-- TTD Input: Upload atau Isi Langsung -->
              <div class="space-y-1.5 pt-1 border-t border-th-border/60">
                <div class="flex items-center justify-between gap-2">
                  <label class="text-[11px] font-heading font-bold text-th-ink-muted">Tanda Tangan (Upload / Isi Langsung)</label>
                  <div class="flex items-center gap-1.5">
                    <button type="button" data-wm-draw-ttd="<?= e($k) ?>" class="px-2 py-0.5 rounded bg-brand-mint/20 hover:bg-brand-mint/30 text-th-accent-ink text-[10px] font-bold">Isi Langsung</button>
                    <button type="button" data-wm-clear-field="ttd-<?= e($k) ?>" class="px-2 py-0.5 rounded bg-red-500/15 hover:bg-red-500/25 text-red-700 dark:text-rose-200 text-[10px] font-bold">Hapus</button>
                  </div>
                </div>
                <input id="wm-inp-ttd-<?= e($k) ?>" name="<?= e($k) ?>_signatureUrl" type="text" value="<?= e($sg['ttd']) ?>" placeholder="Path aset / gambar langsung / URL" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-2.5 py-1.5 text-[11px] text-th-ink" />
                <input name="cert_<?= e($k) ?>_ttd_file" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml,.png,.jpg,.jpeg,.webp,.svg" data-wm-preview="wm-prev-ttd-<?= e($k) ?>" class="wm-cert-file-input w-full text-[10px] text-th-ink-muted file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
              </div>

              <!-- Stempel Input (Opsional) -->
              <div class="space-y-1.5 pt-1 border-t border-th-border/60">
                <div class="flex items-center justify-between gap-2">
                  <label class="text-[11px] font-heading font-bold text-th-ink-muted">Stempel (Opsional)</label>
                  <button type="button" data-wm-clear-field="stamp-<?= e($k) ?>" class="px-2 py-0.5 rounded bg-red-500/15 hover:bg-red-500/25 text-red-700 dark:text-rose-200 text-[10px] font-bold">Hapus</button>
                </div>
                <input id="wm-inp-stamp-<?= e($k) ?>" name="<?= e($k) ?>_stampUrl" type="text" value="<?= e($sg['stamp']) ?>" placeholder="Opsional — kosongkan jika tanpa stempel" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-2.5 py-1.5 text-[11px] text-th-ink" />
                <input name="cert_<?= e($k) ?>_stamp_file" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml,.png,.jpg,.jpeg,.webp,.svg" data-wm-preview="wm-prev-stamp-<?= e($k) ?>" class="wm-cert-file-input w-full text-[10px] text-th-ink-muted file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-th-surface-alt file:text-th-ink file:font-bold" />
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
          Simpan Pengaturan Sertifikat KOMPAKBIMA
        </button>
      </form>
    </div>
  </section>
</div>

<!-- Modal Canvas Tanda Tangan Langsung (Ultraman) -->
<div id="wm-sig-modal" class="hidden fixed inset-0 z-[70] bg-black/80 backdrop-blur-sm p-4 flex items-center justify-center">
  <div class="w-full max-w-md rounded-2xl bg-th-surface border border-th-border-strong p-5 shadow-2xl space-y-4">
    <div class="flex items-center justify-between">
      <h3 class="font-heading font-extrabold text-base text-th-ink">Tanda Tangan Langsung</h3>
      <button id="wm-sig-close" type="button" class="text-xs font-bold text-th-ink-muted hover:text-th-ink">Tutup</button>
    </div>
    <p class="text-xs text-th-ink-muted">Goreskan tanda tangan di kotak putih di bawah ini, lalu klik Terapkan.</p>
    <canvas id="wm-sig-canvas" width="460" height="200" class="w-full rounded-xl bg-white border-2 border-dashed border-slate-300 touch-none cursor-crosshair"></canvas>
    <div class="flex items-center justify-between gap-2">
      <button id="wm-sig-reset" type="button" class="px-4 py-2 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs font-bold text-th-ink">Bersihkan</button>
      <button id="wm-sig-apply" type="button" class="px-5 py-2 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Terapkan TTD</button>
    </div>
  </div>
</div>

<script>
(function () {
  var modal = document.getElementById('wm-sig-modal');
  var canvas = document.getElementById('wm-sig-canvas');
  if (!modal || !canvas) return;
  var ctx = canvas.getContext('2d');
  var drawing = false;
  var activeKey = null;

  function getPos(ev) {
    var rect = canvas.getBoundingClientRect();
    var scaleX = canvas.width / rect.width;
    var scaleY = canvas.height / rect.height;
    var clientX = ev.touches && ev.touches[0] ? ev.touches[0].clientX : ev.clientX;
    var clientY = ev.touches && ev.touches[0] ? ev.touches[0].clientY : ev.clientY;
    return { x: (clientX - rect.left) * scaleX, y: (clientY - rect.top) * scaleY };
  }

  function startDraw(ev) {
    ev.preventDefault();
    drawing = true;
    var p = getPos(ev);
    ctx.beginPath();
    ctx.moveTo(p.x, p.y);
  }
  function moveDraw(ev) {
    if (!drawing) return;
    ev.preventDefault();
    var p = getPos(ev);
    ctx.lineWidth = 3.2;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.strokeStyle = '#111827';
    ctx.lineTo(p.x, p.y);
    ctx.stroke();
  }
  function endDraw() { drawing = false; }

  canvas.addEventListener('mousedown', startDraw);
  canvas.addEventListener('mousemove', moveDraw);
  window.addEventListener('mouseup', endDraw);
  canvas.addEventListener('touchstart', startDraw, { passive: false });
  canvas.addEventListener('touchmove', moveDraw, { passive: false });
  window.addEventListener('touchend', endDraw);

  document.getElementById('wm-sig-reset').addEventListener('click', function () {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
  });
  document.getElementById('wm-sig-close').addEventListener('click', function () {
    modal.classList.add('hidden');
  });
  document.getElementById('wm-sig-apply').addEventListener('click', function () {
    if (!activeKey) return;
    var dataUrl = canvas.toDataURL('image/png');
    var inp = document.getElementById('wm-inp-ttd-' + activeKey);
    var prev = document.getElementById('wm-prev-ttd-' + activeKey);
    if (inp) inp.value = dataUrl;
    if (prev) { prev.src = dataUrl; prev.classList.remove('hidden'); }
    modal.classList.add('hidden');
  });

  document.querySelectorAll('[data-wm-draw-ttd]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      activeKey = btn.getAttribute('data-wm-draw-ttd');
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      modal.classList.remove('hidden');
    });
  });
  document.querySelectorAll('[data-wm-clear-field]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = btn.getAttribute('data-wm-clear-field');
      var inp = document.getElementById('wm-inp-' + target);
      var prev = document.getElementById('wm-prev-' + target);
      if (inp) inp.value = '';
      if (prev) { prev.src = ''; prev.classList.add('hidden'); }
    });
  });

  document.querySelectorAll('.wm-cert-file-input').forEach(function (fileInp) {
    fileInp.addEventListener('change', function () {
      var file = fileInp.files && fileInp.files[0];
      if (!file) return;
      var n = String(file.name || '').toLowerCase();
      var t = String(file.type || '').toLowerCase();
      var ok = t === 'image/png' || t === 'image/x-png' || t === 'image/jpeg' || t === 'image/jpg' || t === 'image/pjpeg'
        || t === 'image/webp' || t === 'image/svg+xml' || t === 'image/svg'
        || /\.(png|jpe?g|webp|svg)$/.test(n);
      if (!ok) {
        fileInp.value = '';
        fileInp.setCustomValidity('Format file harus PNG, JPG, WebP, atau SVG.');
        fileInp.reportValidity();
        return;
      }
      fileInp.setCustomValidity('');
      var prevId = fileInp.getAttribute('data-wm-preview');
      if (!prevId) return;
      var prevImg = document.getElementById(prevId);
      if (!prevImg) return;
      var reader = new FileReader();
      reader.onload = function () {
        if (reader.result) {
          prevImg.src = String(reader.result);
          prevImg.classList.remove('hidden');
        }
      };
      reader.readAsDataURL(file);
    });
  });
})();
</script>
