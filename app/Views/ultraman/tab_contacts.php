<?php
declare(strict_types=1);
?>

<div class="space-y-6">
  <!-- Sekretariat & Grup WA Global -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 sm:p-8">
    <h2 class="font-heading font-extrabold text-lg text-th-ink mb-1">Contact Person &amp; Grup WhatsApp Utama Sekretariat</h2>
    <p class="text-xs text-th-ink-muted mb-5">Ditampilkan di footer seluruh halaman, tombol beranda, dan portal KOMPAKBIMA. Nomor HP berawalan <code>08...</code> otomatis diubah ke link <code>https://wa.me/62...</code>.</p>

    <form method="post" action="<?= e($actionUrl) ?>" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
      <input type="hidden" name="action" value="save_contacts_global" />

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama CP 1 Sekretariat *</label>
          <input name="secretariatContactPerson" type="text" required value="<?= e($site['secretariatContactPerson'] ?? '') ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">No. HP / WhatsApp CP 1 *</label>
          <input name="secretariatPhone" type="tel" required value="<?= e($site['secretariatPhone'] ?? '') ?>" placeholder="085856937701" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Website Resmi Utama Madrasah (Footer)</label>
          <input name="officialWebsite" type="text" value="<?= e($site['officialWebsite'] ?? 'https://mtsn6tulungagung.sch.id') ?>" placeholder="https://mtsn6tulungagung.sch.id" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama CP 2 Sekretariat (Opsional)</label>
          <input name="secretariatContactPerson2" type="text" value="<?= e($site['secretariatContactPerson2'] ?? '') ?>" placeholder="Bu Efi Zuliantika" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">No. HP / WhatsApp CP 2 (Opsional)</label>
          <input name="secretariatPhone2" type="tel" value="<?= e($site['secretariatPhone2'] ?? '') ?>" placeholder="085232883171" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
        </div>
      </div>

      <div>
        <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Alamat Sekretariat</label>
        <input name="address" type="text" value="<?= e($site['address'] ?? '') ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
      </div>
      <input type="hidden" name="secretariatEmail" value="<?= e($site['secretariatEmail'] ?? '') ?>" />
      <input type="hidden" name="instagramHandle" value="<?= e($site['instagramHandle'] ?? '') ?>" />

      <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 space-y-3">
        <label class="flex items-center gap-2.5 text-xs font-heading font-bold text-th-ink cursor-pointer">
          <input type="checkbox" name="whatsappGroupEnabled" value="1" <?= !empty($site['whatsappGroupEnabled']) ? 'checked' : '' ?> class="w-4 h-4 accent-emerald-500" />
          <span>Tampilkan Tombol Gabung Grup WhatsApp Resmi di Beranda &amp; Footer</span>
        </label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama / Label Tombol Grup WA</label>
            <input name="whatsappGroupLabel" type="text" value="<?= e($site['whatsappGroupLabel'] ?? 'Grup WA Resmi MILAD') ?>" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
          </div>
          <div>
            <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Link Undangan Grup WhatsApp (https://chat.whatsapp.com/...)</label>
            <input name="whatsappGroupUrl" type="url" value="<?= e($site['whatsappGroupUrl'] ?? '') ?>" placeholder="https://chat.whatsapp.com/..." class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
          </div>
        </div>
      </div>

      <button type="submit" class="px-7 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide">
        Simpan CP &amp; Grup WA Utama
      </button>
    </form>
  </section>

  <!-- Per-Event CP & Grup WA -->
  <section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 sm:p-8 space-y-4">
    <div>
      <h2 class="font-heading font-extrabold text-lg text-th-ink">CP &amp; Grup WhatsApp Per Cabang Lomba</h2>
      <p class="text-xs text-th-ink-muted">Setiap cabang lomba dapat memiliki penanggung jawab serta grup WhatsApp khusus peserta &amp; pembina.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <?php foreach ($events as $ev): ?>
        <form method="post" action="<?= e($actionUrl) ?>" class="rounded-xl bg-th-surface-alt/70 border border-th-border p-5 space-y-3">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />
          <input type="hidden" name="action" value="update_event_contact" />
          <input type="hidden" name="slug" value="<?= e($ev['slug']) ?>" />

          <div class="flex items-center justify-between gap-2 pb-2 border-b border-th-border">
            <h3 class="font-heading font-bold text-sm text-th-ink"><?= e($ev['title']) ?></h3>
            <?php if (!empty($ev['registration']['contactPersonPhone'])): ?>
              <a href="<?= e($ev['registration']['whatsappUrl']) ?>" target="_blank" rel="noopener noreferrer" class="text-[11px] font-bold text-th-accent-ink hover:underline">Tes Link WA →</a>
            <?php endif; ?>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Nama CP</label>
              <input name="contactPersonName" type="text" required value="<?= e($ev['registration']['contactPersonName'] ?? '') ?>" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
            </div>
            <div>
              <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">No. HP / WA</label>
              <input name="contactPersonPhone" type="tel" required value="<?= e($ev['registration']['contactPersonPhone'] ?? '') ?>" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Label Grup WA Lomba</label>
            <input name="whatsappGroupLabel" type="text" value="<?= e($ev['registration']['whatsappGroupLabel'] ?? 'Grup WA Peserta & Pembina') ?>" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
          </div>
          <div>
            <label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">URL Grup WhatsApp Lomba</label>
            <input name="whatsappGroupUrl" type="url" value="<?= e($ev['registration']['whatsappGroupUrl'] ?? '') ?>" placeholder="https://chat.whatsapp.com/..." class="w-full rounded-lg bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" />
          </div>

          <button type="submit" class="px-4 py-2 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs">
            Update CP &amp; WA <?= e($ev['shortTitle']) ?>
          </button>
        </form>
      <?php endforeach; ?>
    </div>
  </section>
</div>
