<?php
declare(strict_types=1);

$visibleCount = count(array_filter($events, fn($ev) => ($ev['isVisible'] ?? true) === true));
$openRegCount = count(array_filter($events, fn($ev) => ($ev['registrationStatus'] ?? 'open') === 'open'));
$readyJuknisCount = count(array_filter($events, fn($ev) => !empty($ev['juknis']['pdfUrl'])));
$kStats = $kompakbimaOverview['stats'] ?? ['totalPeserta' => 0, 'coordinatorCount' => 0, 'paymentVerifiedCount' => 0];
?>

<div class="space-y-6">
  <!-- KPI Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5">
      <p class="text-xs font-heading font-bold text-th-ink-muted">Edisi Aktif</p>
      <p class="font-heading font-black text-2xl text-th-accent-ink mt-1"><?= e($site['editionLabel']) ?></p>
      <p class="text-xs text-th-ink-subtle mt-1">Tahun <?= e($site['year']) ?></p>
    </div>
    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5">
      <p class="text-xs font-heading font-bold text-th-ink-muted">Cabang Lomba Tampil</p>
      <p class="font-heading font-black text-2xl text-th-ink mt-1"><?= $visibleCount ?> / <?= count($events) ?></p>
      <p class="text-xs text-th-accent-ink mt-1"><?= $openRegCount ?> sedang buka daftar</p>
    </div>
    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5">
      <p class="text-xs font-heading font-bold text-th-ink-muted">Dokumen Juknis PDF</p>
      <p class="font-heading font-black text-2xl text-th-ink mt-1"><?= $readyJuknisCount ?> / <?= count($events) ?></p>
      <p class="text-xs text-th-ink-subtle mt-1">Siap diunduh peserta</p>
    </div>
    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5">
      <p class="text-xs font-heading font-bold text-th-ink-muted">Pendaftar KOMPAKBIMA</p>
      <p class="font-heading font-black text-2xl text-th-accent-ink mt-1"><?= (int)$kStats['totalPeserta'] ?></p>
      <p class="text-xs text-th-ink-subtle mt-1"><?= (int)$kStats['coordinatorCount'] ?> sekolah · <?= (int)$kStats['paymentVerifiedCount'] ?> lunas</p>
    </div>
  </div>

  <!-- Bulk Start / Stop & Next Milad Actions -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-4">
      <h2 class="font-heading font-extrabold text-base text-th-ink">Kontrol Cepat Pendaftaran Semua Lomba</h2>
      <p class="text-xs text-th-ink-muted leading-relaxed">
        Buka atau hentikan pendaftaran seluruh cabang lomba (termasuk portal KOMPAKBIMA) hanya dengan satu klik.
      </p>
      <div class="flex flex-wrap gap-2.5">
        <form method="post" action="<?= e($actionUrl) ?>" class="w-full sm:w-auto">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="bulk_registration" />
          <input type="hidden" name="registrationStatus" value="open" />
          <button type="submit" class="w-full sm:w-auto px-4 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
            Start / Buka Semua Pendaftaran
          </button>
        </form>
        <form method="post" action="<?= e($actionUrl) ?>" class="w-full sm:w-auto">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="bulk_registration" />
          <input type="hidden" name="registrationStatus" value="closed" />
          <button type="submit" class="w-full sm:w-auto px-4 py-2.5 rounded-full bg-red-500/15 hover:bg-red-500/25 border border-red-500/35 text-red-700 dark:text-rose-200 font-heading font-bold text-xs">
            Stop / Tutup Semua Pendaftaran
          </button>
        </form>
      </div>
    </div>

    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-4">
      <h2 class="font-heading font-extrabold text-base text-th-ink">Navigasi Cepat Manajemen Web</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
        <a href="<?= e($actionUrl . '?tab=milad') ?>" class="px-4 py-3 rounded-xl bg-th-surface-alt hover:bg-th-hover border border-th-border font-heading font-bold text-th-ink">Set Tahun Milad &amp; Logo</a>
        <a href="<?= e($actionUrl . '?tab=events') ?>" class="px-4 py-3 rounded-xl bg-th-surface-alt hover:bg-th-hover border border-th-border font-heading font-bold text-th-ink">Tambah / Hapus Event</a>
        <a href="<?= e($actionUrl . '?tab=juknis') ?>" class="px-4 py-3 rounded-xl bg-th-surface-alt hover:bg-th-hover border border-th-border font-heading font-bold text-th-ink">Update Link Juknis PDF</a>
        <a href="<?= e($actionUrl . '?tab=contacts') ?>" class="px-4 py-3 rounded-xl bg-th-surface-alt hover:bg-th-hover border border-th-border font-heading font-bold text-th-ink">Update CP &amp; Grup WA</a>
      </div>
    </div>
  </div>

  <!-- Live Matrix Status Cabang Lomba -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
      <div>
        <h2 class="font-heading font-extrabold text-base text-th-ink">Status Pendaftaran &amp; Pelaksanaan Lomba</h2>
        <p class="text-xs text-th-ink-muted">Ubah status langsung dari ringkasan tanpa harus masuk ke formulir detail.</p>
      </div>
      <a href="<?= e($actionUrl . '?tab=events') ?>" class="text-xs font-heading font-bold text-th-accent-ink hover:underline">Kelola Detail &amp; Tambah Lomba →</a>
    </div>

    <div class="space-y-3">
      <?php foreach ($events as $ev): ?>
        <?php
          $regMeta = get_registration_status_meta($ev);
          $execMeta = get_execution_status_meta($ev);
        ?>
        <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <p class="font-heading font-bold text-sm text-th-ink"><?= e($ev['title']) ?></p>
              <?php if (empty($ev['isVisible'])): ?>
                <span class="px-2 py-0.5 rounded-md bg-th-surface border border-th-border text-[10px] font-bold text-th-ink-subtle">TERSEMBUNYI</span>
              <?php endif; ?>
            </div>
            <p class="text-xs text-th-ink-muted mt-0.5">
              <?= e($ev['schedule']['competitionDate']) ?> · CP: <?= e($ev['registration']['contactPersonName']) ?> (<?= e($ev['registration']['contactPersonPhone']) ?>)
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto shrink-0">
            <form method="post" action="<?= e($actionUrl) ?>" class="w-full sm:w-auto">
              <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
              <input type="hidden" name="action" value="toggle_event_status" />
              <input type="hidden" name="return_tab" value="overview" />
              <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
              <select name="registrationStatus" onchange="this.form.submit()" class="w-full sm:w-auto rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs font-semibold text-th-ink">
                <option value="open" <?= $ev['registrationStatus'] === 'open' ? 'selected' : '' ?>>Daftar: Buka</option>
                <option value="upcoming" <?= $ev['registrationStatus'] === 'upcoming' ? 'selected' : '' ?>>Daftar: Segera</option>
                <option value="closed" <?= $ev['registrationStatus'] === 'closed' ? 'selected' : '' ?>>Daftar: Tutup</option>
              </select>
            </form>

            <form method="post" action="<?= e($actionUrl) ?>" class="w-full sm:w-auto">
              <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
              <input type="hidden" name="action" value="toggle_event_status" />
              <input type="hidden" name="return_tab" value="overview" />
              <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
              <select name="executionStatus" onchange="this.form.submit()" class="w-full sm:w-auto rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs font-semibold text-th-ink">
                <option value="upcoming" <?= $ev['executionStatus'] === 'upcoming' ? 'selected' : '' ?>>Lomba: Terjadwal</option>
                <option value="ongoing" <?= $ev['executionStatus'] === 'ongoing' ? 'selected' : '' ?>>Lomba: Berlangsung</option>
                <option value="paused" <?= $ev['executionStatus'] === 'paused' ? 'selected' : '' ?>>Lomba: Dijeda</option>
                <option value="finished" <?= $ev['executionStatus'] === 'finished' ? 'selected' : '' ?>>Lomba: Selesai</option>
              </select>
            </form>

            <a href="<?= e($actionUrl . '?tab=events&edit=' . urlencode($ev['slug'])) ?>" class="px-3 py-1.5 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs font-bold text-th-accent-ink">
              Edit
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
