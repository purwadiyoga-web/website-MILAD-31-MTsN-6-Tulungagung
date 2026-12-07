<?php
declare(strict_types=1);

$loadKompakbimaLibs = true;
require __DIR__ . '/../layouts/top.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink-muted hover:text-th-accent-ink transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Portal KOMPAKBIMA
    </a>
    <button id="btn-koor-logout" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs transition-colors">
      Keluar Akun
    </button>
  </div>

  <div id="koor-alert" class="hidden mb-5 rounded-xl px-4 py-3 text-sm"></div>

  <div id="koor-root" class="space-y-6">
    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-8 text-center text-sm text-th-ink-muted">
      Memuat workspace koordinator sekolah...
    </div>
  </div>
</div>

<!-- Modal Edit Biodata Siswa Kolektif -->
<div id="modal-edit-student" class="hidden fixed inset-0 z-[70] bg-black/75 backdrop-blur-sm p-4 flex items-center justify-center">
  <div class="w-full max-w-2xl rounded-2xl bg-th-surface border border-th-border-strong p-6 max-h-[90vh] overflow-y-auto shadow-2xl">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-heading font-extrabold text-lg text-th-ink">Edit Biodata Siswa Kolektif</h3>
      <button id="btn-close-edit-student" type="button" class="text-th-ink-muted hover:text-th-ink text-sm font-bold">Tutup</button>
    </div>
    <form id="form-edit-student" class="space-y-4">
      <input id="es-id" type="hidden" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama Lengkap *</label><input id="es-nama" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Asal Sekolah *</label><input id="es-sekolah" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tempat Lahir *</label><input id="es-tempat" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tanggal Lahir *</label><input id="es-tanggal" type="date" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Ortu / Guru PJ *</label><input id="es-pj" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">No. HP PJ *</label><input id="es-hp" type="tel" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
      </div>
      <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Alamat Lengkap *</label><textarea id="es-alamat" rows="2" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink"></textarea></div>
      <div class="flex justify-end gap-3 pt-2">
        <button id="btn-cancel-edit-student" type="button" class="px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Batal</button>
        <button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var U = window.KompakbimaUtils;
  var root = document.getElementById('koor-root');
  var alertBox = document.getElementById('koor-alert');
  var modal = document.getElementById('modal-edit-student');

  var state = {
    coordinator: null,
    participants: [],
    settings: null,
    search: '',
    selectedIds: {},
    revealedPasswords: {}
  };

  function showAlert(msg, isError) {
    alertBox.textContent = msg;
    alertBox.className = 'mb-5 rounded-xl px-4 py-3 text-sm border ' + (isError
      ? 'bg-red-50 dark:bg-rose-500/15 border-red-200 dark:border-rose-400/40 text-red-700 dark:text-rose-200'
      : 'bg-brand-mint/15 border-brand-mint/40 text-th-accent-ink');
    alertBox.classList.remove('hidden');
  }

  function buildCoordHeader() {
    var c = state.coordinator;
    return {
      namaGuru: c.namaGuru,
      asalSekolah: c.asalSekolah,
      noHpGuru: c.noHpGuru,
      coordinatorUsername: c.portalUsername,
      coordinatorPassword: c.portalPassword || null
    };
  }

  function getFiltered() {
    var q = state.search.trim().toLowerCase();
    if (!q) return state.participants;
    return state.participants.filter(function (p) {
      return (p.nama || '').toLowerCase().indexOf(q) !== -1
        || (p.registrationCode || '').toLowerCase().indexOf(q) !== -1
        || (p.portalUsername || '').toLowerCase().indexOf(q) !== -1;
    });
  }

  function render() {
    var c = state.coordinator;
    if (!c) return;

    var certCfg = (state.settings && state.settings.certificate) || {};
    var certEnabled = certCfg.certificateEnabled !== false;
    function hasCertResult(p) {
      return Boolean(p && (p.peringkat || p.goldenTicket || p.skorAkhir != null || (Array.isArray(p.nilaiDetail) && p.nilaiDetail.length > 0) || p.nomorSertifikat));
    }

    var list = state.participants;
    var filtered = getFiltered();
    var paidCount = list.filter(function (p) { return p.hasPaymentProof; }).length;
    var lunasCount = list.filter(function (p) { return p.paymentStatus === 'lunas'; }).length;
    var needReprint = list.filter(function (p) { return p.dataRevision > p.pdfDownloadedRevision; }).length;
    var certReadyCount = list.filter(hasCertResult).length;
    var selectedCount = Object.keys(state.selectedIds).filter(function (k) { return state.selectedIds[k]; }).length;
    var verifJadwal = (state.settings && state.settings.verificationPeriodLabel) || '19–21 Januari 2027';

    var rowsDesktop = filtered.map(function (p) {
      var pass = state.revealedPasswords[p.id] || p.portalPassword;
      var checked = Boolean(state.selectedIds[p.id]);
      var hasResult = hasCertResult(p);
      return '<tr class="border-b border-th-border hover:bg-th-hover">' +
        '<td class="py-3 px-3"><input type="checkbox" class="chk-student accent-emerald-500" data-id="' + U.escapeHtml(p.id) + '" ' + (checked ? 'checked' : '') + ' /></td>' +
        '<td class="py-3 px-3 font-bold text-th-ink whitespace-nowrap">' + U.escapeHtml(p.registrationCode) + (p.dataRevision > p.pdfDownloadedRevision ? ' <span class="text-[10px] text-amber-700 dark:text-amber-300">(Revisi #' + p.dataRevision + ')</span>' : '') + '</td>' +
        '<td class="py-3 px-3"><p class="font-semibold text-th-ink">' + U.escapeHtml(p.nama) +
          (p.goldenTicket ? ' <span class="inline-block px-1.5 py-0.5 rounded bg-amber-400 text-brand-darker text-[10px] font-black ml-1">Golden Ticket</span>' : '') +
        '</p><p class="text-[11px] text-th-ink-muted">' + U.escapeHtml(U.formatTtlDisplay(p.tempatLahir, p.tanggalLahir)) +
          (hasResult ? ' · Rank #' + U.escapeHtml(p.peringkat || '-') + ' · Skor ' + U.escapeHtml(p.skorAkhir != null ? p.skorAkhir : '-') : '') +
        '</p></td>' +
        '<td class="py-3 px-3 text-xs"><p>User: <strong class="text-th-accent-ink">' + U.escapeHtml(p.portalUsername) + '</strong></p><p>Pass: <strong class="text-th-ink">' + U.escapeHtml(pass || '(Belum tersedia)') + '</strong> <button type="button" class="btn-reset-stu text-[11px] text-amber-700 dark:text-amber-300 hover:underline ml-1" data-id="' + U.escapeHtml(p.id) + '">Reset</button></p></td>' +
        '<td class="py-3 px-3 text-xs">' + (p.paymentStatus === 'lunas' ? '<span class="text-th-accent-ink font-bold">Lunas</span>' : (p.hasPaymentProof ? '<span class="text-amber-700 dark:text-amber-300 font-bold">Menunggu Verifikasi</span>' : '<span class="text-red-600 dark:text-rose-300">Belum Bayar</span>')) + '</td>' +
        '<td class="py-3 px-3 text-xs text-th-ink">' + U.escapeHtml(p.nomorTes || '-') + '</td>' +
        '<td class="py-3 px-3 text-right whitespace-nowrap space-x-1">' +
          '<button type="button" class="btn-edit-stu px-2.5 py-1 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">Edit</button>' +
          '<button type="button" class="btn-pdf-stu px-2.5 py-1 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">Bukti</button>' +
          '<button type="button" class="btn-card-stu px-2.5 py-1 rounded-lg bg-brand-mint/20 hover:bg-brand-mint/30 text-xs text-th-accent-ink font-semibold disabled:opacity-30" ' + (!p.hasPaymentProof ? 'disabled' : '') + ' data-id="' + U.escapeHtml(p.id) + '">Kartu</button>' +
          (certEnabled && hasResult
            ? '<button type="button" class="btn-cert-stu px-2.5 py-1 rounded-lg bg-violet-500/15 hover:bg-violet-500/25 border border-violet-500/30 text-xs text-violet-700 dark:text-violet-200 font-semibold" data-id="' + U.escapeHtml(p.id) + '">Sertifikat</button>' +
              '<button type="button" class="btn-cert-print-stu px-2 py-1 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">Cetak</button>'
            : '') +
        '</td>' +
      '</tr>';
    }).join('');

    var cardsMobile = filtered.map(function (p) {
      var pass = state.revealedPasswords[p.id] || p.portalPassword;
      var checked = Boolean(state.selectedIds[p.id]);
      var hasResult = hasCertResult(p);
      return '<div class="rounded-xl bg-th-surface-alt/80 border border-th-border p-4 space-y-2.5">' +
        '<div class="flex items-start justify-between gap-2">' +
          '<label class="flex items-center gap-2 text-xs font-bold text-th-ink"><input type="checkbox" class="chk-student accent-emerald-500" data-id="' + U.escapeHtml(p.id) + '" ' + (checked ? 'checked' : '') + ' /> ' + U.escapeHtml(p.registrationCode) + '</label>' +
          '<span class="text-[11px] font-bold ' + (p.paymentStatus === 'lunas' ? 'text-th-accent-ink' : (p.hasPaymentProof ? 'text-amber-700 dark:text-amber-300' : 'text-red-600 dark:text-rose-300')) + '">' + (p.paymentStatus === 'lunas' ? 'Lunas' : (p.hasPaymentProof ? 'Bukti Diunggah' : 'Belum Bayar')) + '</span>' +
        '</div>' +
        '<p class="font-heading font-bold text-sm text-th-ink">' + U.escapeHtml(p.nama) + (p.goldenTicket ? ' <span class="px-1.5 py-0.5 rounded bg-amber-400 text-brand-darker text-[10px] font-black ml-1">Golden Ticket</span>' : '') + '</p>' +
        '<div class="text-xs text-th-ink-muted space-y-0.5">' +
          '<p>Username: <strong class="text-th-accent-ink">' + U.escapeHtml(p.portalUsername) + '</strong> · Pass: <strong class="text-th-ink">' + U.escapeHtml(pass || '-') + '</strong></p>' +
          '<p>Nomor Tes: <strong class="text-th-ink">' + U.escapeHtml(p.nomorTes || '-') + '</strong>' + (hasResult ? ' · Rank #' + U.escapeHtml(p.peringkat || '-') + ' (Skor ' + U.escapeHtml(p.skorAkhir != null ? p.skorAkhir : '-') + ')' : '') + '</p>' +
        '</div>' +
        '<div class="flex flex-wrap gap-2 pt-1">' +
          '<button type="button" class="btn-edit-stu px-3 py-1.5 rounded-lg bg-th-surface border border-th-border text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">Edit</button>' +
          '<button type="button" class="btn-pdf-stu px-3 py-1.5 rounded-lg bg-th-surface border border-th-border text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">Bukti PDF</button>' +
          '<button type="button" class="btn-card-stu px-3 py-1.5 rounded-lg bg-brand-mint/20 text-xs text-th-accent-ink font-semibold disabled:opacity-30" ' + (!p.hasPaymentProof ? 'disabled' : '') + ' data-id="' + U.escapeHtml(p.id) + '">Kartu Tes</button>' +
          (certEnabled && hasResult
            ? '<button type="button" class="btn-cert-stu px-3 py-1.5 rounded-lg bg-violet-500/15 border border-violet-500/30 text-xs text-violet-700 dark:text-violet-200 font-semibold" data-id="' + U.escapeHtml(p.id) + '">Sertifikat PDF</button>' +
              '<button type="button" class="btn-cert-print-stu px-3 py-1.5 rounded-lg bg-th-surface border border-th-border text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">Cetak</button>'
            : '') +
          '<button type="button" class="btn-reset-stu px-3 py-1.5 rounded-lg bg-amber-100 dark:bg-amber-500/20 text-xs text-amber-800 dark:text-amber-200 font-semibold" data-id="' + U.escapeHtml(p.id) + '">Reset Pass</button>' +
        '</div>' +
      '</div>';
    }).join('');

    root.innerHTML =
      '<section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/80 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8">' +
        '<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">' +
          '<div class="flex-1 min-w-0">' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink">Dashboard Koordinator Kolektif Sekolah</p>' +
            '<h1 class="font-heading font-black text-2xl sm:text-3xl text-th-ink mt-1 break-words">' + U.escapeHtml(c.asalSekolah) + '</h1>' +
            '<div class="flex flex-wrap gap-x-5 gap-y-1 mt-2 text-xs text-th-ink-muted">' +
              '<span>Guru PJ: <strong class="text-th-ink">' + U.escapeHtml(c.namaGuru) + '</strong> (' + U.escapeHtml(c.noHpGuru) + ')</span>' +
              '<span>Username PJ: <strong class="text-th-accent-ink">' + U.escapeHtml(c.portalUsername) + '</strong></span>' +
              '<span>Password PJ: <strong class="text-th-accent-ink">' + U.escapeHtml(c.portalPassword || '(Gunakan password saat daftar)') + '</strong></span>' +
            '</div>' +
          '</div>' +
          '<div class="flex flex-wrap gap-2 w-full lg:w-auto lg:max-w-lg lg:justify-end">' +
            '<button id="btn-pj-cred-pdf" type="button" class="w-full sm:w-auto px-4 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Unduh Kredensial PJ (PDF)</button>' +
            '<button id="btn-all-proof-pdf" type="button" class="w-full sm:w-auto px-4 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">PDF Semua Bukti Daftar</button>' +
            '<button id="btn-all-card-pdf" type="button" ' + (paidCount === 0 ? 'disabled' : '') + ' class="w-full sm:w-auto px-4 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-extrabold text-xs">PDF Semua Nomor Tes</button>' +
            (certEnabled && certReadyCount > 0
              ? '<button id="btn-all-cert-pdf" type="button" class="w-full sm:w-auto px-4 py-2.5 rounded-full bg-violet-600 hover:bg-violet-700 text-white font-heading font-extrabold text-xs">PDF Semua Sertifikat (' + certReadyCount + ')</button>' +
                '<button id="btn-all-cert-print" type="button" class="w-full sm:w-auto px-4 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Cetak Semua Sertifikat</button>'
              : '') +
          '</div>' +
        '</div>' +

        '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-6 pt-6 border-t border-th-border text-xs">' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted">Total Siswa</p><p class="font-heading font-black text-xl text-th-ink mt-0.5">' + list.length + '</p></div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted">Sudah Unggah Bayar</p><p class="font-heading font-black text-xl text-th-accent-ink mt-0.5">' + paidCount + '</p></div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted">Lunas Terverifikasi</p><p class="font-heading font-black text-xl text-th-ink mt-0.5">' + lunasCount + '</p></div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted">Perlu Cetak Ulang PDF</p><p class="font-heading font-black text-xl text-amber-700 dark:text-amber-300 mt-0.5">' + needReprint + '</p></div>' +
        '</div>' +
      '</section>' +

      (needReprint > 0
        ? '<div class="rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-300 dark:border-amber-400/40 px-5 py-3.5 text-sm text-amber-900 dark:text-amber-100 flex flex-wrap items-center justify-between gap-3">' +
            '<span>Terdapat <strong>' + needReprint + ' siswa</strong> dengan biodata terbarui. Unduh ulang PDF Kolektif sebelum Verifikasi Data (' + U.escapeHtml(verifJadwal) + ').</span>' +
            '<button id="btn-reprint-all-alert" type="button" class="px-4 py-2 rounded-full bg-amber-400 text-brand-darker font-heading font-bold text-xs">Unduh Ulang PDF Kolektif</button>' +
          '</div>'
        : '') +

      '<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">' +
        '<section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6">' +
          '<h2 class="font-heading font-extrabold text-base text-th-ink mb-1">Unggah Bukti Pembayaran Kolektif</h2>' +
          '<p class="text-xs text-th-ink-muted mb-4">Centang siswa pada tabel di bawah (' + selectedCount + ' dipilih), lalu pilih file bukti transfer kolektif sekolah (JPG/PNG/PDF max 2,5 MB).</p>' +
          '<div class="flex flex-wrap gap-2 mb-3">' +
            '<button id="btn-select-unpaid" type="button" class="px-3.5 py-1.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs text-th-ink font-semibold">Pilih Yang Belum Bayar</button>' +
            '<button id="btn-select-all" type="button" class="px-3.5 py-1.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs text-th-ink font-semibold">Pilih Semua</button>' +
            '<button id="btn-clear-select" type="button" class="px-3.5 py-1.5 rounded-full bg-th-surface-alt/60 hover:bg-th-hover text-xs text-th-ink-muted">Kosongkan Pilihan</button>' +
          '</div>' +
          '<input id="input-bulk-payment" type="file" accept="image/jpeg,image/png,application/pdf" class="block w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-mint file:text-brand-darker cursor-pointer" />' +
        '</section>' +

        '<section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6">' +
          '<div class="flex items-center justify-between gap-2 mb-1">' +
            '<h2 class="font-heading font-extrabold text-base text-th-ink">Tambah Peserta Kolektif (.xlsx)</h2>' +
            '<button id="btn-koor-template" type="button" class="text-xs text-th-accent-ink hover:underline font-bold">Unduh Template</button>' +
          '</div>' +
          '<p class="text-xs text-th-ink-muted mb-4">Unggah file .xlsx tambahan untuk mendaftarkan siswa baru di bawah binaan sekolah Anda.</p>' +
          '<input id="input-add-batch" type="file" accept=".xlsx,.xls" ' + (state.settings && !state.settings.registrationOpen ? 'disabled' : '') + ' class="block w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-th-surface-alt file:text-th-ink hover:file:bg-th-hover cursor-pointer" />' +
        '</section>' +
      '</div>' +

      '<section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6">' +
        '<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">' +
          '<h2 class="font-heading font-extrabold text-base text-th-ink">Daftar Peserta Sekolah (' + filtered.length + ')</h2>' +
          '<input id="input-koor-search" type="search" value="' + U.escapeHtml(state.search) + '" placeholder="Cari nama, kode daftar, atau username..." class="w-full sm:w-72 rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-2 text-xs text-th-ink placeholder:text-th-ink-subtle" />' +
        '</div>' +
        '<div class="hidden lg:block overflow-hidden rounded-xl border border-th-border bg-th-surface-alt/60">' +
          '<table class="w-full text-left text-xs text-th-ink-muted">' +
            '<thead class="bg-th-hover text-th-ink font-heading"><tr>' +
              '<th class="py-3 px-3 w-8"></th><th class="py-3 px-3">Kode</th><th class="py-3 px-3">Nama &amp; TTL</th><th class="py-3 px-3">Akun Portal Siswa</th><th class="py-3 px-3">Pembayaran</th><th class="py-3 px-3">No. Tes</th><th class="py-3 px-3 text-right">Aksi</th>' +
            '</tr></thead>' +
            '<tbody>' + (rowsDesktop || '<tr><td colspan="7" class="py-6 text-center text-th-ink-subtle">Tidak ada peserta ditemukan.</td></tr>') + '</tbody>' +
          '</table>' +
        '</div>' +
        '<div class="lg:hidden space-y-3">' + (cardsMobile || '<p class="text-center text-xs text-th-ink-subtle py-4">Tidak ada peserta ditemukan.</p>') + '</div>' +
      '</section>';

    bindEvents();
  }

  async function downloadAllProofs() {
    var items = state.participants.map(function (p) {
      return { participant: p, initialPassword: state.revealedPasswords[p.id] || p.portalPassword || null };
    });
    var safeSchool = (state.coordinator.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
    await U.downloadRegistrationProofPdf(items, 'Bukti-Kolektif-' + safeSchool + '.pdf', buildCoordHeader());
    try {
      await U.apiFetch('/api/kompakbima/koordinator/pdf-downloaded', {
        method: 'POST',
        body: JSON.stringify({ participantIds: state.participants.map(function (p) { return p.id; }) })
      });
      await loadWorkspace();
    } catch (e) {}
  }

  function bindEvents() {
    document.getElementById('btn-pj-cred-pdf').addEventListener('click', async function () {
      await U.downloadCoordinatorCredentialPdf(buildCoordHeader(), state.participants.length);
    });
    document.getElementById('btn-all-proof-pdf').addEventListener('click', downloadAllProofs);
    var reprintAlert = document.getElementById('btn-reprint-all-alert');
    if (reprintAlert) reprintAlert.addEventListener('click', downloadAllProofs);

    document.getElementById('btn-all-card-pdf').addEventListener('click', async function () {
      try {
        var safeSchool = (state.coordinator.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
        await U.downloadTestCardPdf(state.participants, 'Kartu-Tes-Kolektif-' + safeSchool + '.pdf');
      } catch (err) {
        showAlert(err.message, true);
      }
    });

    var certCfg = (state.settings && state.settings.certificate) || {};
    function isCertReady(p) {
      return Boolean(p && (p.peringkat || p.goldenTicket || p.skorAkhir != null || (Array.isArray(p.nilaiDetail) && p.nilaiDetail.length > 0) || p.nomorSertifikat));
    }

    var allCertPdfBtn = document.getElementById('btn-all-cert-pdf');
    if (allCertPdfBtn) {
      allCertPdfBtn.addEventListener('click', async function () {
        var ready = state.participants.filter(isCertReady);
        if (ready.length === 0) return;
        try {
          var safeSchool = (state.coordinator.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
          await U.downloadCertificatePdf(ready, certCfg, 'Sertifikat-Kolektif-' + safeSchool + '.pdf');
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }

    var allCertPrintBtn = document.getElementById('btn-all-cert-print');
    if (allCertPrintBtn) {
      allCertPrintBtn.addEventListener('click', async function () {
        var ready = state.participants.filter(isCertReady);
        if (ready.length === 0) return;
        try {
          await U.printCertificateAuto(ready, certCfg);
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }

    document.getElementById('btn-koor-template').addEventListener('click', function () {
      U.downloadKolektifTemplate();
    });

    document.getElementById('btn-select-unpaid').addEventListener('click', function () {
      state.selectedIds = {};
      state.participants.forEach(function (p) {
        if (!p.hasPaymentProof) state.selectedIds[p.id] = true;
      });
      render();
    });
    document.getElementById('btn-select-all').addEventListener('click', function () {
      state.selectedIds = {};
      state.participants.forEach(function (p) { state.selectedIds[p.id] = true; });
      render();
    });
    document.getElementById('btn-clear-select').addEventListener('click', function () {
      state.selectedIds = {};
      render();
    });

    document.getElementById('input-koor-search').addEventListener('input', function (e) {
      state.search = e.target.value;
      render();
      var inp = document.getElementById('input-koor-search');
      if (inp) { inp.focus(); inp.setSelectionRange(inp.value.length, inp.value.length); }
    });

    document.querySelectorAll('.chk-student').forEach(function (chk) {
      chk.addEventListener('change', function () {
        state.selectedIds[chk.getAttribute('data-id')] = chk.checked;
        render();
      });
    });

    document.querySelectorAll('.btn-edit-stu').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-id');
        var p = state.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        document.getElementById('es-id').value = p.id;
        document.getElementById('es-nama').value = p.nama;
        document.getElementById('es-sekolah').value = p.asalSekolah;
        document.getElementById('es-tempat').value = p.tempatLahir;
        document.getElementById('es-tanggal').value = p.tanggalLahir;
        document.getElementById('es-pj').value = p.namaPenanggungJawab;
        document.getElementById('es-hp').value = p.noHpPenanggungJawab;
        document.getElementById('es-alamat').value = p.alamat;
        modal.classList.remove('hidden');
      });
    });

    document.querySelectorAll('.btn-pdf-stu').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        var p = state.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        await U.downloadRegistrationProofPdf(
          [{ participant: p, initialPassword: state.revealedPasswords[p.id] || p.portalPassword || null }],
          'Bukti-Pendaftaran-' + p.registrationCode + '.pdf'
        );
        try {
          await U.apiFetch('/api/kompakbima/koordinator/pdf-downloaded', {
            method: 'POST',
            body: JSON.stringify({ participantIds: [p.id] })
          });
          await loadWorkspace();
        } catch (e) {}
      });
    });

    document.querySelectorAll('.btn-card-stu').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        var p = state.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        try {
          await U.downloadTestCardPdf([p], 'Kartu-Tes-' + p.registrationCode + '.pdf');
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    document.querySelectorAll('.btn-cert-stu').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        var p = state.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        try {
          await U.downloadCertificatePdf([p], certCfg);
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    document.querySelectorAll('.btn-cert-print-stu').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        var p = state.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        try {
          await U.printCertificateAuto([p], certCfg);
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    document.querySelectorAll('.btn-reset-stu').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        try {
          var res = await U.apiFetch('/api/kompakbima/koordinator/participants/' + id + '/reset-password', { method: 'POST' });
          state.revealedPasswords[id] = res.initialPortalPassword;
          showAlert('Password siswa (' + res.portalUsername + ') direset menjadi: ' + res.initialPortalPassword, false);
          render();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    document.getElementById('input-bulk-payment').addEventListener('change', async function (e) {
      var file = e.target.files && e.target.files[0];
      e.target.value = '';
      if (!file) return;
      var ids = Object.keys(state.selectedIds).filter(function (k) { return state.selectedIds[k]; });
      if (ids.length === 0) {
        showAlert('Centang minimal 1 siswa terlebih dahulu sebelum mengunggah bukti bayar kolektif.', true);
        return;
      }
      try {
        var proof = await U.readPaymentProofFile(file);
        await U.apiFetch('/api/kompakbima/koordinator/payment', {
          method: 'POST',
          body: JSON.stringify({ participantIds: ids, paymentProof: proof })
        });
        showAlert('Bukti pembayaran kolektif berhasil diterapkan ke ' + ids.length + ' siswa.', false);
        await loadWorkspace();
      } catch (err) {
        showAlert(err.message, true);
      }
    });

    document.getElementById('input-add-batch').addEventListener('change', async function (e) {
      var file = e.target.files && e.target.files[0];
      e.target.value = '';
      if (!file) return;
      try {
        var parsed = await U.parseKolektifExcel(
          file,
          state.coordinator.asalSekolah,
          state.coordinator.namaGuru,
          state.coordinator.noHpGuru
        );
        if (parsed.errors.length > 0) {
          showAlert(parsed.errors.join(' | '), true);
          return;
        }
        var res = await U.apiFetch('/api/kompakbima/koordinator/participants/batch', {
          method: 'POST',
          body: JSON.stringify({ rows: parsed.rows })
        });
        res.receipts.forEach(function (r) {
          state.revealedPasswords[r.participant.id] = r.initialPortalPassword;
        });
        var safeSchool = (state.coordinator.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
        await U.downloadRegistrationProofPdf(
          res.receipts.map(function (r) {
            return { participant: r.participant, initialPassword: r.initialPortalPassword };
          }),
          'Bukti-Tambahan-' + safeSchool + '.pdf',
          buildCoordHeader()
        );
        showAlert(res.receipts.length + ' peserta tambahan berhasil didaftarkan & PDF terunduh.', false);
        await loadWorkspace();
      } catch (err) {
        showAlert(err.message, true);
      }
    });
  }

  function closeModal() { modal.classList.add('hidden'); }
  document.getElementById('btn-close-edit-student').addEventListener('click', closeModal);
  document.getElementById('btn-cancel-edit-student').addEventListener('click', closeModal);

  document.getElementById('form-edit-student').addEventListener('submit', async function (e) {
    e.preventDefault();
    var id = document.getElementById('es-id').value;
    try {
      await U.apiFetch('/api/kompakbima/koordinator/participants/' + id, {
        method: 'PATCH',
        body: JSON.stringify({
          nama: document.getElementById('es-nama').value.trim(),
          asalSekolah: document.getElementById('es-sekolah').value.trim(),
          tempatLahir: document.getElementById('es-tempat').value.trim(),
          tanggalLahir: document.getElementById('es-tanggal').value,
          namaPenanggungJawab: document.getElementById('es-pj').value.trim(),
          noHpPenanggungJawab: document.getElementById('es-hp').value.trim(),
          alamat: document.getElementById('es-alamat').value.trim()
        })
      });
      closeModal();
      showAlert('Biodata siswa berhasil diperbarui. Unduh ulang Bukti PDF siswa.', false);
      await loadWorkspace();
    } catch (err) {
      showAlert(err.message, true);
    }
  });

  document.getElementById('btn-koor-logout').addEventListener('click', async function () {
    await U.apiFetch('/api/kompakbima/logout', { method: 'POST' });
    window.location.href = U.appUrl('/kompakbima');
  });

  async function loadWorkspace() {
    try {
      var data = await U.apiFetch('/api/kompakbima/koordinator/workspace');
      state.coordinator = data.coordinator;
      state.participants = data.participants;
      state.settings = data.settings;
      render();
    } catch (err) {
      window.location.href = U.appUrl('/kompakbima');
    }
  }

  loadWorkspace();
});
</script>

<?php require __DIR__ . '/../layouts/bottom.php'; ?>
