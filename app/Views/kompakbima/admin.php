<?php
declare(strict_types=1);

$site = $site ?? get_site_config();
$loadKompakbimaLibs = true;

$auth = get_session_auth();
$isAdminAuthenticated = $auth && $auth['role'] === 'admin';
$isAdminClaimed = $repo->isAdminClaimed();
$adminUserDefault = $repo->getAdminUsername();

require __DIR__ . '/../layouts/top.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink-muted hover:text-th-accent-ink transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Portal KOMPAKBIMA
    </a>
    <div class="flex flex-wrap items-center gap-2">
      <button id="btn-admin-logout" type="button" class="<?= $isAdminAuthenticated ? '' : 'hidden' ?> inline-flex items-center gap-2 px-4 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs transition-colors">
        Keluar Panel Admin
      </button>
    </div>
  </div>

  <!-- AKTIVASI PERDANA ADMIN (BELUM ADA SECRET) -->
  <section id="admin-claim-view" class="<?= (!$isAdminAuthenticated && !$isAdminClaimed) ? '' : 'hidden' ?> max-w-md mx-auto rounded-2xl bg-th-surface/95 dark:bg-th-surface/80 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8 mt-6">
    <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1">Aktivasi Perdana · Keamanan</p>
    <h1 class="font-heading font-black text-2xl text-th-ink mb-2">Buat Password Admin KOMPAKBIMA</h1>
    <p class="text-xs text-th-ink-muted leading-relaxed mb-5">
      Belum ada password Admin Panitia KOMPAKBIMA yang disetel di <code class="text-th-accent-ink">.env</code> maupun penyimpanan lokal. Silakan buat username &amp; password pertama kali untuk mengunci panel admin ini.
    </p>

    <div id="admin-claim-error" class="hidden mb-4 rounded-xl bg-red-50 dark:bg-rose-500/15 border border-red-200 dark:border-rose-400/40 px-4 py-3 text-xs text-red-700 dark:text-rose-200"></div>

    <form id="form-admin-claim" class="space-y-4">
      <div>
        <label for="claim-adm-user" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Username Admin *</label>
        <input id="claim-adm-user" type="text" required autocomplete="username" value="<?= e($adminUserDefault) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink" />
      </div>
      <div>
        <label for="claim-adm-pass" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Password Baru (Min. 6 Karakter) *</label>
        <div class="relative">
          <input id="claim-adm-pass" type="password" required minlength="6" autocomplete="new-password" placeholder="Masukkan password panitia baru" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink" />
          <button type="button" data-toggle-password="claim-adm-pass" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink transition-colors">
            <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
          </button>
        </div>
      </div>
      <div>
        <label for="claim-adm-confirm" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Ulangi Password *</label>
        <div class="relative">
          <input id="claim-adm-confirm" type="password" required minlength="6" autocomplete="new-password" placeholder="Ketik ulang password" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink" />
          <button type="button" data-toggle-password="claim-adm-confirm" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink transition-colors">
            <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
          </button>
        </div>
      </div>
      <button type="submit" class="w-full py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-sm transition-colors shadow-lg shadow-brand-mint/20">
        Simpan &amp; Masuk Panel Admin
      </button>
    </form>
  </section>

  <!-- LOGIN ADMIN -->
  <section id="admin-login-view" class="<?= (!$isAdminAuthenticated && $isAdminClaimed) ? '' : 'hidden' ?> max-w-md mx-auto rounded-2xl bg-th-surface/90 dark:bg-th-surface/80 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8 mt-6">
    <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink mb-1">Akses Khusus Panitia</p>
    <h1 class="font-heading font-black text-2xl text-th-ink mb-2">Login Panel Admin KOMPAKBIMA</h1>
    <p class="text-xs text-th-ink-muted mb-5">Masuk dengan akun panitia untuk memverifikasi peserta, memeriksa bukti bayar, serta merilis Nomor Tes dan Golden Ticket.</p>

    <div id="admin-login-error" class="hidden mb-4 rounded-xl bg-red-50 dark:bg-rose-500/15 border border-red-200 dark:border-rose-400/40 px-4 py-3 text-xs text-red-700 dark:text-rose-200"></div>

    <form id="form-admin-login" class="space-y-4">
      <div>
        <label for="adm-user" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Username Admin</label>
        <input id="adm-user" type="text" required autocomplete="username" value="<?= e($adminUserDefault) ?>" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-3 text-sm text-th-ink" />
      </div>
      <div>
        <label for="adm-pass" class="block text-xs font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-1">Password Admin</label>
        <div class="relative">
          <input id="adm-pass" type="password" required autocomplete="current-password" placeholder="Masukkan password panitia" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong pl-4 pr-11 py-3 text-sm text-th-ink" />
          <button type="button" data-toggle-password="adm-pass" aria-label="Lihat password" title="Lihat password" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-th-ink-muted hover:text-th-ink transition-colors">
            <svg data-eye-show class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            <svg data-eye-hide class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path stroke-linecap="round" stroke-linejoin="round" d="m2 2 20 20"/></svg>
          </button>
        </div>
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
      <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-8 text-center text-sm text-th-ink-muted">
        Memuat data dashboard admin...
      </div>
    </div>
  </section>
</div>

<!-- MODAL POPUP PREVIEW BUKTI PEMBAYARAN (EMBED + DOWNLOAD) -->
<div id="modal-payment-proof" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm p-4 flex items-center justify-center">
  <div class="w-full max-w-3xl rounded-2xl bg-th-surface border border-th-border-strong p-5 sm:p-6 max-h-[92vh] flex flex-col shadow-2xl">
    <div class="flex items-start justify-between gap-4 mb-4">
      <div>
        <p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink">Verifikasi Bukti Pembayaran</p>
        <h3 id="proof-modal-title" class="font-heading font-extrabold text-lg text-th-ink"></h3>
        <div id="proof-modal-sub" class="text-xs text-th-ink-muted flex flex-wrap items-center gap-2 mt-0.5"></div>
      </div>
      <button id="btn-close-proof-modal" type="button" class="px-3 py-1.5 rounded-lg bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs font-bold text-th-ink">Tutup</button>
    </div>

    <div id="proof-embed-container" class="flex-1 min-h-[320px] max-h-[60vh] overflow-auto rounded-xl bg-th-surface-alt border border-th-border p-3 flex items-center justify-center"></div>

    <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-4 border-t border-th-border">
      <a id="btn-download-original-proof" href="#" download class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">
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
  <div class="w-full max-w-2xl rounded-2xl bg-th-surface border border-th-border-strong p-6 max-h-[90vh] overflow-y-auto shadow-2xl">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-heading font-extrabold text-lg text-th-ink">Ubah Data &amp; Verifikasi Peserta</h3>
      <button id="btn-close-admin-edit" type="button" class="text-xs text-th-ink-muted hover:text-th-ink font-bold">Tutup</button>
    </div>
    <form id="form-admin-edit" class="space-y-4">
      <input id="ae-id" type="hidden" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama Lengkap *</label><input id="ae-nama" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Asal Sekolah *</label><input id="ae-sekolah" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tempat Lahir *</label><input id="ae-tempat" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tanggal Lahir *</label><input id="ae-tanggal" type="date" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Ortu / Guru PJ *</label><input id="ae-pj" type="text" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
        <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">No. HP PJ *</label><input id="ae-hp" type="tel" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>
      </div>
      <div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Alamat Lengkap *</label><textarea id="ae-alamat" rows="2" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink"></textarea></div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Status Pembayaran</label>
          <select id="ae-pay" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink">
            <option value="belum_bayar">Belum Bayar</option>
            <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
            <option value="lunas">Lunas</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Status Verifikasi</label>
          <select id="ae-verif" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink">
            <option value="menunggu">Menunggu</option>
            <option value="terverifikasi">Terverifikasi</option>
            <option value="perbaikan">Perlu Perbaikan</option>
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Catatan Verifikasi Panitia (Opsional)</label>
        <input id="ae-note" type="text" placeholder="Contoh: Foto bukti blur atau nama kurang tepat" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" />
      </div>
      <div class="flex justify-end gap-3 pt-2">
        <button id="btn-cancel-admin-edit" type="button" class="px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Batal</button>
        <button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var U = window.KompakbimaUtils;
  var claimView = document.getElementById('admin-claim-view');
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
  var editionTitle = <?= json_encode((string)($site['editionLabel'] ?? 'MILAD Ke-31')) ?>;

  var state = {
    authenticated: <?= json_encode($isAdminAuthenticated) ?>,
    claimed: <?= json_encode($isAdminClaimed) ?>,
    overview: null,
    activeTab: 'verifikasi',
    filter: 'all',
    search: '',
    confirmDeleteId: null
  };

  function showAlert(msg, isError) {
    alertBox.textContent = msg;
    alertBox.className = 'rounded-xl px-4 py-3 text-sm border ' + (isError
      ? 'bg-red-50 dark:bg-rose-500/15 border-red-200 dark:border-rose-400/40 text-red-700 dark:text-rose-200'
      : 'bg-brand-mint/15 border-brand-mint/40 text-th-accent-ink');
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
    var subEl = document.getElementById('proof-modal-sub');
    subEl.innerHTML =
      '<span>' + U.escapeHtml(participant.asalSekolah) + ' · PJ: <strong class="text-th-ink">' + U.escapeHtml(participant.namaPenanggungJawab) + '</strong> · No. HP PJ: <strong class="font-mono text-th-accent-ink">' + U.escapeHtml(participant.noHpPenanggungJawab || '-') + '</strong></span>' +
      (participant.noHpPenanggungJawab
        ? '<a href="' + U.escapeHtml(U.formatWhatsappUrl(participant.noHpPenanggungJawab)) + '" target="_blank" rel="noopener noreferrer" class="text-[10px] uppercase font-bold px-1.5 py-0.5 rounded bg-brand-mint text-brand-darker hover:bg-brand-mintHover">Chat WA</a>'
        : '') +
      '<span>· File: ' + U.escapeHtml(participant.paymentProofFileName || 'bukti-bayar') + '</span>';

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
      proofEmbedContainer.innerHTML = '<p class="text-xs text-red-600 dark:text-rose-300">File bukti tidak dapat ditampilkan.</p>';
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
        (active ? 'bg-brand-mint text-brand-darker' : 'bg-th-surface text-th-ink-muted hover:text-th-ink border border-th-border') + '">' +
        t.label + '</button>';
    }).join('');

    var bodyHtml = '';

    if (state.activeTab === 'verifikasi') {
      var filtered = getFilteredParticipants();
      var cardsHtml = filtered.map(function (p) {
        var pj = p.coordinatorId ? coordMap[p.coordinatorId] : null;
        var deleteZone = state.confirmDeleteId === p.id
          ? '<span class="grid grid-cols-2 gap-1">' +
              '<button type="button" class="btn-del-yes px-2 py-2 rounded-lg bg-rose-500 hover:bg-rose-600 text-white text-[11px] font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Ya</button>' +
              '<button type="button" class="btn-del-no px-2 py-2 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-th-ink text-[11px] whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Batal</button>' +
            '</span>'
          : '<button type="button" class="btn-del-ask px-3 py-2 rounded-lg bg-red-50 dark:bg-rose-500/15 hover:bg-red-100 dark:hover:bg-rose-500/30 border border-red-200 dark:border-rose-400/20 text-red-700 dark:text-rose-200 text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Hapus</button>';

        return '<div class="rounded-xl bg-th-surface-alt/80 border border-th-border p-4 sm:p-5 flex flex-col lg:flex-row lg:items-start justify-between gap-5">' +
          '<div class="flex-1 min-w-0 space-y-2">' +
            '<div class="flex flex-wrap items-center gap-2">' +
              '<span class="font-heading font-extrabold text-sm text-th-ink">' + U.escapeHtml(p.nama) + '</span>' +
              '<span class="px-2 py-0.5 rounded-md bg-th-surface border border-th-border text-[11px] font-bold text-th-accent-ink">' + U.escapeHtml(p.registrationCode) + '</span>' +
              '<span class="text-[11px] text-th-ink-muted">' + (p.registrationType === 'kolektif' ? 'Kolektif' : 'Mandiri') + '</span>' +
              (p.goldenTicket ? '<span class="px-2 py-0.5 rounded-md bg-amber-400 text-brand-darker text-[11px] font-black">Golden Ticket #' + U.escapeHtml(p.peringkat || '') + '</span>' : '') +
            '</div>' +
            '<div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-th-ink-muted">' +
              '<span>' + U.escapeHtml(p.asalSekolah) + '</span>' +
              '<span class="text-th-ink-subtle">·</span>' +
              '<span>TTL: ' + U.escapeHtml(U.formatTtlDisplay(p.tempatLahir, p.tanggalLahir)) + '</span>' +
            '</div>' +
            '<div class="flex flex-wrap items-center gap-2 text-xs pt-0.5">' +
              '<span class="px-2.5 py-1 rounded-lg bg-th-surface border border-th-border text-th-ink font-medium break-words">Penanggung Jawab: <strong class="text-th-ink font-bold">' + U.escapeHtml(p.namaPenanggungJawab) + '</strong></span>' +
              '<span class="inline-flex flex-wrap items-center gap-1.5 px-2.5 py-1 rounded-lg bg-brand-mint/15 border border-brand-mint/30 text-th-accent-ink">' +
                '<span class="text-th-ink/80">No. HP PJ:</span>' +
                '<strong class="font-mono font-bold text-th-accent-ink">' + U.escapeHtml(p.noHpPenanggungJawab || '-') + '</strong>' +
                (p.noHpPenanggungJawab ? '<a href="' + U.escapeHtml(U.formatWhatsappUrl(p.noHpPenanggungJawab)) + '" target="_blank" rel="noopener noreferrer" class="ml-0.5 text-[10px] uppercase font-heading font-extrabold px-2 py-0.5 rounded bg-brand-mint text-brand-darker hover:bg-brand-mintHover whitespace-nowrap">Chat WA</a>' : '') +
              '</span>' +
            '</div>' +
            '<div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-th-ink-muted">' +
              '<span>User: <strong class="text-th-accent-ink">' + U.escapeHtml(p.portalUsername) + '</strong></span>' +
              '<span>Pass: <strong class="text-th-ink">' + U.escapeHtml(p.portalPassword || '(Reset dulu untuk lihat)') + '</strong></span>' +
              (pj ? '<span>PJ Kolektif: <strong class="text-th-ink">' + U.escapeHtml(pj.portalUsername) + '</strong> / Pass: <strong class="text-th-accent-ink">' + U.escapeHtml(pj.portalPassword || '-') + '</strong></span>' : '') +
              (p.nomorTes ? '<span>CBT: <strong class="text-th-ink">' + U.escapeHtml(p.nomorTes) + '</strong> (' + U.escapeHtml(p.testUsername || '-') + ')</span>' : '') +
            '</div>' +
            '<div class="pt-0.5">' +
              (p.hasPaymentProof ? '<button type="button" class="btn-view-proof px-3 py-1 rounded-md bg-brand-mint/20 hover:bg-brand-mint/30 text-th-accent-ink text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Cek Bukti Bayar</button>' : '<span class="text-[11px] text-th-ink-subtle">Belum ada file bukti bayar</span>') +
            '</div>' +
          '</div>' +
          '<div class="w-full lg:w-[290px] shrink-0 flex flex-col gap-2">' +
            '<div class="grid grid-cols-1 sm:grid-cols-2 gap-2">' +
              '<select class="sel-pay w-full min-w-0 rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-2 text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">' +
                '<option value="belum_bayar"' + (p.paymentStatus === 'belum_bayar' ? ' selected' : '') + '>Belum Bayar</option>' +
                '<option value="menunggu_verifikasi"' + (p.paymentStatus === 'menunggu_verifikasi' ? ' selected' : '') + '>Menunggu Verifikasi</option>' +
                '<option value="lunas"' + (p.paymentStatus === 'lunas' ? ' selected' : '') + '>Lunas</option>' +
              '</select>' +
              '<select class="sel-verif w-full min-w-0 rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-2 text-xs text-th-ink" data-id="' + U.escapeHtml(p.id) + '">' +
                '<option value="menunggu"' + (p.verificationStatus === 'menunggu' ? ' selected' : '') + '>Menunggu</option>' +
                '<option value="terverifikasi"' + (p.verificationStatus === 'terverifikasi' ? ' selected' : '') + '>Terverifikasi</option>' +
                '<option value="perbaikan"' + (p.verificationStatus === 'perbaikan' ? ' selected' : '') + '>Perlu Perbaikan</option>' +
              '</select>' +
            '</div>' +
            '<div class="grid grid-cols-2 gap-2">' +
              '<button type="button" class="btn-adm-pdf px-3 py-2 rounded-lg bg-brand-mint/15 hover:bg-brand-mint/25 text-th-accent-ink text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Bukti PDF</button>' +
              '<button type="button" class="btn-adm-reset px-3 py-2 rounded-lg bg-amber-100 dark:bg-white/10 hover:bg-amber-200 dark:hover:bg-white/15 border border-amber-300 dark:border-transparent text-amber-800 dark:text-amber-200 text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Reset Pass</button>' +
            '</div>' +
            '<div class="grid grid-cols-2 gap-2">' +
              '<button type="button" class="btn-adm-edit px-3 py-2 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-th-ink text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Ubah</button>' +
              deleteZone +
            '</div>' +
          '</div>' +
        '</div>';
      }).join('');

      bodyHtml =
        '<div class="flex flex-col md:flex-row md:items-center justify-between gap-3">' +
          '<div class="flex flex-wrap gap-2">' +
            [
              { id: 'all', label: 'Semua (' + ov.participants.length + ')' },
              { id: 'unverified', label: 'Belum Verifikasi' },
              { id: 'unpaid', label: 'Belum Lunas' },
              { id: 'golden', label: 'Golden Ticket (' + s.goldenTicketCount + ')' }
            ].map(function (f) {
              return '<button type="button" data-filter="' + f.id + '" class="btn-filter px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors ' +
                (state.filter === f.id ? 'bg-th-ink text-th-bg' : 'bg-th-surface text-th-ink-muted hover:text-th-ink border border-th-border') + '">' + f.label + '</button>';
            }).join('') +
          '</div>' +
          '<div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full md:w-auto">' +
            '<input id="adm-search" type="search" value="' + U.escapeHtml(state.search) + '" placeholder="Cari nama / kode / sekolah..." class="w-full sm:w-60 rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2 text-xs text-th-ink placeholder:text-th-ink-subtle" />' +
            '<button id="btn-print-filtered" type="button" ' + (filtered.length === 0 ? 'disabled' : '') + ' class="w-full sm:w-auto px-4 py-2 rounded-xl bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-bold text-xs whitespace-nowrap">Cetak PDF (' + filtered.length + ')</button>' +
          '</div>' +
        '</div>' +
        '<div class="space-y-3">' + (cardsHtml || '<div class="rounded-xl bg-th-surface-alt/60 border border-th-border p-6 text-center text-xs text-th-ink-subtle">Belum ada data peserta sesuai filter.</div>') + '</div>';
    } else if (state.activeTab === 'koordinator') {
      var coords = getFilteredCoordinators();
      var coordHtml = coords.map(function (c) {
        var students = (ov.participants || []).filter(function (p) { return p.coordinatorId === c.id; });
        return '<div class="rounded-xl bg-th-surface-alt/80 border border-th-border p-4 sm:p-5 flex flex-col lg:flex-row lg:items-start justify-between gap-5">' +
          '<div class="flex-1 min-w-0">' +
            '<h3 class="font-heading font-extrabold text-base text-th-ink">' + U.escapeHtml(c.asalSekolah) + '</h3>' +
            '<p class="text-xs text-th-ink-muted mt-0.5">Guru PJ: <strong class="text-th-ink">' + U.escapeHtml(c.namaGuru) + '</strong> · HP: ' + U.escapeHtml(c.noHpGuru) + ' · Siswa: <strong class="text-th-accent-ink">' + students.length + '</strong></p>' +
            '<p class="text-xs text-th-ink-muted mt-1.5">User PJ: <strong class="text-th-accent-ink">' + U.escapeHtml(c.portalUsername) + '</strong> · Pass PJ: <strong class="text-th-ink">' + U.escapeHtml(c.portalPassword || '(Reset untuk melihat)') + '</strong></p>' +
          '</div>' +
          '<div class="w-full lg:w-[290px] shrink-0 grid grid-cols-2 gap-2">' +
            '<button type="button" class="btn-adm-pj-cred px-3 py-2 rounded-lg bg-brand-mint/15 hover:bg-brand-mint/25 text-xs font-bold text-th-accent-ink whitespace-nowrap" data-id="' + U.escapeHtml(c.id) + '">Kredensial PJ</button>' +
            '<button type="button" class="btn-adm-pj-pdf px-3 py-2 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-xs font-bold text-th-ink whitespace-nowrap" data-id="' + U.escapeHtml(c.id) + '">PDF (' + students.length + ')</button>' +
            '<button type="button" class="col-span-2 btn-adm-pj-reset px-3 py-2 rounded-lg bg-amber-100 dark:bg-amber-500/20 hover:bg-amber-200 dark:hover:bg-amber-500/30 border border-amber-300 dark:border-transparent text-xs font-bold text-amber-800 dark:text-amber-200 whitespace-nowrap" data-id="' + U.escapeHtml(c.id) + '">Reset Password PJ</button>' +
          '</div>' +
        '</div>';
      }).join('');

      bodyHtml =
        '<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
          '<h2 class="font-heading font-extrabold text-base text-th-ink">Daftar Akun Koordinator Sekolah</h2>' +
          '<input id="adm-search" type="search" value="' + U.escapeHtml(state.search) + '" placeholder="Cari sekolah / guru PJ..." class="w-full sm:w-64 rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2 text-xs text-th-ink placeholder:text-th-ink-subtle" />' +
        '</div>' +
        '<div class="space-y-3">' + (coordHtml || '<div class="rounded-xl bg-th-surface-alt/60 border border-th-border p-6 text-center text-xs text-th-ink-subtle">Belum ada pendaftaran koordinator sekolah.</div>') + '</div>';
    } else if (state.activeTab === 'tes') {
      bodyHtml =
        '<div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-4 max-w-2xl">' +
          '<h2 class="font-heading font-extrabold text-lg text-th-ink">Upload Kredensial &amp; Nomor Tes (.xlsx)</h2>' +
          '<p class="text-xs text-th-ink-muted">Unduh template berisi daftar peserta terdaftar, isi kolom <code>nomor_tes</code>, <code>test_username</code>, dan <code>test_password</code>, lalu unggah kembali.</p>' +
          '<div class="flex flex-wrap gap-3">' +
            '<button id="btn-dl-test-tpl" type="button" class="px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Unduh Template Kredensial Tes (.xlsx)</button>' +
          '</div>' +
          '<input id="inp-upload-test" type="file" accept=".xlsx,.xls" class="block w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-mint file:text-brand-darker cursor-pointer" />' +
        '</div>';
    } else if (state.activeTab === 'peringkat') {
      bodyHtml =
        '<div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-4 max-w-2xl">' +
          '<h2 class="font-heading font-extrabold text-lg text-th-ink">Upload Peringkat &amp; Golden Ticket 200 Besar (.xlsx)</h2>' +
          '<p class="text-xs text-th-ink-muted">Isi kolom <code>peringkat</code>, <code>skor_akhir</code>, dan <code>golden_ticket</code> (YA/TIDAK — atau otomatis YA untuk peringkat 1 s.d. 200).</p>' +
          '<div class="flex flex-wrap gap-3">' +
            '<button id="btn-dl-rank-tpl" type="button" class="px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Unduh Template Peringkat (.xlsx)</button>' +
          '</div>' +
          '<input id="inp-upload-rank" type="file" accept=".xlsx,.xls" class="block w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-mint file:text-brand-darker cursor-pointer" />' +
        '</div>';
    } else if (state.activeTab === 'pengaturan') {
      var st = ov.settings;
      bodyHtml =
        '<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">' +
          '<form id="form-adm-settings" class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-4">' +
            '<h2 class="font-heading font-extrabold text-lg text-th-ink">Pengaturan Portal &amp; Link Ujian</h2>' +
            '<label class="flex items-center gap-3 text-sm text-th-ink cursor-pointer">' +
              '<input id="set-reg-open" type="checkbox" class="w-4 h-4 accent-emerald-500" ' + (st.registrationOpen ? 'checked' : '') + ' />' +
              '<span>Buka Pendaftaran Peserta Baru</span>' +
            '</label>' +
            '<div>' +
              '<label for="set-exam-link" class="block text-xs font-heading font-bold text-th-ink-muted mb-1">URL Halaman Ujian (CBT / Google Form)</label>' +
              '<input id="set-exam-link" type="url" value="' + U.escapeHtml(st.examLink || '') + '" placeholder="https://ujian.mtsn6ta.sch.id" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-4 py-2.5 text-sm text-th-ink" />' +
            '</div>' +
            '<label class="flex items-center gap-3 text-sm text-th-ink cursor-pointer">' +
              '<input id="set-exam-enabled" type="checkbox" class="w-4 h-4 accent-emerald-500" ' + (st.examLinkEnabled ? 'checked' : '') + ' />' +
              '<span>Aktifkan Tombol Link Ujian di Dashboard Peserta</span>' +
            '</label>' +
            '<button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Simpan Pengaturan</button>' +
          '</form>' +
          '<div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-3">' +
            '<h2 class="font-heading font-extrabold text-lg text-th-ink">Ketahanan Tampilan Password Portal</h2>' +
            '<p class="text-xs leading-relaxed ' + (ov.credentialKeyConfigured ? 'text-th-accent-ink' : 'text-amber-700 dark:text-amber-200') + '">' +
              (ov.credentialKeyConfigured
                ? 'Aktif (KOMPAKBIMA_CREDENTIAL_KEY terbaca dari .env). Password peserta & penanggung jawab tetap dapat dibaca permanen meskipun server di-restart atau kode diperbarui.'
                : 'Menggunakan kunci lokal otomatis (storage/.credential.key). Untuk server hosting produksi, disarankan mengisi KOMPAKBIMA_CREDENTIAL_KEY minimal 16 karakter di file .env.') +
            '</p>' +
          '</div>' +
        '</div>';
    }

    adminRoot.innerHTML =
      '<section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/80 border border-th-border shadow-sm dark:shadow-none p-5 sm:p-8">' +
        '<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">' +
          '<div class="min-w-0">' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink">Panel Kontrol Panitia KOMPAKBIMA · ' + U.escapeHtml(editionTitle) + '</p>' +
            '<h1 class="font-heading font-black text-2xl sm:text-3xl text-th-ink mt-1">Verifikasi &amp; Manajemen Peserta</h1>' +
          '</div>' +
          '<button id="btn-export-db" type="button" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs shrink-0">Ekspor Data DB (.xlsx)</button>' +
        '</div>' +
        '<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mt-6 pt-6 border-t border-th-border text-xs">' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3"><p class="text-th-ink-muted">Total Peserta</p><p class="font-heading font-black text-xl text-th-ink">' + s.totalPeserta + '</p></div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3"><p class="text-th-ink-muted">Mandiri / Kolektif</p><p class="font-heading font-black text-xl text-th-ink">' + s.mandiriCount + ' / ' + s.kolektifCount + '</p></div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3"><p class="text-th-ink-muted">Lunas</p><p class="font-heading font-black text-xl text-th-accent-ink">' + s.paymentVerifiedCount + '</p></div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3"><p class="text-th-ink-muted">Terverifikasi</p><p class="font-heading font-black text-xl text-th-ink">' + s.dataVerifiedCount + '</p></div>' +
          '<div class="col-span-2 sm:col-span-1 rounded-xl bg-th-surface-alt/70 border border-th-border p-3"><p class="text-th-ink-muted">Golden Ticket</p><p class="font-heading font-black text-xl text-amber-700 dark:text-amber-300">' + s.goldenTicketCount + '</p></div>' +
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
        await U.downloadRegistrationProofPdf(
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
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        var p = ov.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        await U.downloadRegistrationProofPdf(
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

    document.querySelectorAll('.btn-adm-pj-cred').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var c = coordMap[btn.getAttribute('data-id')];
        if (!c) return;
        var count = ov.participants.filter(function (p) { return p.coordinatorId === c.id; }).length;
        await U.downloadCoordinatorCredentialPdf({
          namaGuru: c.namaGuru,
          asalSekolah: c.asalSekolah,
          noHpGuru: c.noHpGuru,
          coordinatorUsername: c.portalUsername,
          coordinatorPassword: c.portalPassword || null
        }, count);
      });
    });

    document.querySelectorAll('.btn-adm-pj-pdf').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var c = coordMap[btn.getAttribute('data-id')];
        if (!c) return;
        var students = ov.participants.filter(function (p) { return p.coordinatorId === c.id; });
        var safeSchool = (c.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
        await U.downloadRegistrationProofPdf(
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

  var claimForm = document.getElementById('form-admin-claim');
  if (claimForm) {
    claimForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      var errEl = document.getElementById('admin-claim-error');
      errEl.classList.add('hidden');
      try {
        await U.apiFetch('/api/kompakbima/admin/claim', {
          method: 'POST',
          body: JSON.stringify({
            username: document.getElementById('claim-adm-user').value.trim(),
            password: document.getElementById('claim-adm-pass').value,
            passwordConfirm: document.getElementById('claim-adm-confirm').value
          })
        });
        if (claimView) claimView.classList.add('hidden');
        loginView.classList.add('hidden');
        dashView.classList.remove('hidden');
        logoutBtn.classList.remove('hidden');
        state.authenticated = true;
        state.claimed = true;
        await loadOverview();
      } catch (err) {
        errEl.textContent = err.message;
        errEl.classList.remove('hidden');
      }
    });
  }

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
      if (claimView) claimView.classList.add('hidden');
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
      if (state.claimed) {
        loginView.classList.remove('hidden');
        if (claimView) claimView.classList.add('hidden');
      } else {
        if (claimView) claimView.classList.remove('hidden');
        loginView.classList.add('hidden');
      }
      dashView.classList.add('hidden');
      logoutBtn.classList.add('hidden');
    }
  }

  if (state.authenticated) {
    loadOverview();
  }
});
</script>

<?php require __DIR__ . '/../layouts/bottom.php'; ?>
