<?php
declare(strict_types=1);

$pageTitle = 'Dashboard Peserta KOMPAKBIMA — MILAD Ke-31 MTsN 6 Tulungagung';
$pageDescription = 'Lengkapi biodata, unggah bukti pembayaran Rp 25.000, cetak bukti pendaftaran, unduh Nomor Tes, dan pantau hasil Golden Ticket 200 besar.';
$loadKompakbimaLibs = true;

require __DIR__ . '/../../templates/layout_top.php';
?>

<div class="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="<?= e(app_url('/kompakbima')) ?>" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-brand-lavender hover:text-brand-mint transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Portal KOMPAKBIMA
    </a>
    <button id="btn-peserta-logout" type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs transition-colors">
      Keluar Akun
    </button>
  </div>

  <div id="peserta-alert" class="hidden mb-5 rounded-xl px-4 py-3 text-sm"></div>

  <div id="peserta-root" class="space-y-6">
    <div class="rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-8 text-center text-sm text-brand-lavender">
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
      ? 'bg-rose-500/15 border-rose-400/40 text-rose-200'
      : 'bg-brand-mint/15 border-brand-mint/40 text-brand-mint');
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

    var needsReprint = p.dataRevision > p.pdfDownloadedRevision;
    var payLabel = p.paymentStatus === 'lunas'
      ? '<span class="text-brand-mint font-bold">Lunas Terverifikasi</span>'
      : (p.hasPaymentProof
          ? '<span class="text-amber-300 font-bold">Menunggu Verifikasi Panitia</span>'
          : '<span class="text-rose-300 font-bold">Belum Unggah Bukti Bayar</span>');

    var verifLabel = p.verificationStatus === 'terverifikasi'
      ? '<span class="text-brand-mint font-bold">Terverifikasi Panitia</span>'
      : (p.verificationStatus === 'perbaikan'
          ? '<span class="text-rose-300 font-bold">Perlu Perbaikan Data</span>'
          : '<span class="text-amber-300 font-bold">Menunggu Jadwal Verifikasi (19–21 Jan)</span>');

    var resultHtml = '';
    if (p.peringkat || p.goldenTicket) {
      resultHtml =
        '<div class="rounded-2xl p-6 border ' + (p.goldenTicket ? 'bg-amber-500/15 border-amber-400/50' : 'bg-brand-surface/70 border-white/10') + '">' +
          '<p class="text-xs font-heading font-bold uppercase tracking-wider ' + (p.goldenTicket ? 'text-amber-300' : 'text-brand-mint') + ' mb-2">Pengumuman Hasil Kompetisi &amp; Golden Ticket 200 Besar</p>' +
          '<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">' +
            '<div><p class="text-xs text-brand-lavender">Peringkat Akhir</p><p class="font-heading font-black text-2xl text-white">#' + U.escapeHtml(p.peringkat || '-') + '</p></div>' +
            '<div><p class="text-xs text-brand-lavender">Skor Akhir</p><p class="font-heading font-black text-2xl text-white">' + U.escapeHtml(p.skorAkhir != null ? p.skorAkhir : '-') + '</p></div>' +
            '<div>' +
              (p.goldenTicket
                ? '<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-400 text-brand-darker font-heading font-black text-xs">SELAMAT! PERAIH GOLDEN TICKET (200 BESAR)</span>'
                : '<span class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 text-white/80 font-heading font-bold text-xs">Belum Masuk Peringkat 200 Besar</span>') +
            '</div>' +
          '</div>' +
        '</div>';
    } else {
      resultHtml =
        '<div class="rounded-2xl bg-brand-surface/60 border border-white/[0.08] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
          '<div>' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-mint">Hasil Tes &amp; Status Golden Ticket</p>' +
            '<p class="text-sm text-brand-lavender mt-1">Peringkat dan kelulusan <strong class="text-white">Golden Ticket 200 Besar</strong> akan diumumkan langsung di panel ini setelah penilaian selesai.</p>' +
          '</div>' +
          '<span class="px-4 py-1.5 rounded-full bg-white/10 text-xs font-heading font-semibold text-white/80 shrink-0">Menunggu Hasil Tes</span>' +
        '</div>';
    }

    var examHtml = '';
    var examEnabled = state.examSettings && state.examSettings.examLinkEnabled && isSafeHttpUrl(state.examSettings.examLink);
    if (examEnabled) {
      examHtml =
        '<div class="rounded-2xl bg-brand-mint/15 border border-brand-mint/40 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">' +
          '<div>' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-mint">Akses Link Ujian KOMPAKBIMA</p>' +
            '<p class="text-sm text-white mt-1">Link ujian sudah dibuka oleh panitia. Pastikan Nomor Tes serta Username &amp; Password Tes sudah dicatat.</p>' +
          '</div>' +
          '<a href="' + U.escapeHtml(state.examSettings.examLink) + '" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs shrink-0 transition-colors">Buka Halaman Ujian</a>' +
        '</div>';
    } else {
      examHtml =
        '<div class="rounded-2xl bg-brand-surface/50 border border-white/[0.08] p-5 text-sm text-brand-lavender">' +
          '<p class="font-heading font-bold text-white text-xs uppercase tracking-wider mb-1">Akses Link Ujian (24 Januari 2027)</p>' +
          '<p>Link ujian akan aktif otomatis di sini pada hari pelaksanaan tes sesuai jadwal panitia.</p>' +
        '</div>';
    }

    var proofPreview = '';
    if (p.hasPaymentProof && p.paymentProofDataUrl) {
      if (p.paymentProofDataUrl.indexOf('data:image/') === 0) {
        proofPreview = '<img src="' + U.escapeHtml(p.paymentProofDataUrl) + '" alt="Bukti pembayaran" class="mt-3 max-h-56 rounded-xl border border-white/15 object-contain bg-black/30" />';
      } else {
        proofPreview = '<p class="mt-3 text-xs text-brand-mint">File PDF terlampir: ' + U.escapeHtml(p.paymentProofFileName || 'bukti.pdf') + '</p>';
      }
    }

    var biodataSection = '';
    if (state.editing) {
      biodataSection =
        '<form id="form-edit-biodata" class="space-y-4">' +
          '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">' +
            '<div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Nama Lengkap *</label><input id="ep-nama" type="text" required value="' + U.escapeHtml(p.nama) + '" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Asal Sekolah *</label><input id="ep-sekolah" type="text" required value="' + U.escapeHtml(p.asalSekolah) + '" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Tempat Lahir *</label><input id="ep-tempat" type="text" required value="' + U.escapeHtml(p.tempatLahir) + '" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Tanggal Lahir *</label><input id="ep-tanggal" type="date" required value="' + U.escapeHtml(p.tanggalLahir) + '" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Ortu / Guru PJ *</label><input id="ep-pj" type="text" required value="' + U.escapeHtml(p.namaPenanggungJawab) + '" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>' +
            '<div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">No. HP PJ *</label><input id="ep-hp" type="tel" required value="' + U.escapeHtml(p.noHpPenanggungJawab) + '" class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white" /></div>' +
          '</div>' +
          '<div><label class="block text-xs font-heading font-bold text-brand-lavender mb-1">Alamat Lengkap *</label><textarea id="ep-alamat" rows="2" required class="w-full rounded-xl bg-brand-darker border border-white/15 px-3.5 py-2.5 text-sm text-white">' + U.escapeHtml(p.alamat) + '</textarea></div>' +
          '<div class="flex gap-3">' +
            '<button type="submit" class="px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs">Simpan Perubahan Biodata</button>' +
            '<button id="btn-cancel-edit" type="button" class="px-5 py-2.5 rounded-full bg-white/10 text-white font-heading font-bold text-xs">Batal</button>' +
          '</div>' +
        '</form>';
    } else {
      biodataSection =
        '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">' +
          '<div><p class="text-xs text-brand-lavender">Nama Lengkap</p><p class="font-semibold text-white">' + U.escapeHtml(p.nama) + '</p></div>' +
          '<div><p class="text-xs text-brand-lavender">Asal Sekolah</p><p class="font-semibold text-white">' + U.escapeHtml(p.asalSekolah) + '</p></div>' +
          '<div><p class="text-xs text-brand-lavender">Tempat, Tanggal Lahir</p><p class="font-semibold text-white">' + U.escapeHtml(U.formatTtlDisplay(p.tempatLahir, p.tanggalLahir)) + '</p></div>' +
          '<div><p class="text-xs text-brand-lavender">Alamat</p><p class="font-semibold text-white">' + U.escapeHtml(p.alamat) + '</p></div>' +
          '<div><p class="text-xs text-brand-lavender">Orang Tua / Guru PJ</p><p class="font-semibold text-white">' + U.escapeHtml(p.namaPenanggungJawab) + '</p></div>' +
          '<div><p class="text-xs text-brand-lavender">No. HP PJ</p><p class="font-semibold text-white">' + U.escapeHtml(p.noHpPenanggungJawab) + '</p></div>' +
        '</div>';
    }

    root.innerHTML =
      // Header Kartu Akun
      '<section class="rounded-2xl bg-brand-surface/80 border border-white/[0.08] p-6 sm:p-8">' +
        '<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">' +
          '<div>' +
            '<p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-mint">' +
              (p.registrationType === 'kolektif' ? 'Peserta Kolektif Sekolah' : 'Peserta Jalur Mandiri') +
            '</p>' +
            '<h1 class="font-heading font-black text-2xl sm:text-3xl text-white mt-1">' + U.escapeHtml(p.nama) + '</h1>' +
            '<div class="flex flex-wrap gap-x-5 gap-y-1 mt-2 text-xs text-brand-lavender">' +
              '<span>No. Daftar: <strong class="text-white">' + U.escapeHtml(p.registrationCode) + '</strong></span>' +
              '<span>Username: <strong class="text-brand-mint">' + U.escapeHtml(p.portalUsername) + '</strong></span>' +
              '<span>Password: <strong class="text-brand-mint">' + U.escapeHtml(p.portalPassword || '(Hubungi Panitia jika lupa)') + '</strong></span>' +
            '</div>' +
          '</div>' +
          '<div class="flex flex-wrap gap-2.5">' +
            '<button id="btn-download-proof" type="button" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs transition-colors">Unduh Bukti Pendaftaran (PDF)</button>' +
            '<button id="btn-download-testcard" type="button" ' + (!p.hasPaymentProof ? 'disabled' : '') + ' class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-extrabold text-xs transition-colors">Unduh Kartu &amp; Nomor Tes</button>' +
          '</div>' +
        '</div>' +

        // 4-Column Status Strip
        '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-6 pt-6 border-t border-white/[0.08] text-xs">' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender mb-1">Status Pembayaran</p>' + payLabel + '</div>' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender mb-1">Verifikasi Data</p>' + verifLabel + (p.verificationNote ? '<p class="text-[11px] text-rose-200 mt-1">Catatan: ' + U.escapeHtml(p.verificationNote) + '</p>' : '') + '</div>' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender mb-1">Nomor Tes CBT</p><p class="font-bold text-white">' + U.escapeHtml(p.nomorTes || (p.hasPaymentProof ? 'Menunggu Rilis Panitia' : 'Unggah Bukti Bayar Dulu')) + '</p></div>' +
          '<div class="rounded-xl bg-brand-darker/60 border border-white/[0.06] p-3.5"><p class="text-brand-lavender mb-1">Kredensial Tes</p><p class="font-semibold text-white">' + (p.testUsername ? U.escapeHtml(p.testUsername + ' / ' + (p.testPassword || '-')) : 'Menunggu Rilis Panitia') + '</p></div>' +
        '</div>' +
      '</section>' +

      // Peringatan Cetak Ulang bila Revisi Data berubah
      (needsReprint
        ? '<div class="rounded-xl bg-amber-500/15 border border-amber-400/40 px-5 py-4 text-sm text-amber-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
            '<span>Biodata Anda telah diubah (<strong>Revisi #' + p.dataRevision + '</strong>). Silakan cetak ulang <strong>Bukti Pendaftaran PDF</strong> agar data sesuai saat verifikasi tanggal 19–21 Januari 2027.</span>' +
            '<button id="btn-reprint-alert" type="button" class="px-4 py-2 rounded-full bg-amber-400 text-brand-darker font-heading font-bold text-xs shrink-0">Cetak Ulang PDF</button>' +
          '</div>'
        : '') +

      // Peringatan Umum jangan hilang
      '<div class="rounded-xl bg-brand-darker/70 border border-white/[0.08] px-5 py-3.5 text-xs text-brand-lavender">' +
        'Catatan Penting: <strong class="text-white">Jangan sampai kehilangan Bukti Pendaftaran</strong> dan cetak (print) untuk dibawa saat Verifikasi Data tanggal 19 – 21 Januari 2027.' +
      '</div>' +

      resultHtml +
      examHtml +

      // Biodata & Upload Pembayaran
      '<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">' +
        '<section class="lg:col-span-7 rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-6">' +
          '<div class="flex items-center justify-between gap-3 mb-4">' +
            '<h2 class="font-heading font-extrabold text-base text-white">Biodata Peserta (Revisi #' + p.dataRevision + ')</h2>' +
            (!state.editing ? '<button id="btn-start-edit" type="button" class="px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-heading font-bold text-xs">Ubah Biodata</button>' : '') +
          '</div>' +
          biodataSection +
        '</section>' +

        '<section class="lg:col-span-5 rounded-2xl bg-brand-surface/70 border border-white/[0.08] p-6">' +
          '<h2 class="font-heading font-extrabold text-base text-white mb-1">Bukti Pembayaran (Rp 25.000)</h2>' +
          '<p class="text-xs text-brand-lavender mb-4">Nomor Tes baru dapat diunduh setelah bukti pembayaran diunggah.</p>' +
          '<input id="input-upload-proof" type="file" accept="image/jpeg,image/png,application/pdf" class="block w-full text-xs text-brand-lavender file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-mint file:text-brand-darker hover:file:bg-brand-mintHover cursor-pointer" />' +
          proofPreview +
        '</section>' +
      '</div>';

    // Bind events
    document.getElementById('btn-download-proof').addEventListener('click', handleDownloadProof);
    var reprintBtn = document.getElementById('btn-reprint-alert');
    if (reprintBtn) reprintBtn.addEventListener('click', handleDownloadProof);

    document.getElementById('btn-download-testcard').addEventListener('click', function () {
      try {
        U.downloadTestCardPdf([p], 'Kartu-Tes-' + p.registrationCode + '.pdf');
      } catch (err) {
        showAlert(err.message, true);
      }
    });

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
    U.downloadRegistrationProofPdf(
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

<?php require __DIR__ . '/../../templates/layout_bottom.php'; ?>
