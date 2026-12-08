<?php
declare(strict_types=1);

$loadKompakbimaLibs = true;
require __DIR__ . '/../layouts/top.php';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-th-ink-muted hover:text-th-accent-ink transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Portal KOMPAKBIMA
    </a>
    <button id="btn-peserta-logout" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-th-surface hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs transition-colors">
      Keluar Akun
    </button>
  </div>

  <div id="peserta-alert" class="hidden mb-5 rounded-xl px-4 py-3 text-sm"></div>

  <div id="peserta-root" class="space-y-6">
    <div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-8 text-center text-sm text-th-ink-muted">
      Memuat data akun peserta...
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var U = window.KompakbimaUtils;
  var root = document.getElementById('peserta-root');
  var alertBox = document.getElementById('peserta-alert');

  var state = {
    participant: null,
    settings: null,
    examSettings: null,
    editing: false
  };

  function showAlert(msg, isError) {
    alertBox.textContent = msg;
    alertBox.className = 'mb-5 rounded-xl px-4 py-3 text-sm border ' + (isError
      ? 'bg-red-50 dark:bg-rose-500/15 border-red-200 dark:border-rose-400/40 text-red-700 dark:text-rose-200'
      : 'bg-brand-mint/15 border-brand-mint/40 text-th-accent-ink');
    alertBox.classList.remove('hidden');
  }

  function isSafeHttpUrl(url) {
    if (!url || typeof url !== 'string') return false;
    try {
      var parsed = new URL(url);
      return parsed.protocol === 'https:' || parsed.protocol === 'http:';
    } catch (e) {
      return false;
    }
  }

  function render() {
    var p = state.participant;
    if (!p) return;

    var verifJadwal = (state.settings && state.settings.verificationPeriodLabel) || '19–21 Jan';
    var testJadwal = (state.settings && state.settings.testDateLabel) || '24 Januari 2027';

    var needsReprint = p.dataRevision > p.pdfDownloadedRevision;
    var payLabel = p.paymentStatus === 'lunas'
      ? '<span class="text-th-accent-ink font-bold">Lunas Terverifikasi</span>'
      : (p.hasPaymentProof
          ? '<span class="text-amber-700 dark:text-amber-300 font-bold">Menunggu Verifikasi Panitia</span>'
          : '<span class="text-red-600 dark:text-rose-300 font-bold">Belum Unggah Bukti Bayar</span>');

    var verifLabel = p.verificationStatus === 'terverifikasi'
      ? '<span class="text-th-accent-ink font-bold">Terverifikasi Panitia</span>'
      : (p.verificationStatus === 'perbaikan'
          ? '<span class="text-red-600 dark:text-rose-300 font-bold">Perlu Perbaikan Data</span>'
          : '<span class="text-amber-700 dark:text-amber-300 font-bold">Menunggu Jadwal Verifikasi (' + U.escapeHtml(verifJadwal) + ')</span>');

    var certCfg = (state.settings && state.settings.certificate) || {};
    var certEnabled = certCfg.certificateEnabled !== false;
    var hasResults = Boolean(
      p.peringkat ||
      p.goldenTicket ||
      p.skorAkhir != null ||
      (Array.isArray(p.nilaiDetail) && p.nilaiDetail.length > 0) ||
      p.nomorSertifikat
    );

    var resultHtml = '';
    if (hasResults) {
      var certTitle = p.goldenTicket
        ? (certCfg.goldenTitle || 'Sertifikat Golden Ticket')
        : (certCfg.regularTitle || 'Sertifikat Peserta Kompak Bima');
      var certNumber = U.resolveCertificateNumber(p, certCfg);

      var detailHtml = '';
      if (Array.isArray(p.nilaiDetail) && p.nilaiDetail.length > 0) {
        detailHtml =
          '<div class="mt-4 pt-4 border-t border-th-border/70">' +
            '<p class="text-[11px] font-heading font-bold uppercase tracking-wider text-th-ink-muted mb-2.5">Rincian Nilai Mata Pelajaran</p>' +
            '<div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">' +
              p.nilaiDetail.map(function (d) {
                return '<div class="rounded-xl bg-th-surface border border-th-border px-3 py-2">' +
                  '<p class="text-[11px] text-th-ink-muted truncate">' + U.escapeHtml(d.mapel) + '</p>' +
                  '<p class="font-heading font-black text-base text-th-ink">' + U.escapeHtml(d.nilai != null ? d.nilai : '-') + '</p>' +
                '</div>';
              }).join('') +
            '</div>' +
          '</div>';
      }

      var certBtnsHtml = '';
      if (certEnabled) {
        certBtnsHtml =
          '<div class="mt-4 pt-4 border-t border-th-border/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
            '<div>' +
              '<p class="text-xs font-heading font-extrabold text-th-ink">' + U.escapeHtml(certTitle) + '</p>' +
              '<p class="text-[11px] font-mono text-th-ink-muted mt-0.5">No. Sertifikat: <strong class="text-th-ink">' + U.escapeHtml(certNumber) + '</strong></p>' +
            '</div>' +
            '<div class="flex flex-wrap gap-2">' +
              '<button id="btn-dl-cert" type="button" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full ' + (p.goldenTicket ? 'bg-amber-400 hover:bg-amber-300 text-brand-darker' : 'bg-brand-mint hover:bg-brand-mintHover text-brand-darker') + ' font-heading font-extrabold text-xs transition-colors">Unduh Sertifikat (PDF)</button>' +
              '<button id="btn-print-cert" type="button" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-th-surface hover:bg-th-hover border border-th-border-strong text-th-ink font-heading font-bold text-xs transition-colors">Cetak Otomatis</button>' +
            '</div>' +
          '</div>';
      }

      resultHtml =
        '<div class="rounded-2xl p-6 border ' + (p.goldenTicket ? 'bg-amber-50 dark:bg-amber-500/15 border-amber-300 dark:border-amber-400/50' : 'bg-th-surface/90 dark:bg-th-surface/70 border-th-border') + '">' +
          '<p class="text-xs font-heading font-bold uppercase tracking-wider ' + (p.goldenTicket ? 'text-amber-700 dark:text-amber-300' : 'text-th-accent-ink') + ' mb-2">Pengumuman Hasil Kompetisi &amp; Sertifikat KOMPAKBIMA</p>' +
          '<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">' +
            '<div><p class="text-xs text-th-ink-muted">Peringkat Akhir</p><p class="font-heading font-black text-2xl text-th-ink">#' + U.escapeHtml(p.peringkat || '-') + '</p></div>' +
            '<div><p class="text-xs text-th-ink-muted">Skor Akhir</p><p class="font-heading font-black text-2xl text-th-ink">' + U.escapeHtml(p.skorAkhir != null ? p.skorAkhir : '-') + '</p></div>' +
            '<div>' +
              (p.goldenTicket
                ? '<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-400 text-brand-darker font-heading font-black text-xs">SELAMAT! PERAIH GOLDEN TICKET (KUOTA 50%)</span>'
                : '<span class="inline-flex items-center px-4 py-2 rounded-full bg-th-surface-alt border border-th-border text-th-ink/80 font-heading font-bold text-xs">Peserta KOMPAKBIMA 2027</span>') +
            '</div>' +
          '</div>' +
          (p.goldenTicket
            ? '<p class="mt-3 text-xs text-amber-800 dark:text-amber-200 font-medium">Dinyatakan <strong>LOLOS TES TULIS</strong> SPMB MTsN 6 Tulungagung Tahun Ajaran 2027/2028 sehingga hanya mengikuti Tes Baca Al Quran (Golden Ticket tidak dapat dipindahtangankan).</p>'
            : '') +
          detailHtml +
          certBtnsHtml +
        '</div>';
    } else {
      resultHtml =
        '<div class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/60 border border-th-border p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
          '<div>' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink">Hasil Tes, Sertifikat &amp; Status Golden Ticket</p>' +
            '<p class="text-sm text-th-ink-muted mt-1">Peringkat, rincian nilai, sertifikat resmi, dan kelulusan <strong class="text-th-ink">Golden Ticket (Kuota 50% Pendaftar)</strong> akan tersedia di panel ini setelah penilaian selesai.</p>' +
          '</div>' +
          '<span class="px-4 py-1.5 rounded-full bg-th-surface-alt border border-th-border text-xs font-heading font-semibold text-th-ink/80 shrink-0">Menunggu Hasil Tes</span>' +
        '</div>';
    }

    var examHtml = '';
    var examEnabled = state.examSettings && state.examSettings.examLinkEnabled && isSafeHttpUrl(state.examSettings.examLink);
    if (examEnabled) {
      examHtml =
        '<div class="rounded-2xl bg-brand-mint/15 border border-brand-mint/40 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">' +
          '<div>' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink">Akses Link Ujian KOMPAKBIMA</p>' +
            '<p class="text-sm text-th-ink mt-1">Link ujian sudah dibuka oleh panitia. Pastikan Nomor Tes serta Username &amp; Password Tes sudah dicatat.</p>' +
          '</div>' +
          '<a href="' + U.escapeHtml(state.examSettings.examLink) + '" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs shrink-0 transition-colors">Buka Halaman Ujian</a>' +
        '</div>';
    } else {
      examHtml =
        '<div class="rounded-2xl bg-th-surface/80 dark:bg-th-surface/50 border border-th-border p-5 text-sm text-th-ink-muted">' +
          '<p class="font-heading font-bold text-th-ink text-xs uppercase tracking-wider mb-1">Akses Link Ujian (' + U.escapeHtml(testJadwal) + ')</p>' +
          '<p>Link ujian akan aktif otomatis di sini pada hari pelaksanaan tes sesuai jadwal panitia.</p>' +
        '</div>';
    }

    var proofPreview = '';
    if (p.hasPaymentProof && p.paymentProofDataUrl) {
      if (p.paymentProofDataUrl.indexOf('data:image/') === 0) {
        proofPreview = '<img src="' + U.escapeHtml(p.paymentProofDataUrl) + '" alt="Bukti pembayaran" class="mt-3 max-h-56 rounded-xl border border-th-border-strong object-contain bg-th-surface-alt" />';
      } else {
        proofPreview = '<p class="mt-3 text-xs text-th-accent-ink">File PDF terlampir: ' + U.escapeHtml(p.paymentProofFileName || 'bukti.pdf') + '</p>';
      }
    }

    var biodataSection = '';
    if (state.editing) {
      biodataSection =
        '<form id="form-edit-biodata" class="space-y-4">' +
          '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Nama Lengkap *</label><input id="ep-nama" type="text" required value="' + U.escapeHtml(p.nama) + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Asal Sekolah *</label><input id="ep-sekolah" type="text" required value="' + U.escapeHtml(p.asalSekolah) + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tempat Lahir *</label><input id="ep-tempat" type="text" required value="' + U.escapeHtml(p.tempatLahir) + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Tanggal Lahir *</label><input id="ep-tanggal" type="date" required value="' + U.escapeHtml(p.tanggalLahir) + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Ortu / Guru PJ *</label><input id="ep-pj" type="text" required value="' + U.escapeHtml(p.namaPenanggungJawab) + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">No. HP PJ *</label><input id="ep-hp" type="tel" required value="' + U.escapeHtml(p.noHpPenanggungJawab) + '" class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink" /></div>' +
          '</div>' +
          '<div><label class="block text-xs font-heading font-bold text-th-ink-muted mb-1">Alamat Lengkap *</label><textarea id="ep-alamat" rows="2" required class="w-full rounded-xl bg-th-surface-alt border border-th-border-strong px-3.5 py-2.5 text-sm text-th-ink">' + U.escapeHtml(p.alamat) + '</textarea></div>' +
          '<div class="flex gap-3">' +
            '<button type="submit" class="px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs">Simpan Perubahan Biodata</button>' +
            '<button id="btn-cancel-edit" type="button" class="px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Batal</button>' +
          '</div>' +
        '</form>';
    } else {
      biodataSection =
        '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">' +
          '<div><p class="text-xs text-th-ink-muted">Nama Lengkap</p><p class="font-semibold text-th-ink">' + U.escapeHtml(p.nama) + '</p></div>' +
          '<div><p class="text-xs text-th-ink-muted">Asal Sekolah</p><p class="font-semibold text-th-ink">' + U.escapeHtml(p.asalSekolah) + '</p></div>' +
          '<div><p class="text-xs text-th-ink-muted">Tempat, Tanggal Lahir</p><p class="font-semibold text-th-ink">' + U.escapeHtml(U.formatTtlDisplay(p.tempatLahir, p.tanggalLahir)) + '</p></div>' +
          '<div><p class="text-xs text-th-ink-muted">Alamat</p><p class="font-semibold text-th-ink">' + U.escapeHtml(p.alamat) + '</p></div>' +
          '<div><p class="text-xs text-th-ink-muted">Orang Tua / Guru PJ</p><p class="font-semibold text-th-ink">' + U.escapeHtml(p.namaPenanggungJawab) + '</p></div>' +
          '<div><p class="text-xs text-th-ink-muted">No. HP PJ</p><p class="font-semibold text-th-ink">' + U.escapeHtml(p.noHpPenanggungJawab) + '</p></div>' +
        '</div>';
    }

    root.innerHTML =
      '<section class="rounded-2xl bg-th-surface/90 dark:bg-th-surface/80 border border-th-border shadow-sm dark:shadow-none p-6 sm:p-8">' +
        '<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">' +
          '<div class="flex-1 min-w-0">' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-th-accent-ink">' +
              (p.registrationType === 'kolektif' ? 'Peserta Kolektif Sekolah' : 'Peserta Jalur Mandiri') +
            '</p>' +
            '<h1 class="font-heading font-black text-2xl sm:text-3xl text-th-ink mt-1 break-words">' + U.escapeHtml(p.nama) + '</h1>' +
            '<div class="flex flex-wrap gap-x-5 gap-y-1 mt-2 text-xs text-th-ink-muted">' +
              '<span>No. Daftar: <strong class="text-th-ink">' + U.escapeHtml(p.registrationCode) + '</strong></span>' +
              '<span>Username: <strong class="text-th-accent-ink">' + U.escapeHtml(p.portalUsername) + '</strong></span>' +
              '<span>Password: <strong class="text-th-accent-ink">' + U.escapeHtml(p.portalPassword || '(Hubungi Panitia jika lupa)') + '</strong></span>' +
            '</div>' +
          '</div>' +
          '<div class="flex flex-wrap gap-2.5 w-full lg:w-auto lg:justify-end shrink-0">' +
            '<button id="btn-download-proof" type="button" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs transition-colors">Unduh Bukti Pendaftaran (PDF)</button>' +
            '<button id="btn-download-testcard" type="button" ' + (!p.hasPaymentProof ? 'disabled' : '') + ' class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-extrabold text-xs transition-colors">Unduh Kartu &amp; Nomor Tes</button>' +
          '</div>' +
        '</div>' +

        '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-6 pt-6 border-t border-th-border text-xs">' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted mb-1">Status Pembayaran</p>' + payLabel + '</div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted mb-1">Verifikasi Data</p>' + verifLabel + (p.verificationNote ? '<p class="text-[11px] text-red-600 dark:text-rose-200 mt-1">Catatan: ' + U.escapeHtml(p.verificationNote) + '</p>' : '') + '</div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted mb-1">Nomor Tes CBT</p><p class="font-bold text-th-ink">' + U.escapeHtml(p.nomorTes || (p.hasPaymentProof ? 'Menunggu Rilis Panitia' : 'Unggah Bukti Bayar Dulu')) + '</p></div>' +
          '<div class="rounded-xl bg-th-surface-alt/70 border border-th-border p-3.5"><p class="text-th-ink-muted mb-1">Kredensial Tes</p><p class="font-semibold text-th-ink">' + (p.testUsername ? U.escapeHtml(p.testUsername + ' / ' + (p.testPassword || '-')) : 'Menunggu Rilis Panitia') + '</p></div>' +
        '</div>' +
      '</section>' +

      (needsReprint
        ? '<div class="rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-300 dark:border-amber-400/40 px-5 py-4 text-sm text-amber-900 dark:text-amber-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
            '<span>Biodata Anda telah diubah (<strong>Revisi #' + p.dataRevision + '</strong>). Silakan cetak ulang <strong>Bukti Pendaftaran PDF</strong> agar data sesuai saat verifikasi (' + U.escapeHtml(verifJadwal) + ').</span>' +
            '<button id="btn-reprint-alert" type="button" class="px-4 py-2 rounded-full bg-amber-400 text-brand-darker font-heading font-bold text-xs shrink-0">Cetak Ulang PDF</button>' +
          '</div>'
        : '') +

      '<div class="rounded-xl bg-th-surface-alt/80 border border-th-border px-5 py-3.5 text-xs text-th-ink-muted">' +
        'Catatan Penting: <strong class="text-th-ink">Jangan sampai kehilangan Bukti Pendaftaran</strong> dan cetak (print) untuk dibawa bersama uang pendaftaran saat Verifikasi Data (' + U.escapeHtml(verifJadwal) + ').' +
      '</div>' +

      resultHtml +
      examHtml +

      '<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">' +
        '<section class="lg:col-span-7 rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6">' +
          '<div class="flex items-center justify-between gap-3 mb-4">' +
            '<h2 class="font-heading font-extrabold text-base text-th-ink">Biodata Peserta (Revisi #' + p.dataRevision + ')</h2>' +
            (!state.editing ? '<button id="btn-start-edit" type="button" class="px-4 py-1.5 rounded-full bg-th-surface-alt hover:bg-th-hover border border-th-border text-th-ink font-heading font-bold text-xs">Ubah Biodata</button>' : '') +
          '</div>' +
          biodataSection +
        '</section>' +

        '<section class="lg:col-span-5 rounded-2xl bg-th-surface/90 dark:bg-th-surface/70 border border-th-border p-6">' +
          '<h2 class="font-heading font-extrabold text-base text-th-ink mb-1">Bukti Pembayaran (Rp 30.000)</h2>' +
          '<p class="text-xs text-th-ink-muted mb-4">Nomor Tes baru dapat diunduh setelah bukti pembayaran diunggah.</p>' +
          '<input id="input-upload-proof" type="file" accept="image/jpeg,image/png,application/pdf" class="block w-full text-xs text-th-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-mint file:text-brand-darker hover:file:bg-brand-mintHover cursor-pointer" />' +
          proofPreview +
        '</section>' +
      '</div>';

    document.getElementById('btn-download-proof').addEventListener('click', handleDownloadProof);
    var reprintBtn = document.getElementById('btn-reprint-alert');
    if (reprintBtn) reprintBtn.addEventListener('click', handleDownloadProof);

    document.getElementById('btn-download-testcard').addEventListener('click', async function () {
      try {
        await U.downloadTestCardPdf([p], 'Kartu-Tes-' + p.registrationCode + '.pdf');
      } catch (err) {
        showAlert(err.message, true);
      }
    });

    var dlCertBtn = document.getElementById('btn-dl-cert');
    if (dlCertBtn) {
      dlCertBtn.addEventListener('click', async function () {
        var origText = dlCertBtn.textContent;
        dlCertBtn.disabled = true;
        dlCertBtn.textContent = 'Menyiapkan PDF...';
        try {
          await U.downloadCertificatePdf([p], certCfg);
        } catch (err) {
          showAlert(err.message, true);
        } finally {
          dlCertBtn.disabled = false;
          dlCertBtn.textContent = origText;
        }
      });
    }

    var printCertBtn = document.getElementById('btn-print-cert');
    if (printCertBtn) {
      printCertBtn.addEventListener('click', async function () {
        var origText = printCertBtn.textContent;
        printCertBtn.disabled = true;
        printCertBtn.textContent = 'Menyiapkan Cetak...';
        try {
          await U.printCertificateAuto([p], certCfg);
        } catch (err) {
          showAlert(err.message, true);
        } finally {
          printCertBtn.disabled = false;
          printCertBtn.textContent = origText;
        }
      });
    }

    var startEditBtn = document.getElementById('btn-start-edit');
    if (startEditBtn) {
      startEditBtn.addEventListener('click', function () {
        state.editing = true;
        render();
      });
    }

    var cancelEditBtn = document.getElementById('btn-cancel-edit');
    if (cancelEditBtn) {
      cancelEditBtn.addEventListener('click', function () {
        state.editing = false;
        render();
      });
    }

    var editForm = document.getElementById('form-edit-biodata');
    if (editForm) {
      editForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        try {
          var res = await U.apiFetch('/api/kompakbima/peserta/me', {
            method: 'PATCH',
            body: JSON.stringify({
              nama: document.getElementById('ep-nama').value.trim(),
              asalSekolah: document.getElementById('ep-sekolah').value.trim(),
              tempatLahir: document.getElementById('ep-tempat').value.trim(),
              tanggalLahir: document.getElementById('ep-tanggal').value,
              alamat: document.getElementById('ep-alamat').value.trim(),
              namaPenanggungJawab: document.getElementById('ep-pj').value.trim(),
              noHpPenanggungJawab: document.getElementById('ep-hp').value.trim()
            })
          });
          state.participant = res.participant;
          state.editing = false;
          showAlert('Biodata berhasil diperbarui. Jangan lupa unduh ulang Bukti Pendaftaran PDF.', false);
          render();
        } catch (err) {
          showAlert(err.message, true);
        }
      });
    }

    document.getElementById('input-upload-proof').addEventListener('change', async function (e) {
      var file = e.target.files && e.target.files[0];
      if (!file) return;
      try {
        var proof = await U.readPaymentProofFile(file);
        var res = await U.apiFetch('/api/kompakbima/peserta/me/payment', {
          method: 'POST',
          body: JSON.stringify({ paymentProof: proof })
        });
        state.participant = res.participant;
        showAlert('Bukti pembayaran berhasil diunggah! Kartu & Nomor Tes sekarang dapat diunduh.', false);
        render();
      } catch (err) {
        showAlert(err.message, true);
      }
    });
  }

  async function handleDownloadProof() {
    var p = state.participant;
    if (!p) return;
    await U.downloadRegistrationProofPdf(
      [{ participant: p, initialPassword: p.portalPassword || null }],
      'Bukti-Pendaftaran-' + p.registrationCode + '.pdf'
    );
    try {
      var res = await U.apiFetch('/api/kompakbima/peserta/me/pdf-downloaded', { method: 'POST' });
      state.participant = res.participant;
      render();
    } catch (e) {}
  }

  document.getElementById('btn-peserta-logout').addEventListener('click', async function () {
    await U.apiFetch('/api/kompakbima/logout', { method: 'POST' });
    window.location.href = U.appUrl('/kompakbima');
  });

  (async function loadData() {
    try {
      var data = await U.apiFetch('/api/kompakbima/peserta/me');
      state.participant = data.participant;
      state.settings = data.settings;
      state.examSettings = data.examSettings;
      render();
    } catch (err) {
      window.location.href = U.appUrl('/kompakbima');
    }
  })();
});
</script>

<?php require __DIR__ . '/../layouts/bottom.php'; ?>
