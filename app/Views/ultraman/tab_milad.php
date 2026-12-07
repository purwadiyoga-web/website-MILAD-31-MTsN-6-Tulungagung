<?php
declare(strict_types=1);
$nextNum = (int)($site['miladNumber'] ?? 31) + 1;
?>

<div class="space-y-6">
  <!-- Rollover Milad Tahun Berikutnya -->
  <section class="rounded-2xl bg-brand-mint/10 border border-brand-mint/40 p-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
      <div>
        <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1">Otomasi Pergantian Tahun Event</p>
        <h2 class="font-heading font-black text-xl text-th-ink">Set Website ke Milad Tahun Selanjutnya (Ke-<?= $nextNum ?>)</h2>
        <p class="text-xs text-th-ink-muted leading-relaxed mt-1 max-w-2xl">
          Satu klik akan menaikkan angka Milad (<strong class="text-th-ink"><?= (int)$site['miladNumber'] ?> → <?= $nextNum ?></strong>), memperbarui tahun edisi (misal <strong class="text-th-ink"><?= e($site['year']) ?></strong> ke tahun berikutnya), memperbarui judul/teks beranda, dan menyesuaikan label tahun pada seluruh cabang lomba.
        </p>
      </div>

      <form method="post" action="<?= e($actionUrl) ?>" class="shrink-0 space-y-2.5">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
        <input type="hidden" name="action" value="advance_milad" />
        <label class="flex items-center gap-2 text-xs text-th-ink cursor-pointer">
          <input type="checkbox" name="update_event_years" value="1" checked class="w-4 h-4 accent-emerald-500" />
          <span>Sesuaikan label tahun &amp; reset status pelaksanaan semua lomba</span>
        </label>
        <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide shadow-md shadow-brand-mint/20">
          Set ke Milad Ke-<?= $nextNum ?> Sekarang
        </button>
      </form>
    </div>
  </section>

  <!-- Editor Lengkap Identitas & Beranda -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 sm:p-8">
    <h2 class="font-heading font-extrabold text-lg text-th-ink mb-1">Pengaturan Identitas Situs, Logo &amp; Beranda</h2>
    <p class="text-xs text-th-ink-muted mb-6">Ubah detail edisi Milad, teks hero beranda, banner pengumuman atas, atau unggah logo Milad baru secara manual.</p>

    <form method="post" action="<?= e($actionUrl) ?>" enctype="multipart/form-data" class="space-y-5">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
      <input type="hidden" name="action" value="save_site" />
      <input type="hidden" name="return_tab" value="milad" />

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nomor Milad *</label>
          <input name="miladNumber" type="number" min="1" required value="<?= (int)$site['miladNumber'] ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Label Edisi *</label>
          <input name="editionLabel" type="text" required value="<?= e($site['editionLabel']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tahun / Periode *</label>
          <input name="year" type="text" required value="<?= e($site['year']) ?>" placeholder="2026/2027" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama Sekolah *</label>
          <input name="schoolName" type="text" required value="<?= e($site['schoolName']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Judul Resmi Event (Header/Title) *</label>
          <input name="eventName" type="text" required value="<?= e($site['eventName']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Kota / Wilayah</label>
          <input name="city" type="text" value="<?= e($site['city']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Headline Utama Beranda (Boleh Enter Baris Baru)</label>
          <textarea name="heroHeadline" rows="3" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink"><?= e($site['heroHeadline'] ?? '') ?></textarea>
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Subjudul Beranda</label>
          <textarea name="heroSubtitle" rows="3" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink"><?= e($site['heroSubtitle'] ?? '') ?></textarea>
        </div>
      </div>

      <div>
        <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Deskripsi Footer / Meta Description</label>
        <input name="websiteNote" type="text" value="<?= e($site['websiteNote']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
      </div>

      <!-- Logo -->
      <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
        <div class="md:col-span-2 flex justify-center">
          <?= render_madrasah_logo_blob('w-20 h-20') ?>
        </div>
        <div class="md:col-span-5">
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Path / URL Logo Saat Ini</label>
          <input name="logoUrl" type="text" value="<?= e($site['logoUrl'] ?? 'assets/images/logo-milad-31.png') ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" />
        </div>
        <div class="md:col-span-5">
          <label class="block text-xs font-heading font-bold text-th-accent-ink mb-1">Atau Unggah Logo Baru (PNG/JPG/WEBP max 2.5MB)</label>
          <input name="logo_file" type="file" accept="image/png,image/jpeg,image/webp" class="block w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-mint file:text-brand-darker cursor-pointer" />
        </div>
      </div>

      <!-- Pengumuman Global -->
      <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 space-y-3">
        <label class="flex items-center gap-2.5 text-xs font-heading font-bold text-th-ink cursor-pointer">
          <input type="checkbox" name="announcementEnabled" value="1" <?= !empty($site['announcementEnabled']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
          <span>Tampilkan Banner Pengumuman di Bagian Paling Atas Website</span>
        </label>
        <input name="announcementText" type="text" value="<?= e($site['announcementText'] ?? '') ?>" placeholder="Contoh: Pendaftaran Gelombang I dibuka hingga 16 Januari! Unduh Juknis terbaru." class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
      </div>

      <!-- Preserve contact & WA group fields when saving site settings -->
      <input type="hidden" name="secretariatContactPerson" value="<?= e($site['secretariatContactPerson'] ?? '') ?>" />
      <input type="hidden" name="secretariatPhone" value="<?= e($site['secretariatPhone'] ?? '') ?>" />
      <input type="hidden" name="secretariatContactPerson2" value="<?= e($site['secretariatContactPerson2'] ?? '') ?>" />
      <input type="hidden" name="secretariatPhone2" value="<?= e($site['secretariatPhone2'] ?? '') ?>" />
      <input type="hidden" name="secretariatEmail" value="<?= e($site['secretariatEmail'] ?? '') ?>" />
      <input type="hidden" name="instagramHandle" value="<?= e($site['instagramHandle'] ?? '') ?>" />
      <input type="hidden" name="officialWebsite" value="<?= e($site['officialWebsite'] ?? 'https://mtsn6tulungagung.sch.id') ?>" />
      <input type="hidden" name="address" value="<?= e($site['address'] ?? '') ?>" />
      <input type="hidden" name="whatsappGroupLabel" value="<?= e($site['whatsappGroupLabel'] ?? '') ?>" />
      <input type="hidden" name="whatsappGroupUrl" value="<?= e($site['whatsappGroupUrl'] ?? '') ?>" />
      <?php if (!empty($site['whatsappGroupEnabled'])): ?>
        <input type="hidden" name="whatsappGroupEnabled" value="1" />
      <?php endif; ?>

      <button type="submit" class="px-7 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide shadow-md shadow-brand-mint/20">
        Simpan Pengaturan Milad &amp; Beranda
      </button>
    </form>
  </section>
</div>
