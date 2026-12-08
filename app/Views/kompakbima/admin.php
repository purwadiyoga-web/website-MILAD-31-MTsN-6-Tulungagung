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
<div id="modal-payment-proof" class="hidden fixed inset-0 z-[70] bg-black/80 backdrop-blur-sm p-4 flex items-center justify-center">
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
<div id="modal-admin-edit" class="hidden fixed inset-0 z-[70] bg-black/80 backdrop-blur-sm p-4 flex items-center justify-center">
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
      <div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <p class="text-xs font-heading font-extrabold uppercase tracking-wider text-th-accent-ink">Hasil Lomba &amp; Sertifikat Peserta</p>
          <label class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink cursor-pointer">
            <input id="ae-golden" type="checkbox" class="w-4 h-4 accent-amber-500" />
            <span>Peraih Golden Ticket</span>
          </label>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div><label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Peringkat</label><input id="ae-rank" type="number" min="0" placeholder="Contoh: 1" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" /></div>
          <div><label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Skor Akhir</label><input id="ae-score" type="number" step="any" placeholder="Contoh: 95.5" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3 py-2 text-xs text-th-ink" /></div>
          <div><label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Nomor Sertifikat (Opsional)</label><input id="ae-cert-no" type="text" placeholder="Kosong = Template otomatis" class="w-full rounded-xl bg-th-surface border border-th-border-strong px-3 py-2 text-xs font-mono text-th-ink" /></div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
          <div><label class="block text-[11px] font-bold text-th-ink-muted mb-1">Nilai B. Indonesia</label><input id="ae-score-bindo" type="number" step="any" placeholder="-" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs text-th-ink" /></div>
          <div><label class="block text-[11px] font-bold text-th-ink-muted mb-1">Nilai IPA</label><input id="ae-score-ipa" type="number" step="any" placeholder="-" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs text-th-ink" /></div>
          <div><label class="block text-[11px] font-bold text-th-ink-muted mb-1">Nilai Matematika</label><input id="ae-score-mat" type="number" step="any" placeholder="-" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs text-th-ink" /></div>
          <div><label class="block text-[11px] font-bold text-th-ink-muted mb-1">Nilai Agama</label><input id="ae-score-agama" type="number" step="any" placeholder="-" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-xs text-th-ink" /></div>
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

<!-- MODAL CANVAS TANDA TANGAN LANGSUNG PANITIA -->
<div id="adm-sig-modal" class="hidden fixed inset-0 z-[70] bg-black/80 backdrop-blur-sm p-4 flex items-center justify-center">
  <div class="w-full max-w-md rounded-2xl bg-th-surface border border-th-border-strong p-5 shadow-2xl space-y-4">
    <div class="flex items-center justify-between">
      <h3 class="font-heading font-extrabold text-base text-th-ink">Tanda Tangan Langsung</h3>
      <button id="adm-sig-close" type="button" class="text-xs font-bold text-th-ink-muted hover:text-th-ink">Tutup</button>
    </div>
    <p class="text-xs text-th-ink-muted">Goreskan tanda tangan di kotak putih di bawah ini, lalu klik Terapkan.</p>
    <canvas id="adm-sig-canvas" width="460" height="200" class="w-full rounded-xl bg-white border-2 border-dashed border-slate-300 touch-none cursor-crosshair"></canvas>
    <div class="flex items-center justify-between gap-2">
      <button id="adm-sig-reset" type="button" class="px-4 py-2 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-xs font-bold text-th-ink">Bersihkan</button>
      <button id="adm-sig-apply" type="button" class="px-5 py-2 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Terapkan TTD</button>
    </div>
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

  function resolveMediaSrc(raw) {
    var v = String(raw || '').trim();
    if (!v) return '';
    if (v.indexOf('data:image/') === 0 || /^https?:\/\//i.test(v)) return v;
    return U.appUrl('/' + v.replace(/^\/+/, ''));
  }

  function readImageAsDataUrl(file) {
    return new Promise(function (resolve, reject) {
      if (!file) return reject(new Error('Pilih file gambar terlebih dahulu.'));
      var nameLower = String(file.name || '').toLowerCase();
      var typeLower = String(file.type || '').toLowerCase();
      var isSvg = typeLower === 'image/svg+xml' || typeLower === 'image/svg' || nameLower.endsWith('.svg');
      var isPng = typeLower === 'image/png' || typeLower === 'image/x-png' || nameLower.endsWith('.png');
      var isJpg = typeLower === 'image/jpeg' || typeLower === 'image/jpg' || typeLower === 'image/pjpeg' || nameLower.endsWith('.jpg') || nameLower.endsWith('.jpeg');
      var isWebp = typeLower === 'image/webp' || nameLower.endsWith('.webp');

      if (!isSvg && !isPng && !isJpg && !isWebp) {
        return reject(new Error('Format file harus PNG, JPG/JPEG, WebP, atau SVG.'));
      }

      if (isSvg) {
        if (file.size > 1.5 * 1024 * 1024) {
          return reject(new Error('Ukuran file SVG maksimal 1,5 MB.'));
        }
        var svgReader = new FileReader();
        svgReader.onload = function () {
          var svgText = String(svgReader.result || '').trim();
          if (svgText.toLowerCase().indexOf('<svg') === -1) {
            return reject(new Error('File SVG tidak valid.'));
          }
          try {
            var bytes = new TextEncoder().encode(svgText);
            var bin = '';
            for (var i = 0; i < bytes.length; i++) bin += String.fromCharCode(bytes[i]);
            resolve('data:image/svg+xml;base64,' + btoa(bin));
          } catch (err) {
            reject(new Error('Gagal memproses file SVG.'));
          }
        };
        svgReader.onerror = function () { reject(new Error('Gagal membaca file SVG.')); };
        svgReader.readAsText(file);
        return;
      }

      if (file.size > 8 * 1024 * 1024) {
        return reject(new Error('Ukuran file gambar maksimal 8 MB.'));
      }

      var reader = new FileReader();
      reader.onload = function () {
        var rawUrl = String(reader.result || '');
        // Jika browser tidak mengisi MIME atau memberi alias image/jpg, normalisasi prefix
        if (rawUrl.indexOf('data:application/octet-stream;base64,') === 0 || rawUrl.indexOf('data:;base64,') === 0) {
          var b64Part = rawUrl.split(',')[1] || '';
          var fixedMime = isPng ? 'image/png' : (isWebp ? 'image/webp' : 'image/jpeg');
          rawUrl = 'data:' + fixedMime + ';base64,' + b64Part;
        } else if (rawUrl.indexOf('data:image/jpg;base64,') === 0) {
          rawUrl = 'data:image/jpeg;base64,' + rawUrl.slice('data:image/jpg;base64,'.length);
        }

        // Jika sudah <= 1.2 MB, langsung kirim; jika lebih besar, perkecil proporsional lewat canvas
        if (file.size <= 1.2 * 1024 * 1024 && rawUrl.length <= 1800000) {
          return resolve(rawUrl);
        }

        var img = new Image();
        img.onload = function () {
          var maxSide = 1400;
          var nw = img.naturalWidth || img.width || 800;
          var nh = img.naturalHeight || img.height || 800;
          var scale = Math.min(1, maxSide / Math.max(nw, nh));
          var cw = Math.max(1, Math.round(nw * scale));
          var ch = Math.max(1, Math.round(nh * scale));
          var cv = document.createElement('canvas');
          cv.width = cw;
          cv.height = ch;
          var cctx = cv.getContext('2d');
          if (!cctx) return resolve(rawUrl);
          cctx.clearRect(0, 0, cw, ch);
          cctx.drawImage(img, 0, 0, cw, ch);
          var outMime = (isPng || isWebp) ? 'image/png' : 'image/jpeg';
          var outUrl = outMime === 'image/jpeg' ? cv.toDataURL('image/jpeg', 0.88) : cv.toDataURL('image/png');
          resolve(outUrl);
        };
        img.onerror = function () {
          reject(new Error('File gambar tidak dapat dibaca atau rusak.'));
        };
        img.src = rawUrl;
      };
      reader.onerror = function () { reject(new Error('Gagal membaca file gambar.')); };
      reader.readAsDataURL(file);
    });
  }

  function getDetailScoreMap(p) {
    var map = { bindo: '', ipa: '', mat: '', agama: '', extra: [] };
    var arr = Array.isArray(p && p.nilaiDetail) ? p.nilaiDetail : [];
    arr.forEach(function (d) {
      if (!d || !d.mapel) return;
      var k = String(d.mapel).toLowerCase();
      if (k.indexOf('indonesia') !== -1 || k.indexOf('bindo') !== -1) map.bindo = d.nilai;
      else if (k === 'ipa' || k.indexOf('alam') !== -1) map.ipa = d.nilai;
      else if (k.indexOf('matematika') !== -1 || k === 'mat' || k === 'mtk') map.mat = d.nilai;
      else if (k.indexOf('agama') !== -1 || k === 'pai') map.agama = d.nilai;
      else map.extra.push(d);
    });
    return map;
  }

  function hasCertResult(p) {
    return Boolean(p && (p.peringkat || p.goldenTicket || p.skorAkhir != null || (Array.isArray(p.nilaiDetail) && p.nilaiDetail.length > 0) || p.nomorSertifikat));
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
      { id: 'pengaturan', label: 'Link Ujian & Portal' },
      { id: 'sertifikat', label: 'Pengaturan Sertifikat' }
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

        var scoreBits = [];
        if (p.peringkat) scoreBits.push('Rank #' + p.peringkat);
        if (p.skorAkhir != null) scoreBits.push('Skor ' + p.skorAkhir);
        if (p.nomorSertifikat) scoreBits.push('No. Cert: ' + p.nomorSertifikat);

        return '<div class="rounded-xl bg-th-surface-alt/80 border border-th-border p-4 sm:p-5 flex flex-col lg:flex-row lg:items-start justify-between gap-5">' +
          '<div class="flex-1 min-w-0 space-y-2">' +
            '<div class="flex flex-wrap items-center gap-2">' +
              '<span class="font-heading font-extrabold text-sm text-th-ink">' + U.escapeHtml(p.nama) + '</span>' +
              '<span class="px-2 py-0.5 rounded-md bg-th-surface border border-th-border text-[11px] font-bold text-th-accent-ink">' + U.escapeHtml(p.registrationCode) + '</span>' +
              '<span class="text-[11px] text-th-ink-muted">' + (p.registrationType === 'kolektif' ? 'Kolektif' : 'Mandiri') + '</span>' +
              (p.goldenTicket ? '<span class="px-2 py-0.5 rounded-md bg-amber-400 text-brand-darker text-[11px] font-black">Golden Ticket' + (p.peringkat ? ' #' + U.escapeHtml(p.peringkat) : '') + '</span>' : '') +
              (scoreBits.length > 0 ? '<span class="px-2 py-0.5 rounded-md bg-brand-mint/15 border border-brand-mint/30 text-[11px] font-bold text-th-accent-ink">' + U.escapeHtml(scoreBits.join(' · ')) + '</span>' : '') +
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
              '<button type="button" class="btn-adm-cert-pdf px-3 py-2 rounded-lg bg-violet-500/15 hover:bg-violet-500/25 border border-violet-500/30 text-violet-700 dark:text-violet-200 text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Sertifikat PDF</button>' +
              '<button type="button" class="btn-adm-cert-print px-3 py-2 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-th-ink text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Cetak Sertifikat</button>' +
            '</div>' +
            '<div class="grid grid-cols-2 gap-2">' +
              '<button type="button" class="btn-adm-edit px-3 py-2 rounded-lg bg-th-surface hover:bg-th-hover border border-th-border text-th-ink text-xs font-bold whitespace-nowrap" data-id="' + U.escapeHtml(p.id) + '">Ubah</button>' +
              deleteZone +
            '</div>' +
          '</div>' +
        '</div>';
      }).join('');

      bodyHtml =
        '<div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">' +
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
          '<div class="flex flex-wrap items-center gap-2 w-full xl:w-auto">' +
            '<input id="adm-search" type="search" value="' + U.escapeHtml(state.search) + '" placeholder="Cari nama / kode / sekolah..." class="w-full sm:w-56 rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2 text-xs text-th-ink placeholder:text-th-ink-subtle" />' +
            '<button id="btn-print-filtered" type="button" ' + (filtered.length === 0 ? 'disabled' : '') + ' class="px-3.5 py-2 rounded-xl bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-bold text-xs whitespace-nowrap">Bukti PDF (' + filtered.length + ')</button>' +
            '<button id="btn-cert-pdf-filtered" type="button" ' + (filtered.length === 0 ? 'disabled' : '') + ' class="px-3.5 py-2 rounded-xl bg-violet-600 hover:bg-violet-700 disabled:opacity-40 text-white font-heading font-bold text-xs whitespace-nowrap">Sertifikat PDF (' + filtered.length + ')</button>' +
            '<button id="btn-cert-print-filtered" type="button" ' + (filtered.length === 0 ? 'disabled' : '') + ' class="px-3.5 py-2 rounded-xl bg-th-surface hover:bg-th-hover disabled:opacity-40 border border-th-border text-th-ink font-heading font-bold text-xs whitespace-nowrap">Cetak Otomatis (' + filtered.length + ')</button>' +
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
        '<div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6 space-y-4 max-w-3xl">' +
          '<h2 class="font-heading font-extrabold text-lg text-th-ink">Upload Peringkat, Nilai Detail &amp; Nomor Sertifikat (.xlsx)</h2>' +
          '<p class="text-xs text-th-ink-muted leading-relaxed">Unduh template berisi daftar peserta, lalu isi kolom <code>peringkat</code>, <code>skor_akhir</code>, <code>golden_ticket</code> (<code>YA</code> untuk Sertifikat Golden Ticket atau <code>TIDAK</code> / kosong untuk Sertifikat Peserta — penentuan Golden Ticket mengikuti isian kolom Excel ini saja), <code>nomor_sertifikat</code> (opsional; jika kosong mengikuti template sertifikat), serta nilai detail mapel (<code>nilai_bahasa_indonesia</code>, <code>nilai_ipa</code>, <code>nilai_matematika</code>, <code>nilai_pendidikan_agama</code>).</p>' +
          '<div class="flex flex-wrap gap-3">' +
            '<button id="btn-dl-rank-tpl" type="button" class="px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Unduh Template Peringkat &amp; Sertifikat (.xlsx)</button>' +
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
    } else if (state.activeTab === 'sertifikat') {
      var cert = (ov.settings && ov.settings.certificate) || {};
      var ketua = cert.ketuaPanitia || {};
      var kepala = cert.kepalaMadrasah || {};
      var rekanan = cert.rekanan || {};

      var logoSlots = [
        { id: 'adc-logo-kemenag', label: 'Logo Kemenag RI', val: cert.kemenagLogoUrl || 'assets/images/cert/logo-kemenag.svg', slot: 'logo-kemenag' },
        { id: 'adc-logo-madrasah', label: 'Logo MTsN 6 Tulungagung', val: cert.madrasahLogoUrl || 'assets/images/cert/logo-mtsn6.png', slot: 'logo-mtsn6' },
        { id: 'adc-logo-milad', label: 'Logo Milad 31', val: cert.miladLogoUrl || 'assets/images/favicon.png', slot: 'logo-milad' },
        { id: 'adc-logo-partner', label: 'Logo Genza (Kosong = Rekanan)', val: cert.partnerLogoUrl || '', slot: 'logo-partner' }
      ];

      var logosHtml = logoSlots.map(function (ls) {
        var prev = ls.val ? resolveMediaSrc(ls.val) : (ls.id === 'adc-logo-partner' ? U.appUrl('/api/kompakbima/partner-logo') : '');
        return '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3 space-y-2">' +
          '<div class="flex items-center justify-between gap-2">' +
            '<span class="text-[11px] font-heading font-bold text-th-ink">' + U.escapeHtml(ls.label) + '</span>' +
            '<img id="' + ls.id + '-prev" src="' + U.escapeHtml(prev) + '" alt="' + U.escapeHtml(ls.label) + '" class="' + (prev ? '' : 'hidden ') + 'h-8 w-8 object-contain rounded bg-white p-0.5 border border-th-border shrink-0" />' +
          '</div>' +
          '<input id="' + ls.id + '" type="text" value="' + U.escapeHtml(ls.val) + '" placeholder="assets/... atau URL" class="w-full rounded-lg bg-th-surface border border-th-border-strong px-2.5 py-1.5 text-[11px] text-th-ink" />' +
          '<input type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml,.png,.jpg,.jpeg,.webp,.svg" data-adm-upload-target="' + ls.id + '" data-adm-upload-slot="' + ls.slot + '" class="adm-cert-upload w-full text-[10px] text-th-ink-muted file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />' +
        '</div>';
      }).join('');

      var signers = [
        {
          key: 'ketua',
          heading: '1. Ketua Panitia KOMPAKBIMA',
          hasNip: true,
          hasSub: false,
          roleLabel: ketua.roleLabel || 'Ketua Panitia KOMPAKBIMA',
          subLabel: '',
          name: ketua.name || 'Fatatik Nuriana',
          nip: ketua.nip || '',
          ttd: ketua.signatureUrl || '',
          stamp: ketua.stampUrl || ''
        },
        {
          key: 'kepala',
          heading: '2. Kepala Madrasah',
          hasNip: true,
          hasSub: false,
          roleLabel: kepala.roleLabel || 'Kepala MTsN 6 Tulungagung',
          subLabel: '',
          name: kepala.name || 'Sri Utami, M.Pd.I',
          nip: kepala.nip || '19731209 199903 2 001',
          ttd: kepala.signatureUrl || 'assets/images/cert/ttd-kepala-madrasah.png',
          stamp: kepala.stampUrl || 'assets/images/cert/stempel-madrasah.png'
        },
        {
          key: 'rekanan',
          heading: '3. Branch Manager Genza',
          hasNip: false,
          hasSub: true,
          roleLabel: rekanan.roleLabel || 'Branch Manager Genza Education',
          subLabel: rekanan.subLabel || 'Cabang Kalangbret, Kabupaten Tulungagung',
          name: rekanan.name || 'Atik Agustina, M.Pd',
          nip: '',
          ttd: rekanan.signatureUrl || 'assets/images/cert/ttd-genza.png',
          stamp: rekanan.stampUrl || 'assets/images/cert/stempel-genza.png'
        }
      ];

      var signersHtml = signers.map(function (sg) {
        var k = sg.key;
        var ttdPrev = resolveMediaSrc(sg.ttd);
        var stPrev = resolveMediaSrc(sg.stamp);
        return '<div class="rounded-xl bg-th-surface border border-th-border p-4 space-y-3">' +
          '<p class="text-xs font-heading font-extrabold text-th-accent-ink">' + U.escapeHtml(sg.heading) + '</p>' +
          '<div><label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Label Jabatan</label>' +
            '<input id="adc-' + k + '-role" type="text" value="' + U.escapeHtml(sg.roleLabel) + '" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs text-th-ink" /></div>' +
          (sg.hasSub
            ? '<div><label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Sub-Jabatan / Cabang</label>' +
              '<input id="adc-' + k + '-sub" type="text" value="' + U.escapeHtml(sg.subLabel) + '" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs text-th-ink" /></div>'
            : '') +
          '<div><label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">Nama Penandatangan</label>' +
            '<input id="adc-' + k + '-name" type="text" value="' + U.escapeHtml(sg.name) + '" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs text-th-ink" /></div>' +
          (sg.hasNip
            ? '<div><label class="block text-[11px] font-heading font-bold text-th-ink-muted mb-1">NIP (Opsional)</label>' +
              '<input id="adc-' + k + '-nip" type="text" value="' + U.escapeHtml(sg.nip) + '" placeholder="Kosongkan jika belum ada NIP" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs font-mono text-th-ink" /></div>'
            : '') +
          '<div class="rounded-lg bg-white border border-slate-200 p-2">' +
            '<p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1 text-center">Pratinjau Tumpuk 20% (Stempel Kiri Bawah · TTD Kanan Atas)</p>' +
            '<div class="relative mx-auto w-[144px] h-[72px] flex items-center justify-center">' +
              '<img id="adm-prev-stamp-' + k + '" src="' + U.escapeHtml(stPrev) + '" alt="Stempel" class="' + (stPrev ? '' : 'hidden ') + 'absolute left-[6px] top-[4px] w-[72px] h-[64px] object-contain z-10 mix-blend-multiply opacity-90" />' +
              '<img id="adm-prev-ttd-' + k + '" src="' + U.escapeHtml(ttdPrev) + '" alt="TTD" class="' + (ttdPrev ? '' : 'hidden ') + 'absolute right-[6px] top-[4px] w-[78px] h-[64px] object-contain z-20 mix-blend-multiply" />' +
            '</div>' +
          '</div>' +
          '<div class="space-y-1.5 pt-1 border-t border-th-border/60">' +
            '<div class="flex items-center justify-between gap-2">' +
              '<label class="text-[11px] font-heading font-bold text-th-ink-muted">Tanda Tangan (Upload / Isi Langsung)</label>' +
              '<div class="flex items-center gap-1.5">' +
                '<button type="button" data-adm-draw-ttd="' + k + '" class="px-2 py-0.5 rounded bg-brand-mint/20 hover:bg-brand-mint/30 text-th-accent-ink text-[10px] font-bold">Isi Langsung</button>' +
                '<button type="button" data-adm-clear-cert="ttd-' + k + '" class="px-2 py-0.5 rounded bg-red-500/15 hover:bg-red-500/25 text-red-700 dark:text-rose-200 text-[10px] font-bold">Hapus</button>' +
              '</div>' +
            '</div>' +
            '<input id="adc-' + k + '-ttd" type="text" value="' + U.escapeHtml(sg.ttd) + '" placeholder="Path aset / URL" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-2.5 py-1.5 text-[11px] text-th-ink" />' +
            '<input type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml,.png,.jpg,.jpeg,.webp,.svg" data-adm-upload-target="adc-' + k + '-ttd" data-adm-upload-prev="adm-prev-ttd-' + k + '" data-adm-upload-slot="ttd-' + k + '" class="adm-cert-upload w-full text-[10px] text-th-ink-muted file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-brand-mint/20 file:text-th-accent-ink file:font-bold" />' +
          '</div>' +
          '<div class="space-y-1.5 pt-1 border-t border-th-border/60">' +
            '<div class="flex items-center justify-between gap-2">' +
              '<label class="text-[11px] font-heading font-bold text-th-ink-muted">Stempel (Opsional)</label>' +
              '<button type="button" data-adm-clear-cert="stamp-' + k + '" class="px-2 py-0.5 rounded bg-red-500/15 hover:bg-red-500/25 text-red-700 dark:text-rose-200 text-[10px] font-bold">Hapus</button>' +
            '</div>' +
            '<input id="adc-' + k + '-stamp" type="text" value="' + U.escapeHtml(sg.stamp) + '" placeholder="Opsional — kosongkan jika tanpa stempel" class="w-full rounded-lg bg-th-surface-alt border border-th-border-strong px-2.5 py-1.5 text-[11px] text-th-ink" />' +
            '<input type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml,.png,.jpg,.jpeg,.webp,.svg" data-adm-upload-target="adc-' + k + '-stamp" data-adm-upload-prev="adm-prev-stamp-' + k + '" data-adm-upload-slot="stamp-' + k + '" class="adm-cert-upload w-full text-[10px] text-th-ink-muted file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:bg-th-surface-alt file:text-th-ink file:font-bold" />' +
          '</div>' +
        '</div>';
      }).join('');

      bodyHtml =
        '<form id="form-adm-cert" class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-5 sm:p-6 space-y-6">' +
          '<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-4 border-b border-th-border">' +
            '<div>' +
              '<h2 class="font-heading font-extrabold text-lg text-th-ink">Pengaturan Sertifikat KOMPAKBIMA (PDF &amp; Cetak Otomatis)</h2>' +
              '<p class="text-xs text-th-ink-muted mt-0.5">Golden Ticket tampil colorful; peserta reguler tampil soft. Stempel menumpuk 20% sisi kiri tanda tangan.</p>' +
            '</div>' +
            '<div class="flex flex-wrap gap-2">' +
              '<button id="btn-test-cert-golden" type="button" class="px-3.5 py-2 rounded-full bg-amber-400 hover:bg-amber-300 text-brand-darker font-heading font-extrabold text-xs">Uji PDF Golden Ticket</button>' +
              '<button id="btn-test-cert-regular" type="button" class="px-3.5 py-2 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Uji PDF Peserta</button>' +
              '<button id="btn-test-cert-print" type="button" class="px-3.5 py-2 rounded-full bg-violet-600 hover:bg-violet-700 text-white font-heading font-bold text-xs">Uji Cetak Otomatis</button>' +
            '</div>' +
          '</div>' +
          '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">' +
            '<div class="md:col-span-2 lg:col-span-4 flex flex-wrap items-center justify-between gap-4">' +
              '<label class="inline-flex items-center gap-2.5 text-xs font-heading font-bold text-th-ink cursor-pointer">' +
                '<input id="adc-enabled" type="checkbox" ' + (cert.certificateEnabled !== false ? 'checked' : '') + ' class="w-4 h-4 accent-emerald-500" />' +
                '<span>Aktifkan Unduh PDF &amp; Cetak Otomatis Sertifikat di Portal Peserta / Koordinator</span>' +
              '</label>' +
              '<div class="flex items-center gap-2">' +
                '<label for="adc-score-mode" class="text-xs font-heading font-bold text-th-ink-muted whitespace-nowrap">Tampilan Nilai Sertifikat:</label>' +
                '<select id="adc-score-mode" class="rounded-xl bg-th-surface-alt border border-th-border-strong px-3 py-1.5 text-xs font-semibold text-th-ink">' +
                  '<option value="detail"' + ((cert.scoreDisplayMode || 'detail') === 'detail' ? ' selected' : '') + '>Nilai Detail Mapel + Skor Akhir</option>' +
                  '<option value="total"' + (cert.scoreDisplayMode === 'total' ? ' selected' : '') + '>Skor Total / Akhir Saja</option>' +
                '</select>' +
              '</div>' +
            '</div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Judul Golden Ticket</label><input id="adc-golden-title" type="text" required value="' + U.escapeHtml(cert.goldenTitle || 'Sertifikat Golden Ticket') + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Judul Peserta Biasa</label><input id="adc-regular-title" type="text" required value="' + U.escapeHtml(cert.regularTitle || 'Sertifikat Peserta Kompak Bima') + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Template Nomor Sertifikat</label><input id="adc-number-tpl" type="text" required value="' + U.escapeHtml(cert.numberTemplate || '{NO}/KPB-31/MTsN6.TA/I/2027') + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2 text-xs font-mono text-th-ink" /><p class="text-[10px] text-th-ink-subtle mt-1">Placeholder: <code>{NO}</code>, <code>{KODE}</code>, <code>{RANK}</code>, <code>{TAHUN}</code></p></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Kota &amp; Tanggal</label><input id="adc-city-date" type="text" required value="' + U.escapeHtml(cert.cityDate || 'Tulungagung, 24 Januari 2027') + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2 text-xs text-th-ink" /></div>' +
          '</div>' +
          '<div class="rounded-xl bg-th-surface-alt/50 border border-th-border p-4 space-y-3">' +
            '<p class="text-xs font-heading font-extrabold uppercase tracking-wider text-th-accent-ink">4 Logo Header Sertifikat</p>' +
            '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">' + logosHtml + '</div>' +
          '</div>' +
          '<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">' + signersHtml + '</div>' +
          '<button type="submit" class="px-6 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs">Simpan Pengaturan Sertifikat</button>' +
        '</form>';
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

    var certPdfFiltered = document.getElementById('btn-cert-pdf-filtered');
    if (certPdfFiltered) {
      certPdfFiltered.addEventListener('click', async function () {
        var list = getFilteredParticipants();
        if (list.length === 0) return;
        try {
          await U.downloadCertificatePdf(
            list,
            (ov.settings && ov.settings.certificate) || {},
            'Sertifikat-KOMPAKBIMA-' + state.filter + '.pdf'
          );
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }

    var certPrintFiltered = document.getElementById('btn-cert-print-filtered');
    if (certPrintFiltered) {
      certPrintFiltered.addEventListener('click', async function () {
        var list = getFilteredParticipants();
        if (list.length === 0) return;
        try {
          await U.printCertificateAuto(list, (ov.settings && ov.settings.certificate) || {});
        } catch (err) {
          showAlert(err.message, true);
        }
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

    document.querySelectorAll('.btn-adm-cert-pdf').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        var p = ov.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        try {
          await U.downloadCertificatePdf([p], (ov.settings && ov.settings.certificate) || {});
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    });

    document.querySelectorAll('.btn-adm-cert-print').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        var id = btn.getAttribute('data-id');
        var p = ov.participants.find(function (x) { return x.id === id; });
        if (!p) return;
        try {
          await U.printCertificateAuto([p], (ov.settings && ov.settings.certificate) || {});
        } catch (err) {
          showAlert(err.message, true);
        }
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
        var sm = getDetailScoreMap(p);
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
        document.getElementById('ae-rank').value = p.peringkat || '';
        document.getElementById('ae-score').value = p.skorAkhir != null ? p.skorAkhir : '';
        document.getElementById('ae-cert-no').value = p.nomorSertifikat || '';
        document.getElementById('ae-golden').checked = Boolean(p.goldenTicket);
        document.getElementById('ae-score-bindo').value = sm.bindo !== '' ? sm.bindo : '';
        document.getElementById('ae-score-ipa').value = sm.ipa !== '' ? sm.ipa : '';
        document.getElementById('ae-score-mat').value = sm.mat !== '' ? sm.mat : '';
        document.getElementById('ae-score-agama').value = sm.agama !== '' ? sm.agama : '';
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

    var certForm = document.getElementById('form-adm-cert');
    if (certForm) {
      function collectCertFormPayload() {
        return {
          certificateEnabled: document.getElementById('adc-enabled').checked,
          scoreDisplayMode: document.getElementById('adc-score-mode').value,
          goldenTitle: document.getElementById('adc-golden-title').value.trim(),
          regularTitle: document.getElementById('adc-regular-title').value.trim(),
          numberTemplate: document.getElementById('adc-number-tpl').value.trim(),
          cityDate: document.getElementById('adc-city-date').value.trim(),
          kemenagLogoUrl: document.getElementById('adc-logo-kemenag').value.trim(),
          madrasahLogoUrl: document.getElementById('adc-logo-madrasah').value.trim(),
          miladLogoUrl: document.getElementById('adc-logo-milad').value.trim(),
          partnerLogoUrl: document.getElementById('adc-logo-partner').value.trim(),
          ketuaPanitia: {
            roleLabel: document.getElementById('adc-ketua-role').value.trim(),
            name: document.getElementById('adc-ketua-name').value.trim(),
            nip: document.getElementById('adc-ketua-nip').value.trim(),
            signatureUrl: document.getElementById('adc-ketua-ttd').value.trim(),
            stampUrl: document.getElementById('adc-ketua-stamp').value.trim()
          },
          kepalaMadrasah: {
            roleLabel: document.getElementById('adc-kepala-role').value.trim(),
            name: document.getElementById('adc-kepala-name').value.trim(),
            nip: document.getElementById('adc-kepala-nip').value.trim(),
            signatureUrl: document.getElementById('adc-kepala-ttd').value.trim(),
            stampUrl: document.getElementById('adc-kepala-stamp').value.trim()
          },
          rekanan: {
            roleLabel: document.getElementById('adc-rekanan-role').value.trim(),
            subLabel: document.getElementById('adc-rekanan-sub').value.trim(),
            name: document.getElementById('adc-rekanan-name').value.trim(),
            signatureUrl: document.getElementById('adc-rekanan-ttd').value.trim(),
            stampUrl: document.getElementById('adc-rekanan-stamp').value.trim()
          }
        };
      }

      document.querySelectorAll('.adm-cert-upload').forEach(function (inp) {
        inp.addEventListener('change', async function (e) {
          var file = e.target.files && e.target.files[0];
          if (!file) return;
          var targetId = inp.getAttribute('data-adm-upload-target');
          var prevId = inp.getAttribute('data-adm-upload-prev') || (targetId + '-prev');
          var slot = inp.getAttribute('data-adm-upload-slot') || 'cert-asset';
          try {
            var dataUrl = await readImageAsDataUrl(file);
            var upRes = await U.apiFetch('/api/kompakbima/admin/certificate/upload-image', {
              method: 'POST',
              body: JSON.stringify({ dataUrl: dataUrl, slot: slot })
            });
            var textInp = document.getElementById(targetId);
            var prevImg = document.getElementById(prevId);
            if (textInp) textInp.value = upRes.url;
            if (prevImg) { prevImg.src = resolveMediaSrc(upRes.url); prevImg.classList.remove('hidden'); }
            showAlert('Gambar sertifikat berhasil diunggah. Klik Simpan Pengaturan Sertifikat untuk menerapkan permanen.', false);
          } catch (err) {
            showAlert(err.message, true);
          } finally {
            e.target.value = '';
          }
        });
      });

      document.querySelectorAll('[data-adm-clear-cert]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var parts = (btn.getAttribute('data-adm-clear-cert') || '').split('-');
          var kind = parts[0];
          var key = parts[1];
          var inp = document.getElementById('adc-' + key + '-' + kind);
          var prev = document.getElementById('adm-prev-' + kind + '-' + key);
          if (inp) inp.value = '';
          if (prev) { prev.src = ''; prev.classList.add('hidden'); }
        });
      });

      document.querySelectorAll('[data-adm-draw-ttd]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          openAdmSigModal(btn.getAttribute('data-adm-draw-ttd'));
        });
      });

      function buildSampleParticipant(isGolden) {
        var existing = (ov.participants || []).find(function (x) { return Boolean(x.goldenTicket) === Boolean(isGolden); });
        if (existing) return existing;
        return {
          registrationCode: 'KPB-2027-0001',
          nomorTes: '27-001',
          nama: isGolden ? 'AHMAD FAUZAN (CONTOH GOLDEN TICKET)' : 'SITI AISYAH (CONTOH PESERTA)',
          asalSekolah: 'MI DARUL HUDA TULUNGAGUNG',
          peringkat: isGolden ? 3 : 215,
          skorAkhir: isGolden ? 95.5 : 78.25,
          goldenTicket: isGolden,
          nomorSertifikat: '',
          nilaiDetail: [
            { mapel: 'Bahasa Indonesia', nilai: isGolden ? 96 : 80 },
            { mapel: 'IPA', nilai: isGolden ? 94 : 76 },
            { mapel: 'Matematika', nilai: isGolden ? 97 : 75 },
            { mapel: 'Pendidikan Agama', nilai: isGolden ? 95 : 82 }
          ]
        };
      }

      document.getElementById('btn-test-cert-golden').addEventListener('click', async function () {
        try {
          await U.downloadCertificatePdf([buildSampleParticipant(true)], collectCertFormPayload(), 'Uji-Sertifikat-Golden-Ticket.pdf');
        } catch (err) { showAlert(err.message, true); }
      });
      document.getElementById('btn-test-cert-regular').addEventListener('click', async function () {
        try {
          await U.downloadCertificatePdf([buildSampleParticipant(false)], collectCertFormPayload(), 'Uji-Sertifikat-Peserta.pdf');
        } catch (err) { showAlert(err.message, true); }
      });
      document.getElementById('btn-test-cert-print').addEventListener('click', async function () {
        try {
          await U.printCertificateAuto([buildSampleParticipant(true)], collectCertFormPayload());
        } catch (err) { showAlert(err.message, true); }
      });

      certForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        try {
          await U.apiFetch('/api/kompakbima/admin/settings', {
            method: 'PATCH',
            body: JSON.stringify({ certificate: collectCertFormPayload() })
          });
          showAlert('Pengaturan sertifikat KOMPAKBIMA berhasil disimpan.', false);
          await loadOverview();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }
  }

  // Canvas TTD Langsung Modal (Panitia)
  var admSigModal = document.getElementById('adm-sig-modal');
  var admSigCanvas = document.getElementById('adm-sig-canvas');
  var admSigCtx = admSigCanvas ? admSigCanvas.getContext('2d') : null;
  var admSigDrawing = false;
  var admSigActiveKey = null;

  function openAdmSigModal(key) {
    admSigActiveKey = key;
    if (admSigCtx) admSigCtx.clearRect(0, 0, admSigCanvas.width, admSigCanvas.height);
    if (admSigModal) admSigModal.classList.remove('hidden');
  }

  if (admSigModal && admSigCanvas && admSigCtx) {
    function getAdmPos(ev) {
      var rect = admSigCanvas.getBoundingClientRect();
      var scaleX = admSigCanvas.width / rect.width;
      var scaleY = admSigCanvas.height / rect.height;
      var cx = ev.touches && ev.touches[0] ? ev.touches[0].clientX : ev.clientX;
      var cy = ev.touches && ev.touches[0] ? ev.touches[0].clientY : ev.clientY;
      return { x: (cx - rect.left) * scaleX, y: (cy - rect.top) * scaleY };
    }
    function startAdmDraw(ev) {
      ev.preventDefault();
      admSigDrawing = true;
      var pt = getAdmPos(ev);
      admSigCtx.beginPath();
      admSigCtx.moveTo(pt.x, pt.y);
    }
    function moveAdmDraw(ev) {
      if (!admSigDrawing) return;
      ev.preventDefault();
      var pt = getAdmPos(ev);
      admSigCtx.lineWidth = 3.2;
      admSigCtx.lineCap = 'round';
      admSigCtx.lineJoin = 'round';
      admSigCtx.strokeStyle = '#111827';
      admSigCtx.lineTo(pt.x, pt.y);
      admSigCtx.stroke();
    }
    function endAdmDraw() { admSigDrawing = false; }

    admSigCanvas.addEventListener('mousedown', startAdmDraw);
    admSigCanvas.addEventListener('mousemove', moveAdmDraw);
    window.addEventListener('mouseup', endAdmDraw);
    admSigCanvas.addEventListener('touchstart', startAdmDraw, { passive: false });
    admSigCanvas.addEventListener('touchmove', moveAdmDraw, { passive: false });
    window.addEventListener('touchend', endAdmDraw);

    document.getElementById('adm-sig-reset').addEventListener('click', function () {
      admSigCtx.clearRect(0, 0, admSigCanvas.width, admSigCanvas.height);
    });
    document.getElementById('adm-sig-close').addEventListener('click', function () {
      admSigModal.classList.add('hidden');
    });
    document.getElementById('adm-sig-apply').addEventListener('click', async function () {
      if (!admSigActiveKey) return;
      var dataUrl = admSigCanvas.toDataURL('image/png');
      var savedVal = dataUrl;
      try {
        var upRes = await U.apiFetch('/api/kompakbima/admin/certificate/upload-image', {
          method: 'POST',
          body: JSON.stringify({ dataUrl: dataUrl, slot: 'ttd-' + admSigActiveKey })
        });
        if (upRes && upRes.url) savedVal = upRes.url;
      } catch (e) {}
      var inp = document.getElementById('adc-' + admSigActiveKey + '-ttd');
      var prev = document.getElementById('adm-prev-ttd-' + admSigActiveKey);
      if (inp) inp.value = savedVal;
      if (prev) { prev.src = resolveMediaSrc(savedVal); prev.classList.remove('hidden'); }
      admSigModal.classList.add('hidden');
    });
  }

  function closeEditModal() { editModal.classList.add('hidden'); }
  document.getElementById('btn-close-admin-edit').addEventListener('click', closeEditModal);
  document.getElementById('btn-cancel-admin-edit').addEventListener('click', closeEditModal);

  document.getElementById('form-admin-edit').addEventListener('submit', async function (e) {
    e.preventDefault();
    var id = document.getElementById('ae-id').value;
    var rankVal = document.getElementById('ae-rank').value.trim();
    var scoreVal = document.getElementById('ae-score').value.trim();
    var nilaiDetail = [];
    var vBindo = document.getElementById('ae-score-bindo').value.trim();
    var vIpa = document.getElementById('ae-score-ipa').value.trim();
    var vMat = document.getElementById('ae-score-mat').value.trim();
    var vAgama = document.getElementById('ae-score-agama').value.trim();
    if (vBindo !== '') nilaiDetail.push({ mapel: 'Bahasa Indonesia', nilai: Number(vBindo) });
    if (vIpa !== '') nilaiDetail.push({ mapel: 'IPA', nilai: Number(vIpa) });
    if (vMat !== '') nilaiDetail.push({ mapel: 'Matematika', nilai: Number(vMat) });
    if (vAgama !== '') nilaiDetail.push({ mapel: 'Pendidikan Agama', nilai: Number(vAgama) });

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
          peringkat: rankVal !== '' ? Number(rankVal) : 0,
          skorAkhir: scoreVal !== '' ? Number(scoreVal) : null,
          goldenTicket: document.getElementById('ae-golden').checked,
          nomorSertifikat: document.getElementById('ae-cert-no').value.trim(),
          nilaiDetail: nilaiDetail,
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
