<?php
declare(strict_types=1);

$pageTitle = 'Panel Admin Panitia — KOMPAKBIMA 2027';
$pageDescription = 'Verifikasi data & bukti pembayaran peserta, cetak bukti pendaftaran, kelola kredensial tes, peringkat Golden Ticket 200 Besar, dan link ujian.';
$loadKompakbimaLibs = true;

$auth = get_session_auth();
$isAdminAuthenticated = $auth && $auth['role'] === 'admin';

require __DIR__ . '/../../templates/layout_top.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-brand-lavender hover:text-brand-mint transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Portal KOMPAKBIMA
    </a>
    <button id="btn-admin-logout" type="button" class="<?= $isAdminAuthenticated ? '' : 'hidden' ?> inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs transition-colors">
      Keluar Panel Admin
    </button>
  </div>

  <!-- LOGIN ADMIN -->
  <section id="admin-login-view" class="<?= $isAdminAuthenticated ? 'hidden' : '' ?> max-w-md mx-auto rounded-2xl bg-brand-surface/80 border border-white/10 p-6 sm:p-8 mt-8">
    <p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-mint mb-1">Akses Khusus Panitia</p>
    <h1 class="font-heading font-black text-2xl text-white mb-2">Login Panel Admin KOMPAKBIMA</h1>
    <p class="text-xs text-brand-lavender mb-5">Masuk dengan akun panitia untuk memverifikasi peserta, memeriksa bukti bayar, serta merilis Nomor Tes dan Golden Ticket.</p>

    <div id="admin-login-error" class="hidden mb-4 rounded-xl bg-rose-500/15 border border-rose-400/40 px-4 py-3 text-xs text-rose-200"></div>

    <form id="form-admin-login" class="space-y-4">
      <div>
        <label for="adm-user" class="block text-xs font-heading font-bold uppercase tracking-wider text-brand-lavender mb-1">Username Admin</label>
        <input id="adm-user" type="text" required value="admin" class="w-full rounded-xl bg-brand-darker border border-white/15 px-4 py-3 text-sm text-white" />
      </div>
      <div>
        <label for="adm-pass" class="block text-xs font-heading font-bold uppercase tracking-wider text-brand-lavender mb-1">Password Admin</label>
        <input id="adm-pass" type="password" required placeholder="Masukkan password panitia" class="w-full rounded-xl bg-brand-darker border border-white/15 px-4 py-3 text-sm text-white" />
      </div>
      <button type="submit" class="w-full py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-sm transition-colors">
        Masuk Panel Admin
      </button>
    </form>
  </section>

  <!-- DASHBOARD ADMIN -->
  <section id="admin-dashboard-view" class="<?= $isAdminAuthenticated ? '' : 'hidden' ?> space-y-6">
    <div id="admin-alert" class="hidden rounded-xl px-4 py-3 text-sm"></div>
    <div id="admin-root" class="space-y-6">
      <div class="rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-8 text-center text-sm text-brand-lavender">
        Memuat data dashboard admin...
      </div>
    </div>
  </section>
</div>

<!-- MODAL POPUP PREVIEW BUKTI PEMBAYARAN (EMBED + DOWNLOAD) -->
<div id="modal-payment-proof" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm p-4 flex items-center justify-center">
  <div class="w-full max-w-3xl rounded-2xl bg-brand-surface border border-white/15 p-5 sm:p-6 max-h-[92vh] flex flex-col">
    <div class="flex items-start justify-between gap-4 mb-4">
      <div>
        <p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-mint">Verifikasi Bukti Pembayaran</p>
        <h3 id="proof-modal-title" class="font-heading font-extrabold text-lg text-white"></h3>
        <p id="proof-modal-sub" class="text-xs text-brand-lavender"></p>
      </div>
      <button id="btn-close-proof-modal" type="button" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white">Tutup</button>
    </div>

    <div id="proof-embed-container" class="flex-1 min-h-[320px] max-h-[60vh] overflow-auto rounded-xl bg-brand-darker border border-white/10 p-3 flex items-center justify-center"></div>

    <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-4 border-t border-white/10">
      <a id="btn-download-original-proof" href="#" download class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs">
        Unduh File Asli
      </a>
      <button id="btn-mark-lunas-modal" type="button" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">
        Tandai Pembayaran Lunas
      </button>
    </div>
  </div>
</div>

<!-- MODAL EDIT DATA PESERTA OLEH ADMIN -->
<div id="modal-admin-edit" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm p-4 flex items-center justify-center">
  <div class="w-full max-w-2xl rounded-2xl bg-brand-surface border border-white/15 p-6 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-heading font-extrabold text-lg text-white">Ubah Data &amp; Verifikasi Peserta</h3>
      <button id="btn-close-admin-edit" type="button" class="text-xs text-white/70 hover:text-white font-bold">Tutup</button>
    </div>
    <form id="form-admin-edit" class="space-y-4">
      <input id="ae-id" type="hidden" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Nama Lengkap *</label><input id="ae-nama" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Asal Sekolah *</label><input id="ae-sekolah" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Tempat Lahir *</label><input id="ae-tempat" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Tanggal Lahir *</label><input id="ae-tanggal" type="date" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Ortu / Guru PJ *</label><input id="ae-pj" type="text" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
        <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">No. HP PJ *</label><input id="ae-hp" type="tel" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>
      </div>
      <div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Alamat Lengkap *</label><textarea id="ae-alamat" rows="2" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white"></textarea></div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Status Pembayaran</label>
          <select id="ae-pay" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white">
            <option value="belum_bayar">Belum Bayar</option>
            <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
            <option value="lunas">Lunas</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Status Verifikasi</label>
          <select id="ae-verif" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white">
            <option value="menunggu">Menunggu</option>
            <option value="terverifikasi">Terverifikasi</option>
            <option value="perbaikan">Perlu Perbaikan</option>
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Catatan Verifikasi Panitia (Opsional)</label>
        <input id="ae-note" type="text" placeholder="Contoh: Foto bukti blur atau nama kurang tepat" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" />
      </div>
      <div class="flex justify-end gap-3 pt-2">
        <button id="btn-cancel-admin-edit" type="button" class="px-5 py-2.5 rounded-full bg-white/10 text-white font-heading font-bold text-xs">Batal</button>
        <button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var U = window.KompakbimaUtils;
  var loginView = document.getElementById('admin-login-view');
  var dashView = document.getElementById('admin-dashboard-view');
  var logoutBtn = document.getElementById('btn-admin-logout');
  var adminRoot = document.getElementById('admin-root');
  var alertBox = document.getElementById('admin-alert');

  var proofModal = document.getElementById('modal-payment-proof');
  var proofEmbedContainer = document.getElementById('proof-embed-container');
  var activeProofBlobUrl = null;
  var activeProofParticipant = null;

  var editModal = document.getElementById('modal-admin-edit');

  var state = {
    authenticated: <?= json_encode($isAdminAuthenticated) ?>,
    overview: null,
    activeTab: 'verifikasi', // verifikasi | koordinator | tes | peringkat | pengaturan
    filter: 'all',           // all | unverified | unpaid | golden
    search: '',
    confirmDeleteId: null
  };

  function showAlert(msg, isError) {
    alertBox.textContent = msg;
    alertBox.className = 'rounded-xl px-4 py-3 text-sm border ' + (isError
      ? 'bg-rose-500/15 border-rose-400/40 text-rose-200'
      : 'bg-brand-mint/15 border-brand-mint/40 text-brand-mint');
    alertBox.classList.remove('hidden');
  }

  function dataUrlToBlobUrl(dataUrl) {
    var parts = dataUrl.split(',');
    var mimeMatch = /^data:([^;]+);base64$/i.exec(parts[0] || '');
    var mime = mimeMatch ? mimeMatch[1] : 'application/pdf';
    var binary = atob(parts[1] || '');
    var arr = new Uint8Array(binary.length);
    for (var i = 0; i < binary.length; i++) arr[i] = binary.charCodeAt(i);
    return URL.createObjectURL(new Blob([arr], { type: mime }));
  }

  function closeProofModal() {
    proofModal.classList.add('hidden');
    proofEmbedContainer.innerHTML = '';
    if (activeProofBlobUrl) {
      URL.revokeObjectURL(activeProofBlobUrl);
      activeProofBlobUrl = null;
    }
    activeProofParticipant = null;
  }

  function openProofModal(participant) {
    closeProofModal();
    activeProofParticipant = participant;
    document.getElementById('proof-modal-title').textContent = participant.nama + ' (' + participant.registrationCode + ')';
    document.getElementById('proof-modal-sub').textContent = participant.asalSekolah + ' · File: ' + (participant.paymentProofFileName || 'bukti-bayar');

    var dlBtn = document.getElementById('btn-download-original-proof');
    dlBtn.href = participant.paymentProofDataUrl || '#';
    dlBtn.download = participant.paymentProofFileName || ('Bukti-Bayar-' + participant.registrationCode);

    var lunasBtn = document.getElementById('btn-mark-lunas-modal');
    lunasBtn.classList.toggle('hidden', participant.paymentStatus === 'lunas');

    var url = participant.paymentProofDataUrl || '';
    if (url.indexOf('data:application/pdf') === 0) {
      activeProofBlobUrl = dataUrlToBlobUrl(url);
      proofEmbedContainer.innerHTML =
        '<object data="' + activeProofBlobUrl + '" type="application/pdf" class="w-full h-[54vh] rounded-lg">' +
          '<iframe src="' + activeProofBlobUrl + '" class="w-full h-[54vh] rounded-lg border-0" title="Pratinjau PDF"></iframe>' +
        '</object>';
    } else if (url.indexOf('data:image/') === 0) {
      proofEmbedContainer.innerHTML =
        '<img src="' + U.escapeHtml(url) + '" alt="Bukti pembayaran" class="max-h-[54vh] w-auto object-contain rounded-lg" />';
    } else {
      proofEmbedContainer.innerHTML = '<p class="text-xs text-rose-300">File bukti tidak dapat ditampilkan.</p>';
    }

    proofModal.classList.remove('hidden');
  }

  document.getElementById('btn-close-proof-modal').addEventListener('click', closeProofModal);
  document.getElementById('btn-mark-lunas-modal').addEventListener('click', async function () {
    if (!activeProofParticipant) return;
    try {
      await U.apiFetch('/api/kompakbima/admin/participants/' + activeProofParticipant.id + '/verify', {
        method: 'PATCH',
        body: JSON.stringify({ paymentStatus: 'lunas' })
      });
      closeProofModal();
      showAlert('Pembayaran peserta berhasil ditandai Lunas.', false);
      await loadOverview();
    } catch (err) {
      showAlert(err.message, true);
    }
  });

  function getFilteredParticipants() {
    var list = (state.overview && state.overview.participants) || [];
    var q = state.search.trim().toLowerCase();
    return list.filter(function (p) {
      if (state.filter === 'unverified' && p.verificationStatus === 'terverifikasi') return false;
      if (state.filter === 'unpaid' && p.paymentStatus === 'lunas') return false;
      if (state.filter === 'golden' && !p.goldenTicket) return false;
      if (!q) return true;
      return (p.nama || '').toLowerCase().indexOf(q) !== -1
        || (p.registrationCode || '').toLowerCase().indexOf(q) !== -1
        || (p.asalSekolah || '').toLowerCase().indexOf(q) !== -1
        || (p.portalUsername || '').toLowerCase().indexOf(q) !== -1;
    });
  }

  function getFilteredCoordinators() {
    var list = (state.overview && state.overview.coordinators) || [];
    var q = state.search.trim().toLowerCase();
    if (!q) return list;
    return list.filter(function (c) {
      return (c.namaGuru || '').toLowerCase().indexOf(q) !== -1
        || (c.asalSekolah || '').toLowerCase().indexOf(q) !== -1
        || (c.portalUsername || '').toLowerCase().indexOf(q) !== -1;
    });
  }

  function render() {
    var ov = state.overview;
    if (!ov) return;
    var s = ov.stats;
    var coordMap = {};
    (ov.coordinators || []).forEach(function (c) { coordMap[c.id] = c; });

    var tabButtons = [
      { id: 'verifikasi', label: 'Verifikasi Data & Bayar' },
      { id: 'koordinator', label: 'Koordinator Sekolah (' + s.coordinatorCount + ')' },
      { id: 'tes', label: 'Upload Kredensial Tes (.xlsx)' },
      { id: 'peringkat', label: 'Upload Peringkat (.xlsx)' },
      { id: 'pengaturan', label: 'Link Ujian & Portal' }
    ].map(function (t) {
      var active = state.activeTab === t.id;
      return '<button type="button" data-admtab="' + t.id + '" class="px-4 py-2 rounded-full font-heading font-bold text-xs transition-colors ' +
        (active ? 'bg-brand-mint text-brand-darker' : 'bg-brand-surface text-white/80 hover:text-white border border-white/10') + '">' +
        t.label + '</button>';
    }).join('');

    var bodyHtml = '';

    if (state.activeTab === 'verifikasi') {
      var filtered = getFilteredParticipants();
      var cardsHtml = filtered.map(function (p) {
        var pj = p.coordinatorId ? coordMap[p.coordinatorId] : null;
        var deleteZone = state.confirmDeleteId === p.id
          ? '<span class="inline-flex items-center gap-1.5 bg-rose-500/20 border border-rose-400/50 rounded-lg px-2 py-1 text-xs">' +
              '<button type="button" class="btn-del-yes text-rose-200 font-bold" data-id="' + U.escapeHtml(p.id) + '">Ya, Hapus</button>' +
              '<button type="button" class="btn-del-no text-white/70" data-id="' + U.escapeHtml(p.id) + '">Batal</button>' +
            '</span>'
          : '<button type="button" class="btn-del-ask px-3 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500/30 text-rose-200 text-xs font-semibold" data-id="' + U.escapeHtml(p.id) + '">Hapus</button>';

        return '<div class="rounded-xl bg-brand-darker/75 border border-white/10 p-4 space-y-3">' +
          '<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">' +
            '<div>' +
              '<div class="flex flex-wrap items-center gap-2">' +
                '<span class="font-heading font-extrabold text-sm text-white">' + U.escapeHtml(p.nama) + '</span>' +
                '<span class="px-2 py-0.5 rounded-md bg-white/10 text-[11px] font-bold text-brand-mint">' + U.escapeHtml(p.registrationCode) + '</span>' +
                '<span class="text-[11px] text-brand-lavender">' + (p.registrationType === 'kolektif' ? 'Kolektif' : 'Mandiri') + '</span>' +
                (p.goldenTicket ? '<span class="px-2 py-0.5 rounded-md bg-amber-400 text-brand-darker text-[11px] font-black">Golden Ticket #' + U.escapeHtml(p.peringkat || '') + '</span>' : '') +
              '</div>' +
              '<p class="text-xs text-brand-lavender mt-1">' + U.escapeHtml(p.asalSekolah) + ' · TTL: ' + U.escapeHtml(U.formatTtlDisplay(p.tempatLahir, p.tanggalLahir)) + ' · PJ: ' + U.escapeHtml(p.namaPenanggungJawab) + ' (' + U.escapeHtml(p.noHpPenanggungJawab) + ')</p>' +
              '<div class="flex flex-wrap gap-x-4 gap-y-1 mt-1.5 text-xs">' +
                '<span>User: <strong class="text-brand-mint">' + U.escapeHtml(p.portalUsername) + '</strong></span>' +
                '<span>Pass: <strong class="text-white">' + U.escapeHtml(p.portalPassword || '(Reset dulu untuk lihat)') + '</strong></span>' +
                (pj ? '<span>PJ Kolektif: <strong class="text-white">' + U.escapeHtml(pj.portalUsername) + '</strong> / Pass: <strong class="text-brand-mint">' + U.escapeHtml(pj.portalPassword || '-') + '</strong></span>' : '') +
                (p.nomorTes ? '<span>CBT: <strong class="text-white">' + U.escapeHtml(p.nomorTes) + '</strong> (' + U.escapeHtml(p.testUsername || '-') + ')</span>' : '') +
              '</div>' +
            '</div>' +
            '<div class="flex flex-wrap items-center gap-2 shrink-0">' +
              '<select class="sel-pay rounded-lg bg-brand-surface border border-white/15 px-2.5 py-1.5 text-xs text-white" data-id="' + U.escapeHtml(p.id) + '">' +
                '<option value="belum_bayar"' + (p.paymentStatus === 'belum_bayar' ? ' selected' : '') + '>Belum Bayar</option>' +
                '<option value="menunggu_verifikasi"' + (p.paymentStatus === 'menunggu_verifikasi' ? ' selected' : '') + '>Menunggu Verifikasi</option>' +
                '<option value="lunas"' + (p.paymentStatus === 'lunas' ? ' selected' : '') + '>Lunas</option>' +
              '</select>' +
              '<select class="sel-verif rounded-lg bg-brand-surface border border-white/15 px-2.5 py-1.5 text-xs text-white" data-id="' + U.escapeHtml(p.id) + '">' +
                '<option value="menunggu"' + (p.verificationStatus === 'menunggu' ? ' selected' : '') + '>Menunggu</option>' +
                '<option value="terverifikasi"' + (p.verificationStatus === 'terverifikasi' ? ' selected' : '') + '>Terverifikasi</option>' +
                '<option value="perbaikan"' + (p.verificationStatus === 'perbaikan' ? ' selected' : '') + '>Perlu Perbaikan</option>' +
              '</select>' +
            '</div>' +
          '</div>' +
          '<div class="flex flex-wrap items-center gap-2 pt-2 border-t border-white/[0.06]">' +
            (p.hasPaymentProof ? '<button type="button" class="btn-view-proof px-3 py-1.5 rounded-lg bg-brand-mint/20 hover:bg-brand-mint/30 text-brand-mint text-xs font-bold" data-id="' + U.escapeHtml(p.id) + '">Cek Bukti Bayar</button>' : '<span class="text-[11px] text-white/40 px-2">Belum ada file bukti bayar</span>') +
            '<button type="button" class="btn-adm-pdf px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold" data-id="' + U.escapeHtml(p.id) + '">Bukti PDF</button>' +
            '<button type="button" class="btn-adm-reset px-3 py-1.5 rounded-lg bg-amber-500/20 hover:bg-amber-500/30 text-amber-200 text-xs font-semibold" data-id="' + U.escapeHtml(p.id) + '">Reset Pass</button>' +
            '<button type="button" class="btn-adm-edit px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold" data-id="' + U.escapeHtml(p.id) + '">Ubah</button>' +
            deleteZone +
          '</div>' +
        '</div>';
      }).join('');

      bodyHtml =
        (!ov.credentialKeyConfigured
          ? '<div class="rounded-xl bg-amber-500/15 border border-amber-400/40 px-4 py-3 text-xs text-amber-100">' +
              'Peringatan Konfigurasi: <code>KOMPAKBIMA_CREDENTIAL_KEY</code> belum disetel di <code>.env</code> (saat ini memakai fallback otomatis <code>storage/.credential.key</code>). Setel <code>KOMPAKBIMA_CREDENTIAL_KEY</code> minimal 16 karakter di <code>.env</code> untuk produksi.' +
            '</div>'
          : '') +
        '<div class="flex flex-col md:flex-row md:items-center justify-between gap-3">' +
          '<div class="flex flex-wrap gap-2">' +
            [
              { id: 'all', label: 'Semua (' + ov.participants.length + ')' },
              { id: 'unverified', label: 'Belum Verifikasi' },
              { id: 'unpaid', label: 'Belum Lunas' },
              { id: 'golden', label: 'Golden Ticket (' + s.goldenTicketCount + ')' }
            ].map(function (f) {
              return '<button type="button" data-filter="' + f.id + '" class="btn-filter px-3.5 py-1.5 rounded-full text-xs font-bold ' +
                (state.filter === f.id ? 'bg-white text-brand-darker' : 'bg-brand-darker text-brand-lavender border border-white/10') + '">' + f.label + '</button>';
            }).join('') +
          '</div>' +
          '<div class="flex flex-wrap items-center gap-2">' +
            '<input id="adm-search" type="search" value="' + U.escapeHtml(state.search) + '" placeholder="Cari nama / kode / sekolah..." class="w-60 rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2 text-xs text-white" />' +
            '<button id="btn-print-filtered" type="button" ' + (filtered.length === 0 ? 'disabled' : '') + ' class="px-4 py-2 rounded-xl bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-bold text-xs">Cetak PDF (' + filtered.length + ')</button>' +
          '</div>' +
        '</div>' +
        '<div class="space-y-3">' + (cardsHtml || '<div class="rounded-xl bg-brand-darker/60 p-6 text-center text-xs text-white/50">Belum ada data peserta sesuai filter.</div>') + '</div>';
    } else if (state.activeTab === 'koordinator') {
      var coords = getFilteredCoordinators();
      var coordHtml = coords.map(function (c) {
        var students = (ov.participants || []).filter(function (p) { return p.coordinatorId === c.id; });
        return '<div class="rounded-xl bg-brand-darker/75 border border-white/10 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">' +
          '<div>' +
            '<h3 class="font-heading font-extrabold text-base text-white">' + U.escapeHtml(c.asalSekolah) + '</h3>' +
            '<p class="text-xs text-brand-lavender mt-0.5">Guru PJ: <strong class="text-white">' + U.escapeHtml(c.namaGuru) + '</strong> · HP: ' + U.escapeHtml(c.noHpGuru) + ' · Siswa: <strong class="text-brand-mint">' + students.length + '</strong></p>' +
            '<p class="text-xs mt-1.5">User PJ: <strong class="text-brand-mint">' + U.escapeHtml(c.portalUsername) + '</strong> · Pass PJ: <strong class="text-white">' + U.escapeHtml(c.portalPassword || '(Reset untuk melihat)') + '</strong></p>' +
          '</div>' +
          '<div class="flex flex-wrap gap-2">' +
            '<button type="button" class="btn-adm-pj-cred px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white" data-id="' + U.escapeHtml(c.id) + '">Cetak Kredensial PJ</button>' +
            '<button type="button" class="btn-adm-pj-pdf px-3.5 py-2 rounded-lg bg-brand-mint/20 hover:bg-brand-mint/30 text-xs font-bold text-brand-mint" data-id="' + U.escapeHtml(c.id) + '">PDF Kolektif</button>' +
            '<button type="button" class="btn-adm-pj-reset px-3.5 py-2 rounded-lg bg-amber-500/20 hover:bg-amber-500/30 text-xs font-bold text-amber-200" data-id="' + U.escapeHtml(c.id) + '">Reset Password PJ</button>' +
          '</div>' +
        '</div>';
      }).join('');

      bodyHtml =
        '<div class="flex flex-wrap items-center justify-between gap-3">' +
          '<h2 class="font-heading font-extrabold text-base text-white">Daftar Akun Koordinator Sekolah</h2>' +
          '<input id="adm-search" type="search" value="' + U.escapeHtml(state.search) + '" placeholder="Cari sekolah / guru PJ..." class="w-64 rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2 text-xs text-white" />' +
        '</div>' +
        '<div class="space-y-3">' + (coordHtml || '<div class="rounded-xl bg-brand-darker/60 p-6 text-center text-xs text-white/50">Belum ada pendaftaran koordinator sekolah.</div>') + '</div>';
    } else if (state.activeTab === 'tes') {
      bodyHtml =
        '<div class="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 space-y-4 max-w-2xl">' +
          '<h2 class="font-heading font-extrabold text-lg text-white">Upload Kredensial &amp; Nomor Tes (.xlsx)</h2>' +
          '<p class="text-xs text-brand-lavender">Unduh template berisi daftar peserta terdaftar, isi kolom <code>nomor_tes</code>, <code>test_username</code>, dan <code>test_password</code>, lalu unggah kembali.</p>' +
          '<div class="flex flex-wrap gap-3">' +
            '<button id="btn-dl-test-tpl" type="button" class="px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs">Unduh Template Kredensial Tes (.xlsx)</button>' +
          '</div>' +
          '<input id="inp-upload-test" type="file" accept=".xlsx,.xls" class="block w-full text-xs text-brand-lavender file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-mint file:text-brand-darker cursor-pointer" />' +
        '</div>';
    } else if (state.activeTab === 'peringkat') {
      bodyHtml =
        '<div class="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 space-y-4 max-w-2xl">' +
          '<h2 class="font-heading font-extrabold text-lg text-white">Upload Peringkat &amp; Golden Ticket 200 Besar (.xlsx)</h2>' +
          '<p class="text-xs text-brand-lavender">Isi kolom <code>peringkat</code>, <code>skor_akhir</code>, dan <code>golden_ticket</code> (YA/TIDAK — atau otomatis YA untuk peringkat 1 s.d. 200).</p>' +
          '<div class="flex flex-wrap gap-3">' +
            '<button id="btn-dl-rank-tpl" type="button" class="px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs">Unduh Template Peringkat (.xlsx)</button>' +
          '</div>' +
          '<input id="inp-upload-rank" type="file" accept=".xlsx,.xls" class="block w-full text-xs text-brand-lavender file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-mint file:text-brand-darker cursor-pointer" />' +
        '</div>';
    } else if (state.activeTab === 'pengaturan') {
      var st = ov.settings;
      bodyHtml =
        '<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">' +
          '<form id="form-adm-settings" class="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 space-y-4">' +
            '<h2 class="font-heading font-extrabold text-lg text-white">Pengaturan Portal &amp; Link Ujian</h2>' +
            '<label class="flex items-center gap-3 text-sm text-white cursor-pointer">' +
              '<input id="set-reg-open" type="checkbox" class="w-4 h-4 accent-emerald-400" ' + (st.registrationOpen ? 'checked' : '') + ' />' +
              '<span>Buka Pendaftaran Peserta Baru</span>' +
            '</label>' +
            '<div>' +
              '<label for="set-exam-link" class="block text-xs font-heading font-bold text-brand-lavender mb-1">URL Halaman Ujian (CBT / Google Form)</label>' +
              '<input id="set-exam-link" type="url" value="' + U.escapeHtml(st.examLink || '') + '" placeholder="https://ujian.mtsn6ta.sch.id" class="w-full rounded-xl bg-brand-darker border border-white/15 px-4 py-2.5 text-sm text-white" />' +
            '</div>' +
            '<label class="flex items-center gap-3 text-sm text-white cursor-pointer">' +
              '<input id="set-exam-enabled" type="checkbox" class="w-4 h-4 accent-emerald-400" ' + (st.examLinkEnabled ? 'checked' : '') + ' />' +
              '<span>Aktifkan Tombol Link Ujian di Dashboard Peserta</span>' +
            '</label>' +
            '<button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Simpan Pengaturan</button>' +
          '</form>' +
          '<div class="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 space-y-3">' +
            '<h2 class="font-heading font-extrabold text-lg text-white">Ketahanan Tampilan Password Portal</h2>' +
            '<p class="text-xs leading-relaxed ' + (ov.credentialKeyConfigured ? 'text-brand-mint' : 'text-amber-200') + '">' +
              (ov.credentialKeyConfigured
                ? 'Aktif (KOMPAKBIMA_CREDENTIAL_KEY terbaca dari .env). Password peserta & penanggung jawab tetap dapat dibaca permanen meskipun server di-restart atau kode diperbarui.'
                : 'Menggunakan kunci lokal otomatis (storage/.credential.key). Untuk server hosting produksi, disarankan mengisi KOMPAKBIMA_CREDENTIAL_KEY minimal 16 karakter di file .env.') +
            '</p>' +
          '</div>' +
        '</div>';
    }

    adminRoot.innerHTML =
      '<section class="rounded-2xl bg-brand-surface/80 border border-white/[0.08] p-6 sm:p-8">' +
        '<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">' +
          '<div>' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-mint">Panel Kontrol Panitia KOMPAKBIMA 2027</p>' +
            '<h1 class="font-heading font-black text-2xl sm:text-3xl text-white mt-1">Verifikasi &amp; Manajemen Peserta</h1>' +
          '</div>' +
          '<button id="btn-export-db" type="button" class="px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs shrink-0">Ekspor Data DB (.xlsx)</button>' +
        '</div>' +
        '<div class="grid grid-cols-2 md:grid-cols-5 gap-3 mt-6 pt-6 border-t border-white/[0.08] text-xs">' +
          '<div class="rounded-xl bg-brand-darker/60 p-3"><p class="text-brand-lavender">Total Peserta</p><p class="font-heading font-black text-xl text-white">' + s.totalPeserta + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 p-3"><p class="text-brand-lavender">Mandiri / Kolektif</p><p class="font-heading font-black text-xl text-white">' + s.mandiriCount + ' / ' + s.kolektifCount + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 p-3"><p class="text-brand-lavender">Lunas</p><p class="font-heading font-black text-xl text-brand-mint">' + s.paymentVerifiedCount + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 p-3"><p class="text-brand-lavender">Terverifikasi</p><p class="font-heading font-black text-xl text-white">' + s.dataVerifiedCount + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 p-3"><p class="text-brand-lavender">Golden Ticket</p><p class="font-heading font-black text-xl text-amber-300">' + s.goldenTicketCount + '</p></div>' +
        '</div>' +
      '</section>' +
      '<div class="flex flex-wrap gap-2">' + tabButtons + '</div>' +
      bodyHtml;

    bindAdminEvents(coordMap);
  }

  function bindAdminEvents(coordMap) {
    var ov = state.overview;
    document.getElementById('btn-export-db').addEventListener('click', function () {
      U.exportAllParticipantsExcel(ov.participants);
    });

    document.querySelectorAll('[data-admtab]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.activeTab = btn.getAttribute('data-admtab');
        state.confirmDeleteId = null;
        render();
      });
    });

    var searchEl = document.getElementById('adm-search');
    if (searchEl) {
      searchEl.addEventListener('input', function (e) {
        state.search = e.target.value;
        render();
        var s2 = document.getElementById('adm-search');
        if (s2) { s2.focus(); s2.setSelectionRange(s2.value.length, s2.value.length); }
      });
    }

    document.querySelectorAll('.btn-filter').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.filter = btn.getAttribute('data-filter');
        render();
      });
    });

    var printFiltered = document.getElementById('btn-print-filtered');
    if (printFiltered) {
      printFiltered.addEventListener('click', async function () {
        var list = getFilteredParticipants();
        if (list.length === 0) return;
        U.downloadRegistrationProofPdf(
          list.map(function (p) { return { participant: p, initialPassword: p.portalPassword || null }; }),
          'Bukti-Pendaftaran-KOMPAKBIMA-' + state.filter + '.pdf'
        );
        try {
          await U.apiFetch('/api/kompakbima/admin/pdf-downloaded', {
            method: 'POST',
            body: JSON.stringify({ participantIds: list.map(function (p) { return p.id; }) })
          });
        } catch (e) {}
      });
    }

    document.querySelectorAll('.sel-pay, .sel-verif').forEach(function (sel) {
      sel.addEventListener('change', async function () {
        var id = sel.getAttribute('data-id');
        var payload = sel.classList.contains('sel-pay')
          ? { paymentStatus: sel.value }
          : { verificationStatus: sel.value };
        try {
          await U.apiFetch('/api/kompakbima/admin/participants/' + id + '/verify', {
            method: 'PATCH',
            body: JSON.stringify(payload)
          });
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    document.querySelectorAll('.btn-view-proof').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-id');
        var p = ov.participants.find(function (x) { return x.id === id; });
        if (p) openProofModal(p);
      });
    });

    document.querySelectorAll('.btn-adm-pdf').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-id');
        var p = ov.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        U.downloadRegistrationProofPdf(
          [{ participant: p, initialPassword: p.portalPassword || null }],
          'Bukti-Pendaftaran-' + p.registrationCode + '.pdf'
        );
      });
    });

    document.querySelectorAll('.btn-adm-reset').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        try {
          var res = await U.apiFetch('/api/kompakbima/admin/participants/' + id + '/reset-password', { method: 'POST' });
          showAlert('Password peserta (' + res.portalUsername + ') direset menjadi: ' + res.initialPortalPassword, false);
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    document.querySelectorAll('.btn-adm-edit').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-id');
        var p = ov.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        document.getElementById('ae-id').value = p.id;
        document.getElementById('ae-nama').value = p.nama;
        document.getElementById('ae-sekolah').value = p.asalSekolah;
        document.getElementById('ae-tempat').value = p.tempatLahir;
        document.getElementById('ae-tanggal').value = p.tanggalLahir;
        document.getElementById('ae-pj').value = p.namaPenanggungJawab;
        document.getElementById('ae-hp').value = p.noHpPenanggungJawab;
        document.getElementById('ae-alamat').value = p.alamat;
        document.getElementById('ae-pay').value = p.paymentStatus;
        document.getElementById('ae-verif').value = p.verificationStatus;
        document.getElementById('ae-note').value = p.verificationNote || '';
        editModal.classList.remove('hidden');
      });
    });

    document.querySelectorAll('.btn-del-ask').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.confirmDeleteId = btn.getAttribute('data-id');
        render();
      });
    });
    document.querySelectorAll('.btn-del-no').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.confirmDeleteId = null;
        render();
      });
    });
    document.querySelectorAll('.btn-del-yes').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        try {
          await U.apiFetch('/api/kompakbima/admin/participants/' + id, { method: 'DELETE' });
          state.confirmDeleteId = null;
          showAlert('Data peserta berhasil dihapus dari database.', false);
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    // Koordinator Actions
    document.querySelectorAll('.btn-adm-pj-cred').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var c = coordMap[btn.getAttribute('data-id')];
        if (!c) return;
        var count = ov.participants.filter(function (p) { return p.coordinatorId === c.id; }).length;
        U.downloadCoordinatorCredentialPdf({
          namaGuru: c.namaGuru,
          asalSekolah: c.asalSekolah,
          noHpGuru: c.noHpGuru,
          coordinatorUsername: c.portalUsername,
          coordinatorPassword: c.portalPassword || null
        }, count);
      });
    });

    document.querySelectorAll('.btn-adm-pj-pdf').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var c = coordMap[btn.getAttribute('data-id')];
        if (!c) return;
        var students = ov.participants.filter(function (p) { return p.coordinatorId === c.id; });
        var safeSchool = (c.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
        U.downloadRegistrationProofPdf(
          students.map(function (p) { return { participant: p, initialPassword: p.portalPassword || null }; }),
          'Bukti-Kolektif-' + safeSchool + '.pdf',
          {
            namaGuru: c.namaGuru,
            asalSekolah: c.asalSekolah,
            noHpGuru: c.noHpGuru,
            coordinatorUsername: c.portalUsername,
            coordinatorPassword: c.portalPassword || null
          }
        );
      });
    });

    document.querySelectorAll('.btn-adm-pj-reset').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        try {
          var res = await U.apiFetch('/api/kompakbima/admin/coordinators/' + id + '/reset-password', { method: 'POST' });
          showAlert('Password PJ (' + res.portalUsername + ') direset menjadi: ' + res.initialPortalPassword, false);
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    // Upload Tes & Peringkat
    var dlTestTpl = document.getElementById('btn-dl-test-tpl');
    if (dlTestTpl) {
      dlTestTpl.addEventListener('click', function () { U.downloadTestCredentialsTemplate(ov.participants); });
    }
    var inpTest = document.getElementById('inp-upload-test');
    if (inpTest) {
      inpTest.addEventListener('change', async function (e) {
        var file = e.target.files && e.target.files[0];
        e.target.value = '';
        if (!file) return;
        try {
          var rows = await U.parseTestCredentialsExcel(file);
          var res = await U.apiFetch('/api/kompakbima/admin/import/test-credentials', {
            method: 'POST',
            body: JSON.stringify({ rows: rows })
          });
          showAlert('Kredensial Tes diperbarui untuk ' + res.updatedCount + ' peserta.' + (res.notFoundCodes.length ? ' Tidak ditemukan: ' + res.notFoundCodes.join(', ') : ''), false);
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }

    var dlRankTpl = document.getElementById('btn-dl-rank-tpl');
    if (dlRankTpl) {
      dlRankTpl.addEventListener('click', function () { U.downloadRankingsTemplate(ov.participants); });
    }
    var inpRank = document.getElementById('inp-upload-rank');
    if (inpRank) {
      inpRank.addEventListener('change', async function (e) {
        var file = e.target.files && e.target.files[0];
        e.target.value = '';
        if (!file) return;
        try {
          var rows = await U.parseRankingsExcel(file);
          var res = await U.apiFetch('/api/kompakbima/admin/import/rankings', {
            method: 'POST',
            body: JSON.stringify({ rows: rows })
          });
          showAlert('Peringkat & Golden Ticket diperbarui untuk ' + res.updatedCount + ' peserta.', false);
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }

    var settingsForm = document.getElementById('form-adm-settings');
    if (settingsForm) {
      settingsForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        try {
          await U.apiFetch('/api/kompakbima/admin/settings', {
            method: 'PATCH',
            body: JSON.stringify({
              registrationOpen: document.getElementById('set-reg-open').checked,
              examLink: document.getElementById('set-exam-link').value.trim(),
              examLinkEnabled: document.getElementById('set-exam-enabled').checked
            })
          });
          showAlert('Pengaturan portal & link ujian berhasil disimpan.', false);
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }
  }

  function closeEditModal() { editModal.classList.add('hidden'); }
  document.getElementById('btn-close-admin-edit').addEventListener('click', closeEditModal);
  document.getElementById('btn-cancel-admin-edit').addEventListener('click', closeEditModal);

  document.getElementById('form-admin-edit').addEventListener('submit', async function (e) {
    e.preventDefault();
    var id = document.getElementById('ae-id').value;
    try {
      await U.apiFetch('/api/kompakbima/admin/participants/' + id, {
        method: 'PATCH',
        body: JSON.stringify({
          nama: document.getElementById('ae-nama').value.trim(),
          asalSekolah: document.getElementById('ae-sekolah').value.trim(),
          tempatLahir: document.getElementById('ae-tempat').value.trim(),
          tanggalLahir: document.getElementById('ae-tanggal').value,
          namaPenanggungJawab: document.getElementById('ae-pj').value.trim(),
          noHpPenanggungJawab: document.getElementById('ae-hp').value.trim(),
          alamat: document.getElementById('ae-alamat').value.trim(),
          paymentStatus: document.getElementById('ae-pay').value,
          verificationStatus: document.getElementById('ae-verif').value,
          verificationNote: document.getElementById('ae-note').value.trim()
        })
      });
      closeEditModal();
      showAlert('Data peserta berhasil diperbarui.', false);
      await loadOverview();
    } catch (err) {
      showAlert(err.message, true);
    }
  });

  document.getElementById('form-admin-login').addEventListener('submit', async function (e) {
    e.preventDefault();
    var errEl = document.getElementById('admin-login-error');
    errEl.classList.add('hidden');
    try {
      await U.apiFetch('/api/kompakbima/admin/login', {
        method: 'POST',
        body: JSON.stringify({
          username: document.getElementById('adm-user').value.trim(),
          password: document.getElementById('adm-pass').value
        })
      });
      loginView.classList.add('hidden');
      dashView.classList.remove('hidden');
      logoutBtn.classList.remove('hidden');
      state.authenticated = true;
      await loadOverview();
    } catch (err) {
      errEl.textContent = err.message;
      errEl.classList.remove('hidden');
    }
  });

  logoutBtn.addEventListener('click', async function () {
    await U.apiFetch('/api/kompakbima/logout', { method: 'POST' });
    window.location.reload();
  });

  async function loadOverview() {
    try {
      state.overview = await U.apiFetch('/api/kompakbima/admin/overview');
      render();
    } catch (err) {
      loginView.classList.remove('hidden');
      dashView.classList.add('hidden');
      logoutBtn.classList.add('hidden');
    }
  }

  if (state.authenticated) {
    loadOverview();
  }
});
</script>

<?php require __DIR__ . '/../../templates/layout_bottom.php'; ?>
