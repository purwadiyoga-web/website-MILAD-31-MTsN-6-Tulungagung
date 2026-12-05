<?php
declare(strict_types=1);
?>

<div class="space-y-6">
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 sm:p-8">
    <h2 class="font-heading font-extrabold text-lg text-th-ink mb-1">Kelola Link Juknis PDF, Google Form &amp; Brosur</h2>
    <p class="text-xs text-th-ink-muted mb-6">
      Anda bisa memasukkan tautan Google Drive / URL langsung atau mengunggah file PDF/gambar baru dari komputer untuk otomatis diperbarui di modal popup beranda serta halaman masing-masing lomba.
    </p>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      <?php foreach ($events as $ev): ?>
        <?php
          $pdfReady = !empty($ev['juknis']['pdfUrl']);
          $pdfHref = $pdfReady ? resolve_media_url((string)$ev['juknis']['pdfUrl']) : '';
          $brosurHref = !empty($ev['brosur']['imageUrl']) ? resolve_media_url((string)$ev['brosur']['imageUrl']) : '';
        ?>
        <form method="post" action="<?= e($actionUrl) ?>" enctype="multipart/form-data" class="rounded-2xl bg-th-surface-alt/70 border border-th-border p-5 space-y-4">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="update_juknis_quick" />
          <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />

          <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-th-border">
            <div>
              <h3 class="font-heading font-extrabold text-sm text-th-ink"><?= e($ev['title']) ?></h3>
              <p class="text-[11px] text-th-ink-muted"><?= e($ev['shortTitle']) ?> · <?= e($ev['level']) ?></p>
            </div>
            <?php if ($pdfReady): ?>
              <a href="<?= e($pdfHref) ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1 rounded-full bg-brand-mint/15 border border-brand-mint/40 text-[11px] font-bold text-th-accent-ink hover:underline">
                Lihat PDF Aktif ↗
              </a>
            <?php else: ?>
              <span class="px-3 py-1 rounded-full bg-amber-500/15 border border-amber-500/35 text-[11px] font-bold text-amber-800 dark:text-amber-300">Belum Ada PDF</span>
            <?php endif; ?>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Kode Dokumen</label>
              <input name="documentCode" type="text" value="<?= e($ev['juknis']['documentCode'] ?? '') ?>" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
            </div>
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Label Update</label>
              <input name="lastUpdated" type="text" value="<?= e($ev['juknis']['lastUpdated'] ?? '') ?>" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Link / Path Juknis PDF</label>
            <input name="pdfUrl" type="text" value="<?= e($ev['juknis']['pdfUrl'] ?? '') ?>" placeholder="assets/juknis/file.pdf atau https://..." class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Nama File Unduhan</label>
              <input name="pdfFileName" type="text" value="<?= e($ev['juknis']['pdfFileName'] ?? '') ?>" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
            </div>
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Unggah PDF Baru (Max 8 MB)</label>
              <input name="juknis_pdf_file" type="file" accept="application/pdf" class="w-full text-[11px] text-th-ink-muted file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Link Google Form Pendaftaran</label>
            <input name="googleFormUrl" type="url" value="<?= e($ev['registration']['googleFormUrl'] ?? '') ?>" placeholder="https://forms.gle/..." class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Link / Path Gambar Brosur</label>
              <input name="brosurImageUrl" type="text" value="<?= e($ev['brosur']['imageUrl'] ?? '') ?>" placeholder="assets/images/brosur.png" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
              <?php if ($brosurHref !== ''): ?>
                <a href="<?= e($brosurHref) ?>" target="_blank" rel="noopener noreferrer" class="inline-block mt-1 text-[11px] text-th-accent-ink hover:underline">Lihat gambar brosur ↗</a>
              <?php endif; ?>
            </div>
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Unggah Brosur Baru (Max 4 MB)</label>
              <input name="brosur_image_file" type="file" accept="image/png,image/jpeg,image/webp" class="w-full text-[11px] text-th-ink-muted file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />
            </div>
          </div>

          <?php
            $evRulesText = WebmasterModel::formatGeneralRulesText((array)($ev['juknis']['generalRules'] ?? []));
            $evCriteriaText = WebmasterModel::formatScoringCriteriaText((array)($ev['juknis']['scoringCriteria'] ?? []));
            $evPrizesText = WebmasterModel::formatPrizesText((array)($ev['juknis']['prizes'] ?? []));
            $evRuleCount = count((array)($ev['juknis']['generalRules'] ?? []));
          ?>
          <details class="rounded-xl bg-th-surface border border-th-border p-3.5 group">
            <summary class="cursor-pointer list-none flex items-center justify-between gap-2 text-xs font-heading font-bold text-th-ink select-none">
              <span>Edit Konten Pedoman Pelaksanaan (Ketentuan, Penilaian &amp; Hadiah)</span>
              <span class="text-[11px] font-semibold text-th-accent-ink shrink-0"><?= $evRuleCount ?> bab · Buka Editor ▾</span>
            </summary>
            <div class="mt-3 pt-3 border-t border-th-border space-y-3">
              <div>
                <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">
                  Ketentuan &amp; Teknis (<code class="text-th-accent-ink">## Judul Bab</code> + 1 baris = 1 poin)
                </label>
                <textarea name="generalRulesText" rows="7" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-2 text-[11px] text-th-ink font-mono leading-relaxed"><?= e($evRulesText) ?></textarea>
              </div>
              <div>
                <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">
                  Kriteria Penilaian (<code class="text-th-accent-ink">Aspek | Bobot | Indikator</code>)
                </label>
                <textarea name="scoringCriteriaText" rows="3" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-2 text-[11px] text-th-ink font-mono leading-relaxed"><?= e($evCriteriaText) ?></textarea>
              </div>
              <div>
                <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">
                  Hadiah &amp; Penghargaan (<code class="text-th-accent-ink">Peringkat / Juara | Hadiah</code>)
                </label>
                <textarea name="prizesText" rows="3" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-2 text-[11px] text-th-ink font-mono leading-relaxed"><?= e($evPrizesText) ?></textarea>
              </div>
            </div>
          </details>

          <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-th-ink cursor-pointer">
              <input type="checkbox" name="isJuknisReady" value="1" <?= !empty($ev['juknis']['isJuknisReady']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
              <span>Tersedia untuk diunduh</span>
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
              Simpan Dokumen <?= e($ev['shortTitle']) ?>
            </button>
          </div>
        </form>
      <?php endforeach; ?>
    </div>
  </section>
</div>
