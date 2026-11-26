<?php
declare(strict_types=1);

$pageTitle = 'Dashboard Koordinator Sekolah — KOMPAKBIMA 2027';
$pageDescription = 'Kelola peserta kolektif sekolah, kredensial Guru Penanggung Jawab, bukti pembayaran kolektif, dan unduh Kartu & Nomor Tes.';
$loadKompakbimaLibs = true;

require __DIR__ . '/../../templates/layout_top.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-brand-lavender hover:text-brand-mint transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Portal KOMPAKBIMA
    </a>
    <button id="btn-koor-logout" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs transition-colors">
      Keluar Akun
    </button>
  </div>

  <div id="koor-alert" class="hidden mb-5 rounded-xl px-4 py-3 text-sm"></div>

  <div id="koor-root" class="space-y-6">
    <div class="rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-8 text-center text-sm text-brand-lavender">
      Memuat workspace koordinator sekolah...
    </div>
  </div>
</div>

<!-- Modal Edit Biodata Siswa Kolektif -->
<div id="modal-edit-student" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm p-4 flex items-center justify-center">
  <div class="w-full max-w-2xl rounded-2xl bg-brand-surface border border-white/15 p-6 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-heading font-extrabold text-lg text-white">Edit Biodata Siswa Kolektif</h3>
      <button id="btn-close-edit-student" type="button" class="text-white/60 hover:text-white text-sm font-bold">Tutup</button>
    </div>
    <form id="form-edit-student" class="space-y-4">
      <input id="es-id" type="hidden" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Nama Lengkap *</label><input id="es-nama" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Asal Sekolah *</label><input id="es-sekolah" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Tempat Lahir *</label><input id="es-tempat" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Tanggal Lahir *</label><input id="es-tanggal" type="date" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Ortu / Guru PJ *</label><input id="es-pj" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">No. HP PJ *</label><input id="es-hp" type="tel" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
      </div>
      <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Alamat Lengkap *</label><textarea id="es-alamat" rows="2" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white"></textarea></div>
      <div class="flex justify-end gap-3 pt-2">
        <button id="btn-cancel-edit-student" type="button" class="px-5 py-2.5 rounded-full bg-white/10 text-white font-heading font-bold text-xs">Batal</button>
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
      ? 'bg-rose-500/15 border-rose-400/40 text-rose-200'
      : 'bg-brand-mint/15 border-brand-mint/40 text-brand-mint');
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

    var list = state.participants;
    var filtered = getFiltered();
    var paidCount = list.filter(function (p) { return p.hasPaymentProof; }).length;
    var lunasCount = list.filter(function (p) { return p.paymentStatus === 'lunas'; }).length;
    var needReprint = list.filter(function (p) { return p.dataRevision > p.pdfDownloadedRevision; }).length;
    var selectedCount = Object.keys(state.selectedIds).filter(function (k) { return state.selectedIds[k]; }).length;

    var rowsDesktop = filtered.map(function (p) {
      var pass = state.revealedPasswords[p.id] || p.portalPassword;
      var checked = Boolean(state.selectedIds[p.id]);
      return '<tr class="border-b border-white/[0.06] hover:bg-white/[0.02]">' +
        '<td class="py-3 px-3"><input type="checkbox" class="chk-student accent-emerald-400" data-id="' + U.escapeHtml(p.id) + '" ' + (checked ? 'checked' : '') + ' /></td>' +
        '<td class="py-3 px-3 font-bold text-white whitespace-nowrap">' + U.escapeHtml(p.registrationCode) + (p.dataRevision > p.pdfDownloadedRevision ? ' <span class="text-[10px] text-amber-300">(Revisi #' + p.dataRevision + ')</span>' : '') + '</td>' +
        '<td class="py-3 px-3"><p class="font-semibold text-white">' + U.escapeHtml(p.nama) + '</p><p class="text-[11px] text-brand-lavender">' + U.escapeHtml(U.formatTtlDisplay(p.tempatLahir, p.tanggalLahir)) + '</p></td>' +
        '<td class="py-3 px-3 text-xs"><p>User: <strong class="text-brand-mint">' + U.escapeHtml(p.portalUsername) + '</strong></p><p>Pass: <strong class="text-white">' + U.escapeHtml(pass || '(Belum tersedia)') + '</strong> <button type="button" class="btn-reset-stu text-[11px] text-amber-300 hover:underline ml-1" data-id="' + U.escapeHtml(p.id) + '">Reset</button></p></td>' +
        '<td class="py-3 px-3 text-xs">' + (p.paymentStatus === 'lunas' ? '<span class="text-brand-mint font-bold">Lunas</span>' : (p.hasPaymentProof ? '<span class="text-amber-300 font-bold">Menunggu Verifikasi</span>' : '<span class="text-rose-300">Belum Bayar</span>')) + '</td>' +
        '<td class="py-3 px-3 text-xs">' + U.escapeHtml(p.nomorTes || '-') + '</td>' +
        '<td class="py-3 px-3 text-right whitespace-nowrap space-x-1.5">' +
          '<button type="button" class="btn-edit-stu px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs text-white" data-id="' + U.escapeHtml(p.id) + '">Edit</button>' +
          '<button type="button" class="btn-pdf-stu px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs text-white" data-id="' + U.escapeHtml(p.id) + '">Bukti</button>' +
          '<button type="button" class="btn-card-stu px-2.5 py-1 rounded-lg bg-brand-mint/20 hover:bg-brand-mint/30 text-xs text-brand-mint disabled:opacity-30" ' + (!p.hasPaymentProof ? 'disabled' : '') + ' data-id="' + U.escapeHtml(p.id) + '">Kartu</button>' +
        '</td>' +
      '</tr>';
    }).join('');

    var cardsMobile = filtered.map(function (p) {
      var pass = state.revealedPasswords[p.id] || p.portalPassword;
      var checked = Boolean(state.selectedIds[p.id]);
      return '<div class="rounded-xl bg-brand-darker/75 border border-white/10 p-4 space-y-2.5">' +
        '<div class="flex items-start justify-between gap-2">' +
          '<label class="flex items-center gap-2 text-xs font-bold text-white"><input type="checkbox" class="chk-student accent-emerald-400" data-id="' + U.escapeHtml(p.id) + '" ' + (checked ? 'checked' : '') + ' /> ' + U.escapeHtml(p.registrationCode) + '</label>' +
          '<span class="text-[11px] font-bold ' + (p.paymentStatus === 'lunas' ? 'text-brand-mint' : (p.hasPaymentProof ? 'text-amber-300' : 'text-rose-300')) + '">' + (p.paymentStatus === 'lunas' ? 'Lunas' : (p.hasPaymentProof ? 'Bukti Diunggah' : 'Belum Bayar')) + '</span>' +
        '</div>' +
        '<p class="font-heading font-bold text-sm text-white">' + U.escapeHtml(p.nama) + '</p>' +
        '<div class="text-xs text-brand-lavender space-y-0.5">' +
          '<p>Username: <strong class="text-brand-mint">' + U.escapeHtml(p.portalUsername) + '</strong> · Pass: <strong class="text-white">' + U.escapeHtml(pass || '-') + '</strong></p>' +
          '<p>Nomor Tes: <strong class="text-white">' + U.escapeHtml(p.nomorTes || '-') + '</strong></p>' +
        '</div>' +
        '<div class="flex flex-wrap gap-2 pt-1">' +
          '<button type="button" class="btn-edit-stu px-3 py-1.5 rounded-lg bg-white/10 text-xs text-white" data-id="' + U.escapeHtml(p.id) + '">Edit</button>' +
          '<button type="button" class="btn-pdf-stu px-3 py-1.5 rounded-lg bg-white/10 text-xs text-white" data-id="' + U.escapeHtml(p.id) + '">Bukti PDF</button>' +
          '<button type="button" class="btn-card-stu px-3 py-1.5 rounded-lg bg-brand-mint/20 text-xs text-brand-mint disabled:opacity-30" ' + (!p.hasPaymentProof ? 'disabled' : '') + ' data-id="' + U.escapeHtml(p.id) + '">Kartu Tes</button>' +
          '<button type="button" class="btn-reset-stu px-3 py-1.5 rounded-lg bg-amber-500/20 text-xs text-amber-200" data-id="' + U.escapeHtml(p.id) + '">Reset Pass</button>' +
        '</div>' +
      '</div>';
    }).join('');

    root.innerHTML =
      // Header Sekolah
      '<section class="rounded-2xl bg-brand-surface/80 border border-white/[0.08] p-6 sm:p-8">' +
        '<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">' +
          '<div>' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-mint">Dashboard Koordinator Kolektif Sekolah</p>' +
            '<h1 class="font-heading font-black text-2xl sm:text-3xl text-white mt-1">' + U.escapeHtml(c.asalSekolah) + '</h1>' +
            '<div class="flex flex-wrap gap-x-5 gap-y-1 mt-2 text-xs text-brand-lavender">' +
              '<span>Guru PJ: <strong class="text-white">' + U.escapeHtml(c.namaGuru) + '</strong> (' + U.escapeHtml(c.noHpGuru) + ')</span>' +
              '<span>Username PJ: <strong class="text-brand-mint">' + U.escapeHtml(c.portalUsername) + '</strong></span>' +
              '<span>Password PJ: <strong class="text-brand-mint">' + U.escapeHtml(c.portalPassword || '(Gunakan password saat daftar)') + '</strong></span>' +
            '</div>' +
          '</div>' +
          '<div class="flex flex-wrap gap-2">' +
            '<button id="btn-pj-cred-pdf" type="button" class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs">Unduh Kredensial PJ (PDF)</button>' +
            '<button id="btn-all-proof-pdf" type="button" class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs">PDF Semua Bukti Daftar</button>' +
            '<button id="btn-all-card-pdf" type="button" ' + (paidCount === 0 ? 'disabled' : '') + ' class="px-4 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-extrabold text-xs">PDF Semua Nomor Tes</button>' +
          '</div>' +
        '</div>' +

        '<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-6 pt-6 border-t border-white/[0.08] text-xs">' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender">Total Siswa</p><p class="font-heading font-black text-xl text-white mt-0.5">' + list.length + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender">Sudah Unggah Bayar</p><p class="font-heading font-black text-xl text-brand-mint mt-0.5">' + paidCount + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender">Lunas Terverifikasi</p><p class="font-heading font-black text-xl text-white mt-0.5">' + lunasCount + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender">Perlu Cetak Ulang PDF</p><p class="font-heading font-black text-xl text-amber-300 mt-0.5">' + needReprint + '</p></div>' +
        '</div>' +
      '</section>' +

      (needReprint > 0
        ? '<div class="rounded-xl bg-amber-500/15 border border-amber-400/40 px-5 py-3.5 text-sm text-amber-100 flex flex-wrap items-center justify-between gap-3">' +
            '<span>Terdapat <strong>' + needReprint + ' siswa</strong> dengan biodata terbarui. Unduh ulang PDF Kolektif sebelum Verifikasi Data 19–21 Januari 2027.</span>' +
            '<button id="btn-reprint-all-alert" type="button" class="px-4 py-2 rounded-full bg-amber-400 text-brand-darker font-heading font-bold text-xs">Unduh Ulang PDF Kolektif</button>' +
          '</div>'
        : '') +

      // Aksi Massal: Upload Bukti Bayar Kolektif & Tambah Siswa .xlsx
      '<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">' +
        '<section class="rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-6">' +
          '<h2 class="font-heading font-extrabold text-base text-white mb-1">Unggah Bukti Pembayaran Kolektif</h2>' +
          '<p class="text-xs text-brand-lavender mb-4">Centang siswa pada tabel di bawah (' + selectedCount + ' dipilih), lalu pilih file bukti transfer kolektif sekolah (JPG/PNG/PDF max 2,5 MB).</p>' +
          '<div class="flex flex-wrap gap-2 mb-3">' +
            '<button id="btn-select-unpaid" type="button" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-xs text-white font-semibold">Pilih Yang Belum Bayar</button>' +
            '<button id="btn-select-all" type="button" class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-xs text-white font-semibold">Pilih Semua</button>' +
            '<button id="btn-clear-select" type="button" class="px-3.5 py-1.5 rounded-full bg-white/5 hover:bg-white/10 text-xs text-brand-lavender">Kosongkan Pilihan</button>' +
          '</div>' +
          '<input id="input-bulk-payment" type="file" accept="image/jpeg,image/png,application/pdf" class="block w-full text-xs text-brand-lavender file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-mint file:text-brand-darker cursor-pointer" />' +
        '</section>' +

        '<section class="rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-6">' +
          '<div class="flex items-center justify-between gap-2 mb-1">' +
            '<h2 class="font-heading font-extrabold text-base text-white">Tambah Peserta Kolektif (.xlsx)</h2>' +
            '<button id="btn-koor-template" type="button" class="text-xs text-brand-mint hover:underline font-bold">Unduh Template</button>' +
          '</div>' +
          '<p class="text-xs text-brand-lavender mb-4">Unggah file .xlsx tambahan untuk mendaftarkan siswa baru di bawah binaan sekolah Anda.</p>' +
          '<input id="input-add-batch" type="file" accept=".xlsx,.xls" ' + (state.settings && !state.settings.registrationOpen ? 'disabled' : '') + ' class="block w-full text-xs text-brand-lavender file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-white/15 file:text-white hover:file:bg-white/25 cursor-pointer" />' +
        '</section>' +
      '</div>' +

      // Daftar Siswa Binaan
      '<section class="rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-6">' +
        '<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">' +
          '<h2 class="font-heading font-extrabold text-base text-white">Daftar Peserta Sekolah (' + filtered.length + ')</h2>' +
          '<input id="input-koor-search" type="search" value="' + U.escapeHtml(state.search) + '" placeholder="Cari nama, kode daftar, atau username..." class="w-full sm:w-72 rounded-xl bg-brand-darker border border-white/15 px-4 py-2 text-xs text-white placeholder:text-white/40" />' +
        '</div>' +
        '<div class="hidden md:block overflow-x-auto rounded-xl border border-white/10 bg-brand-darker/60">' +
          '<table class="w-full text-left text-xs text-brand-lavender">' +
            '<thead class="bg-white/5 text-white font-heading"><tr>' +
              '<th class="py-3 px-3 w-8"></th><th class="py-3 px-3">Kode</th><th class="py-3 px-3">Nama &amp; TTL</th><th class="py-3 px-3">Akun Portal Siswa</th><th class="py-3 px-3">Pembayaran</th><th class="py-3 px-3">No. Tes</th><th class="py-3 px-3 text-right">Aksi</th>' +
            '</tr></thead>' +
            '<tbody>' + (rowsDesktop || '<tr><td colspan="7" class="py-6 text-center text-white/50">Tidak ada peserta ditemukan.</td></tr>') + '</tbody>' +
          '</table>' +
        '</div>' +
        '<div class="md:hidden space-y-3">' + (cardsMobile || '<p class="text-center text-xs text-white/50 py-4">Tidak ada peserta ditemukan.</p>') + '</div>' +
      '</section>';

    bindEvents();
  }

  async function downloadAllProofs() {
    var items = state.participants.map(function (p) {
      return { participant: p, initialPassword: state.revealedPasswords[p.id] || p.portalPassword || null };
    });
    var safeSchool = (state.coordinator.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
    U.downloadRegistrationProofPdf(items, 'Bukti-Kolektif-' + safeSchool + '.pdf', buildCoordHeader());
    try {
      await U.apiFetch('/api/kompakbima/koordinator/pdf-downloaded', {
        method: 'POST',
        body: JSON.stringify({ participantIds: state.participants.map(function (p) { return p.id; }) })
      });
      await loadWorkspace();
    } catch (e) {}
  }

  function bindEvents() {
    document.getElementById('btn-pj-cred-pdf').addEventListener('click', function () {
      U.downloadCoordinatorCredentialPdf(buildCoordHeader(), state.participants.length);
    });
    document.getElementById('btn-all-proof-pdf').addEventListener('click', downloadAllProofs);
    var reprintAlert = document.getElementById('btn-reprint-all-alert');
    if (reprintAlert) reprintAlert.addEventListener('click', downloadAllProofs);

    document.getElementById('btn-all-card-pdf').addEventListener('click', function () {
      try {
        var safeSchool = (state.coordinator.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
        U.downloadTestCardPdf(state.participants, 'Kartu-Tes-Kolektif-' + safeSchool + '.pdf');
      } catch (err) {
        showAlert(err.message, true);
      }
    });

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
        U.downloadRegistrationProofPdf(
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
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-id');
        var p = state.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        try {
          U.downloadTestCardPdf([p], 'Kartu-Tes-' + p.registrationCode + '.pdf');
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
        U.downloadRegistrationProofPdf(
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

<?php require __DIR__ . '/../../templates/layout_bottom.php'; ?>
