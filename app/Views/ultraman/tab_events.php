<?php
declare(strict_types=1);

$editingEvent = $editingEvent ?? null;
$isEditMode = is_array($editingEvent);
$icons = get_available_event_icons();
$formEv = $isEditMode ? $editingEvent : [
    'slug' => '',
    'isStandalonePortal' => false,
    'isVisible' => true,
    'registrationStatus' => 'upcoming',
    'executionStatus' => 'upcoming',
    'title' => '',
    'shortTitle' => '',
    'category' => 'Cabang Lomba',
    'level' => 'SD/MI Sederajat',
    'format' => 'Individu / Beregu',
    'iconKey' => 'trophy',
    'summary' => '',
    'description' => '',
    'schedule' => [
        'registrationPeriod' => '',
        'technicalMeeting' => '',
        'competitionDate' => '',
        'venue' => 'Kampus MTsN 6 Tulungagung',
        'quota' => 'Terbuka',
    ],
    'registration' => [
        'fee' => 'Gratis / Mengikuti Ketentuan',
        'googleFormUrl' => '',
        'contactPersonName' => $site['secretariatContactPerson'] ?? 'Panitia Lomba',
        'contactPersonPhone' => $site['secretariatPhone'] ?? '',
        'whatsappGroupLabel' => 'Grup WA Peserta & Pembina',
        'whatsappGroupUrl' => '',
        'quickSteps' => [],
    ],
    'juknis' => [
        'documentCode' => '',
        'lastUpdated' => 'Resmi · Petunjuk Teknis',
        'pdfFileName' => '',
        'pdfUrl' => '',
        'isJuknisReady' => true,
        'generalRules' => [],
    ],
    'brosur' => [
        'headline' => '',
        'subheadline' => '',
        'imageUrl' => '',
        'highlights' => [],
    ],
    'partner' => [
        'name' => '',
        'logoUrl' => '',
    ],
];
$quickStepsText = implode("\n", (array)($formEv['registration']['quickSteps'] ?? []));
$highlightsText = implode("\n", (array)($formEv['brosur']['highlights'] ?? []));
$generalRulesText = WebmasterModel::formatGeneralRulesText((array)($formEv['juknis']['generalRules'] ?? []));
$scoringCriteriaText = WebmasterModel::formatScoringCriteriaText((array)($formEv['juknis']['scoringCriteria'] ?? []));
$prizesText = WebmasterModel::formatPrizesText((array)($formEv['juknis']['prizes'] ?? []));
$existingRuleCount = count((array)($formEv['juknis']['generalRules'] ?? []));
?>

<div class="space-y-6">
  <!-- Bulk Registration Control -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h2 class="font-heading font-extrabold text-sm text-th-ink">Start / Stop Pendaftaran Massal</h2>
      <p class="text-xs text-th-ink-muted">Buka atau tutup pendaftaran seluruh cabang lomba (tersinkronisasi otomatis ke portal KOMPAKBIMA).</p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
      <form method="post" action="<?= e($actionUrl) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
        <input type="hidden" name="action" value="bulk_registration" />
        <input type="hidden" name="registrationStatus" value="open" />
        <button type="submit" class="px-4 py-2 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
          Start Semua Pendaftaran
        </button>
      </form>
      <form method="post" action="<?= e($actionUrl) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
        <input type="hidden" name="action" value="bulk_registration" />
        <input type="hidden" name="registrationStatus" value="closed" />
        <button type="submit" class="px-4 py-2 rounded-full bg-red-500/15 hover:bg-red-500/25 border border-red-500/35 text-red-700 dark:text-rose-200 font-heading font-bold text-xs">
          Stop Semua Pendaftaran
        </button>
      </form>
    </div>
  </section>

  <!-- Event List -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-heading font-extrabold text-lg text-th-ink">Daftar Cabang Lomba Aktif (<?= count($events) ?>)</h2>
        <p class="text-xs text-th-ink-muted">Atur urutan tampil, sembunyikan sementara, ubah status pendaftaran &amp; pelaksanaan, atau hapus event.</p>
      </div>
      <?php if ($isEditMode): ?>
        <a href="<?= e($actionUrl . '?tab=events#event-editor') ?>" class="px-4 py-2 rounded-full bg-brand-mint text-brand-darker font-heading font-extrabold text-xs">
          + Tambah Event Baru
        </a>
      <?php endif; ?>
    </div>

    <div class="space-y-3">
      <?php $totalEv = count($events); ?>
      <?php foreach ($events as $idx => $ev): ?>
        <?php
          $regMeta = get_registration_status_meta($ev);
          $execMeta = get_execution_status_meta($ev);
          $isStandalone = !empty($ev['isStandalonePortal']);
          $isVisible = ($ev['isVisible'] ?? true) === true;
        ?>
        <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
          <div class="min-w-0 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-2 py-0.5 rounded-md bg-th-surface border border-th-border text-[10px] font-bold text-th-ink-muted">#<?= $idx + 1 ?></span>
              <h3 class="font-heading font-extrabold text-sm text-th-ink"><?= e($ev['title']) ?></h3>
              <?php if ($isStandalone): ?>
                <span class="px-2 py-0.5 rounded-full bg-brand-mint/20 border border-brand-mint/40 text-[10px] font-bold text-th-accent-ink">Portal Khusus</span>
              <?php endif; ?>
              <?php if (!$isVisible): ?>
                <span class="px-2 py-0.5 rounded-full bg-red-500/15 border border-red-500/35 text-[10px] font-bold text-red-700 dark:text-rose-200">Tersembunyi</span>
              <?php endif; ?>
            </div>
            <p class="text-xs text-th-ink-muted">
              Slug: <code class="text-th-accent-ink"><?= e($ev['slug']) ?></code> · <?= e($ev['level']) ?> · <?= e($ev['schedule']['competitionDate']) ?>
            </p>
            <div class="flex flex-wrap gap-1.5 pt-0.5">
              <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold <?= e($regMeta['badgeClass']) ?>"><?= e($regMeta['label']) ?></span>
              <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold <?= e($execMeta['badgeClass']) ?>"><?= e($execMeta['label']) ?></span>
              <?php if (!empty($ev['registration']['autoScheduleEnabled'])): ?>
                <span class="px-2.5 py-0.5 rounded-full bg-indigo-500/15 border border-indigo-400/35 text-[10px] font-bold text-indigo-800 dark:text-indigo-200">
                  Otomatis: <?= e(str_replace('T', ' ', (string)($ev['registration']['autoOpenAt'] ?? '-'))) ?> → <?= e(str_replace('T', ' ', (string)($ev['registration']['autoCloseAt'] ?? '-'))) ?> WIB
                </span>
              <?php endif; ?>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2 w-full xl:w-auto shrink-0">
            <!-- Status Pendaftaran -->
            <form method="post" action="<?= e($actionUrl) ?>" class="w-full sm:w-auto">
              <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
              <input type="hidden" name="action" value="toggle_event_status" />
              <input type="hidden" name="return_tab" value="events" />
              <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
              <select name="registrationStatus" onchange="this.form.submit()" aria-label="Status pendaftaran" class="w-full sm:w-auto rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs font-semibold text-th-ink">
                <option value="open" <?= $ev['registrationStatus'] === 'open' ? 'selected' : '' ?>>Daftar: Buka</option>
                <option value="upcoming" <?= $ev['registrationStatus'] === 'upcoming' ? 'selected' : '' ?>>Daftar: Segera</option>
                <option value="closed" <?= $ev['registrationStatus'] === 'closed' ? 'selected' : '' ?>>Daftar: Tutup</option>
              </select>
            </form>

            <!-- Status Pelaksanaan -->
            <form method="post" action="<?= e($actionUrl) ?>" class="w-full sm:w-auto">
              <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
              <input type="hidden" name="action" value="toggle_event_status" />
              <input type="hidden" name="return_tab" value="events" />
              <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
              <select name="executionStatus" onchange="this.form.submit()" aria-label="Status pelaksanaan" class="w-full sm:w-auto rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs font-semibold text-th-ink">
                <option value="upcoming" <?= $ev['executionStatus'] === 'upcoming' ? 'selected' : '' ?>>Lomba: Terjadwal</option>
                <option value="ongoing" <?= $ev['executionStatus'] === 'ongoing' ? 'selected' : '' ?>>Lomba: Berlangsung</option>
                <option value="paused" <?= $ev['executionStatus'] === 'paused' ? 'selected' : '' ?>>Lomba: Dijeda</option>
                <option value="finished" <?= $ev['executionStatus'] === 'finished' ? 'selected' : '' ?>>Lomba: Selesai</option>
              </select>
            </form>

            <!-- Tampil / Sembunyikan -->
            <form method="post" action="<?= e($actionUrl) ?>" class="inline">
              <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
              <input type="hidden" name="action" value="toggle_event_status" />
              <input type="hidden" name="return_tab" value="events" />
              <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
              <input type="hidden" name="isVisible" value="<?= $isVisible ? '0' : '1' ?>" />
              <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs font-bold text-th-ink">
                <?= $isVisible ? 'Sembunyikan' : 'Tampilkan' ?>
              </button>
            </form>

            <!-- Urutan Naik / Turun -->
            <?php if ($idx > 0): ?>
              <form method="post" action="<?= e($actionUrl) ?>" class="inline">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
                <input type="hidden" name="action" value="move_event" />
                <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
                <input type="hidden" name="direction" value="up" />
                <button type="submit" title="Geser naik" class="px-2 py-1.5 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs font-bold text-th-ink">↑</button>
              </form>
            <?php endif; ?>
            <?php if ($idx < $totalEv - 1): ?>
              <form method="post" action="<?= e($actionUrl) ?>" class="inline">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
                <input type="hidden" name="action" value="move_event" />
                <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
                <input type="hidden" name="direction" value="down" />
                <button type="submit" title="Geser turun" class="px-2 py-1.5 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs font-bold text-th-ink">↓</button>
              </form>
            <?php endif; ?>

            <a href="<?= e($actionUrl . '?tab=events&edit=' . urlencode($ev['slug']) . '#event-editor') ?>" class="px-3 py-1.5 rounded-lg bg-brand-mint/20 hover:bg-brand-mint/30 border border-brand-mint/40 text-xs font-bold text-th-accent-ink">
              Edit
            </a>

            <?php if (!$isStandalone): ?>
              <form method="post" action="<?= e($actionUrl) ?>" class="inline" onsubmit="return confirm('Hapus cabang lomba <?= e($ev['shortTitle']) ?> secara permanen?');">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
                <input type="hidden" name="action" value="delete_event" />
                <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />
                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-500/15 hover:bg-red-500/25 border border-red-500/35 text-xs font-bold text-red-700 dark:text-rose-200">
                  Hapus
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Add / Edit Event Form -->
  <section id="event-editor" class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
      <div>
        <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink">
          <?= $isEditMode ? 'Mode Edit Cabang Lomba' : 'Tambah Cabang Lomba Baru' ?>
        </p>
        <h2 class="font-heading font-black text-xl text-th-ink">
          <?= $isEditMode ? e($formEv['title']) : 'Formulir Event / Perlombaan Baru' ?>
        </h2>
      </div>
      <?php if ($isEditMode): ?>
        <a href="<?= e($actionUrl . '?tab=events') ?>" class="px-4 py-2 rounded-full bg-th-surface-alt border border-th-border text-xs font-bold text-th-ink-muted hover:text-th-ink">
          Batal Edit
        </a>
      <?php endif; ?>
    </div>

    <form method="post" action="<?= e($actionUrl) ?>" enctype="multipart/form-data" class="space-y-5">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
      <input type="hidden" name="action" value="save_event" />
      <?php if ($isEditMode): ?>
        <input type="hidden" name="existing_slug" value="<?= e($formEv['slug']) ?>" />
        <input type="hidden" name="preserveDetailedRules" value="1" />
      <?php endif; ?>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Judul Lengkap Lomba *</label>
          <input name="title" type="text" required value="<?= e($formEv['title']) ?>" placeholder="Misal: MHQ Juz 30 Tingkat SD/MI 2027" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama Singkat (Header) *</label>
          <input name="shortTitle" type="text" required value="<?= e($formEv['shortTitle']) ?>" placeholder="Misal: MHQ Juz 30" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Slug URL</label>
          <input name="slug" type="text" value="<?= e($formEv['slug']) ?>" <?= !empty($formEv['isStandalonePortal']) ? 'readonly' : '' ?> placeholder="otomatis-dari-judul" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Kategori</label>
          <input name="category" type="text" value="<?= e($formEv['category']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Jenjang Peserta</label>
          <input name="level" type="text" value="<?= e($formEv['level']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Format Lomba</label>
          <input name="format" type="text" value="<?= e($formEv['format']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Ikon Cabang Lomba</label>
          <select name="iconKey" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink">
            <?php foreach ($icons as $iconVal => $iconLabel): ?>
              <option value="<?= e($iconVal) ?>" <?= ($formEv['iconKey'] ?? 'trophy') === $iconVal ? 'selected' : '' ?>><?= e($iconLabel) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Status Pendaftaran</label>
          <select name="registrationStatus" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink">
            <option value="open" <?= $formEv['registrationStatus'] === 'open' ? 'selected' : '' ?>>Dibuka (Open)</option>
            <option value="upcoming" <?= $formEv['registrationStatus'] === 'upcoming' ? 'selected' : '' ?>>Segera Dibuka (Upcoming)</option>
            <option value="closed" <?= $formEv['registrationStatus'] === 'closed' ? 'selected' : '' ?>>Ditutup (Closed)</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Status Pelaksanaan</label>
          <select name="executionStatus" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink">
            <option value="upcoming" <?= $formEv['executionStatus'] === 'upcoming' ? 'selected' : '' ?>>Terjadwal (Upcoming)</option>
            <option value="ongoing" <?= $formEv['executionStatus'] === 'ongoing' ? 'selected' : '' ?>>Berlangsung (Ongoing)</option>
            <option value="paused" <?= $formEv['executionStatus'] === 'paused' ? 'selected' : '' ?>>Dijeda / Ditunda</option>
            <option value="finished" <?= $formEv['executionStatus'] === 'finished' ? 'selected' : '' ?>>Selesai (Finished)</option>
          </select>
        </div>
        <div class="flex items-end pb-2">
          <label class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink cursor-pointer">
            <input type="checkbox" name="isVisible" value="1" <?= !empty($formEv['isVisible']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
            <span>Tampilkan di Header &amp; Beranda</span>
          </label>
        </div>
      </div>

      <!-- Auto Schedule Buka & Tutup Pendaftaran -->
      <div class="rounded-xl bg-th-surface-alt/60 border border-th-border p-4 space-y-3">
        <div class="flex items-center justify-between">
          <label class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink cursor-pointer">
            <input type="checkbox" name="autoScheduleEnabled" value="1" <?= !empty($formEv['registration']['autoScheduleEnabled']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
            <span>Aktifkan Jadwal Otomatis Buka &amp; Tutup Pendaftaran (Tanpa Intervensi Webmaster)</span>
          </label>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Waktu Otomatis Buka (Tanggal &amp; Jam WIB)</label>
            <input name="autoOpenAt" type="datetime-local" value="<?= e($formEv['registration']['autoOpenAt'] ?? '') ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" />
          </div>
          <div>
            <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Waktu Otomatis Tutup (Tanggal &amp; Jam WIB)</label>
            <input name="autoCloseAt" type="datetime-local" value="<?= e($formEv['registration']['autoCloseAt'] ?? '') ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" />
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Ringkasan Singkat (Kartu Beranda)</label>
          <input name="summary" type="text" value="<?= e($formEv['summary']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Biaya Pendaftaran</label>
          <input name="fee" type="text" value="<?= e($formEv['registration']['fee']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <div>
        <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Deskripsi Lengkap Cabang Lomba</label>
        <textarea name="description" rows="3" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink"><?= e($formEv['description']) ?></textarea>
      </div>

      <!-- Jadwal & Lokasi -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2 border-t border-th-border">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Periode Pendaftaran</label>
          <input name="registrationPeriod" type="text" value="<?= e($formEv['schedule']['registrationPeriod']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Technical Meeting</label>
          <input name="technicalMeeting" type="text" value="<?= e($formEv['schedule']['technicalMeeting']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Hari &amp; Tanggal Pelaksanaan</label>
          <input name="competitionDate" type="text" value="<?= e($formEv['schedule']['competitionDate']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tempat / Lokasi Lomba</label>
          <input name="venue" type="text" value="<?= e($formEv['schedule']['venue']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Kuota Peserta</label>
          <input name="quota" type="text" value="<?= e($formEv['schedule']['quota']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <!-- Pendaftaran, CP & Grup WA -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2 border-t border-th-border">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Link Google Form Pendaftaran</label>
          <input name="googleFormUrl" type="url" value="<?= e($formEv['registration']['googleFormUrl']) ?>" placeholder="https://forms.gle/..." class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama Contact Person</label>
          <input name="contactPersonName" type="text" value="<?= e($formEv['registration']['contactPersonName']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">No. HP / WhatsApp CP</label>
          <input name="contactPersonPhone" type="tel" value="<?= e($formEv['registration']['contactPersonPhone']) ?>" placeholder="0858..." class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Label Grup WA Lomba</label>
          <input name="whatsappGroupLabel" type="text" value="<?= e($formEv['registration']['whatsappGroupLabel']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Link Grup WhatsApp Lomba</label>
          <input name="whatsappGroupUrl" type="url" value="<?= e($formEv['registration']['whatsappGroupUrl']) ?>" placeholder="https://chat.whatsapp.com/..." class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <!-- Juknis PDF & Brosur -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2 border-t border-th-border">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Kode Dokumen Juknis</label>
          <input name="documentCode" type="text" value="<?= e($formEv['juknis']['documentCode']) ?>" placeholder="JUKNIS-LOMBA-2027" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Keterangan / Tanggal Update Juknis</label>
          <input name="juknisLastUpdated" type="text" value="<?= e($formEv['juknis']['lastUpdated']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama File Unduhan PDF</label>
          <input name="pdfFileName" type="text" value="<?= e($formEv['juknis']['pdfFileName']) ?>" placeholder="Juknis-Lomba.pdf" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">URL / Path Juknis PDF</label>
          <input name="pdfUrl" type="text" value="<?= e($formEv['juknis']['pdfUrl']) ?>" placeholder="assets/juknis/file.pdf atau https://..." class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Atau Unggah File PDF Baru (Max 8 MB)</label>
          <input name="juknis_pdf_file" type="file" accept="application/pdf" class="w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Headline Brosur</label>
          <input name="brosurHeadline" type="text" value="<?= e($formEv['brosur']['headline']) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">URL / Path Gambar Brosur</label>
          <input name="brosurImageUrl" type="text" value="<?= e($formEv['brosur']['imageUrl']) ?>" placeholder="assets/images/brosur.png" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Atau Unggah Gambar Brosur</label>
          <input name="brosur_image_file" type="file" accept="image/png,image/jpeg,image/webp" class="w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
        </div>
      </div>

      <div class="flex items-center gap-2">
        <label class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink cursor-pointer">
          <input type="checkbox" name="isJuknisReady" value="1" <?= !empty($formEv['juknis']['isJuknisReady']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
          <span>Tandai Dokumen Juknis Sudah Tersedia</span>
        </label>
      </div>

      <!-- Rekanan / Partner Lomba -->
      <div class="rounded-xl bg-th-surface-alt/60 border border-th-border p-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-accent-ink">Rekanan / Sponsor Cabang Lomba (Opsional)</p>
            <p class="text-[11px] text-th-ink-muted">Kosongkan kolom di bawah ini jika cabang lomba tidak memiliki rekanan — tidak akan ditampilkan di website.</p>
          </div>
          <?php if (!empty($formEv['partner']['logoUrl'])): ?>
            <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-white border border-th-border shadow-xs">
              <img src="<?= e(resolve_media_url((string)$formEv['partner']['logoUrl'])) ?>" alt="Preview logo rekanan" class="h-7 w-auto max-w-[140px] object-contain" />
            </span>
          <?php endif; ?>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama Rekanan / Partner</label>
            <input name="partnerName" type="text" value="<?= e($formEv['partner']['name'] ?? '') ?>" placeholder="Contoh: Genza Education cabang Kalangbret..." class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Link / Path Logo Rekanan</label>
            <input name="partnerLogoUrl" type="text" value="<?= e($formEv['partner']['logoUrl'] ?? '') ?>" placeholder="https://... atau assets/images/..." class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Atau Upload Logo Rekanan (Max 2.5 MB)</label>
            <input name="partner_logo_file" type="file" accept="image/png,image/jpeg,image/webp" class="w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
          </div>
        </div>
      </div>

      <!-- Langkah Pendaftaran & Highlight Brosur -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-th-border">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Alur Pendaftaran (1 Baris = 1 Poin)</label>
          <textarea name="quickStepsText" rows="4" placeholder="1. Siapkan berkas...&#10;2. Isi formulir pendaftaran..." class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-xs text-th-ink"><?= e($quickStepsText) ?></textarea>
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Poin Highlight Brosur (1 Baris = 1 Poin)</label>
          <textarea name="highlightsText" rows="4" placeholder="Trophy &amp; Sertifikat&#10;Tingkat SD/MI Sederajat..." class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-xs text-th-ink"><?= e($highlightsText) ?></textarea>
        </div>
      </div>

      <!-- Konten Pedoman Pelaksanaan / Juknis (Ditampilkan di Halaman Event) -->
      <div class="rounded-2xl bg-th-surface-alt/60 border border-th-border p-4 sm:p-5 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-th-border pb-3">
          <div>
            <p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-accent-ink">Isi Pedoman Pelaksanaan (Halaman Event)</p>
            <h3 class="font-heading font-extrabold text-sm text-th-ink">Ketentuan &amp; Teknis, Kriteria Penilaian, serta Hadiah</h3>
          </div>
          <?php if ($existingRuleCount > 0): ?>
            <span class="px-2.5 py-1 rounded-full bg-brand-mint/15 border border-brand-mint/35 text-[11px] font-bold text-th-accent-ink"><?= $existingRuleCount ?> Bab Ketentuan Tersimpan</span>
          <?php endif; ?>
        </div>

        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">
            Ketentuan &amp; Teknis Pelaksanaan
            <span class="font-normal text-th-ink-muted">(Awali judul bab dengan <code class="text-th-accent-ink">## Judul Bab</code>, lalu 1 baris = 1 poin)</span>
          </label>
          <textarea name="generalRulesText" rows="10" placeholder="## Ketentuan Umum&#10;Peserta adalah siswa aktif SD/MI...&#10;&#10;## Teknis Perlombaan&#10;Durasi tampil maksimal 10 menit..." class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-xs text-th-ink font-mono leading-relaxed"><?= e($generalRulesText) ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">
              Kriteria Penilaian
              <span class="font-normal text-th-ink-muted">(Format: <code class="text-th-accent-ink">Aspek | Bobot | Indikator</code>)</span>
            </label>
            <textarea name="scoringCriteriaText" rows="5" placeholder="Vokal (Suara &amp; Lagu) | 40% | Keutuhan &amp; Power Suara...&#10;Adab dan Syair | 25% | Muro'atul kalimat..." class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-xs text-th-ink font-mono leading-relaxed"><?= e($scoringCriteriaText) ?></textarea>
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">
              Hadiah &amp; Penghargaan
              <span class="font-normal text-th-ink-muted">(Format: <code class="text-th-accent-ink">Peringkat / Juara | Hadiah</code>)</span>
            </label>
            <textarea name="prizesText" rows="5" placeholder="Juara 1, 2 &amp; 3 | Tropi + Sertifikat + Uang Pembinaan&#10;Juara Harapan 1, 2 &amp; 3 | Piagam Penghargaan" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-xs text-th-ink font-mono leading-relaxed"><?= e($prizesText) ?></textarea>
          </div>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-3 pt-2">
        <button type="submit" class="px-7 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide shadow-lg shadow-brand-mint/20">
          <?= $isEditMode ? 'Simpan Perubahan Event' : 'Tambahkan Cabang Lomba' ?>
        </button>
      </div>
    </form>
  </section>
</div>
