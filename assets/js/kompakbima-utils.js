(function (global) {
  'use strict';

  var BASE = (global.KOMPAKBIMA_BASE_URL || '').replace(/\/$/, '');

  function apiUrl(path) {
    return BASE + path;
  }

  async function apiFetch(path, options) {
    var opts = Object.assign({ credentials: 'same-origin' }, options || {});
    opts.headers = Object.assign({
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    }, opts.headers || {});
    var res = await fetch(apiUrl(path), opts);
    var data = {};
    try {
      data = await res.json();
    } catch (e) {
      data = {};
    }
    if (!res.ok) {
      throw new Error(data.error || ('Permintaan gagal (' + res.status + ').'));
    }
    return data;
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  var BULAN_ID = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];

  function formatTanggalIndonesia(dateValue) {
    if (!dateValue) return '-';
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(dateValue).trim());
    if (!m) return dateValue;
    var y = Number(m[1]);
    var mo = BULAN_ID[Number(m[2]) - 1];
    var d = Number(m[3]);
    if (!mo || !d || !y) return dateValue;
    return d + ' ' + mo + ' ' + y;
  }

  function formatTtlDisplay(tempat, tanggal) {
    var t = (tempat || '').trim();
    var tg = formatTanggalIndonesia(tanggal);
    if (!t && (!tg || tg === '-')) return '-';
    if (!t) return tg;
    if (!tg || tg === '-') return t;
    return t + ', ' + tg;
  }

  function formatWhatsappDigits(phone) {
    var digits = String(phone || '').replace(/\D/g, '');
    if (!digits) return '';
    if (digits.indexOf('0062') === 0) return digits.slice(2);
    if (digits.charAt(0) === '0') return '62' + digits.replace(/^0+/, '');
    if (digits.charAt(0) === '8') return '62' + digits;
    return digits;
  }

  function formatWhatsappUrl(phone) {
    var waDigits = formatWhatsappDigits(phone);
    return waDigits ? 'https://wa.me/' + waDigits : '#';
  }

  function readPaymentProofFile(file) {
    return new Promise(function (resolve, reject) {
      if (!file) return reject(new Error('Pilih file terlebih dahulu.'));
      if (file.type !== 'image/jpeg' && file.type !== 'image/png' && file.type !== 'application/pdf') {
        return reject(new Error('Format file bukti pembayaran harus JPG, PNG, atau PDF.'));
      }
      if (file.size > 2.5 * 1024 * 1024) {
        return reject(new Error('Ukuran file bukti pembayaran maksimal 2,5 MB.'));
      }
      var reader = new FileReader();
      reader.onload = function () {
        if (typeof reader.result === 'string') {
          resolve({ fileName: file.name, mimeType: file.type, dataUrl: reader.result });
        } else {
          reject(new Error('Gagal membaca file.'));
        }
      };
      reader.onerror = function () {
        reject(new Error('Gagal membaca file bukti pembayaran.'));
      };
      reader.readAsDataURL(file);
    });
  }

  // ---- PDF GENERATION (jsPDF) ----
  function getJsPdf() {
    if (!global.jspdf || !global.jspdf.jsPDF) {
      throw new Error('Library jsPDF belum termuat. Periksa koneksi internet.');
    }
    return global.jspdf.jsPDF;
  }

  var cachedLogoPromise = null;
  var cachedPartnerLogoPromise = null;

  function loadCircularLogoDataUrl() {
    if (cachedLogoPromise) return cachedLogoPromise;
    cachedLogoPromise = new Promise(function (resolve) {
      var img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload = function () {
        try {
          var size = 240;
          var canvas = document.createElement('canvas');
          canvas.width = size;
          canvas.height = size;
          var ctx = canvas.getContext('2d');
          if (!ctx) return resolve(null);
          ctx.clearRect(0, 0, size, size);
          ctx.save();
          ctx.beginPath();
          ctx.arc(size / 2, size / 2, size / 2 - 4, 0, Math.PI * 2);
          ctx.closePath();
          ctx.clip();
          ctx.drawImage(img, 0, 0, size, size);
          ctx.restore();
          resolve(canvas.toDataURL('image/png'));
        } catch (e) {
          resolve(null);
        }
      };
      img.onerror = function () { resolve(null); };
      img.src = apiUrl('/assets/images/favicon.png');
    });
    return cachedLogoPromise;
  }

  function loadPartnerLogoInfo() {
    if (cachedPartnerLogoPromise) return cachedPartnerLogoPromise;
    var portalMeta = global.KOMPAKBIMA_PORTAL_META || {};
    var proxyUrl = (portalMeta.partnerLogoProxyUrl || '').trim();
    var partnerName = (portalMeta.partnerName || '').trim();
    if (!portalMeta.hasPartnerLogo && !proxyUrl) {
      return Promise.resolve(null);
    }
    var srcUrl = proxyUrl || apiUrl('/api/kompakbima/partner-logo');
    cachedPartnerLogoPromise = new Promise(function (resolve) {
      var img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload = function () {
        try {
          var natW = img.naturalWidth || 1;
          var natH = img.naturalHeight || 1;
          var maxDim = 480;
          var scale = Math.min(1, maxDim / Math.max(natW, natH));
          var w = Math.max(1, Math.round(natW * scale));
          var h = Math.max(1, Math.round(natH * scale));
          var canvas = document.createElement('canvas');
          canvas.width = w;
          canvas.height = h;
          var ctx = canvas.getContext('2d');
          if (!ctx) return resolve(null);
          ctx.clearRect(0, 0, w, h);
          ctx.drawImage(img, 0, 0, w, h);
          resolve({
            dataUrl: canvas.toDataURL('image/png'),
            width: w,
            height: h,
            name: partnerName
          });
        } catch (e) {
          resolve(null);
        }
      };
      img.onerror = function () { resolve(null); };
      img.src = srcUrl;
    });
    return cachedPartnerLogoPromise;
  }

  function fitBoxDimensions(imgW, imgH, maxW, maxH) {
    if (!imgW || !imgH) return { w: maxW, h: maxH };
    var ratio = Math.min(maxW / imgW, maxH / imgH);
    return { w: imgW * ratio, h: imgH * ratio };
  }

  function generateQrDataUrl(text) {
    try {
      if (!text || typeof global.qrcode !== 'function') return null;
      var qr = global.qrcode(0, 'M');
      qr.addData(String(text));
      qr.make();
      var count = qr.getModuleCount();
      var cellSize = 6;
      var margin = 12;
      var size = count * cellSize + margin * 2;
      var canvas = document.createElement('canvas');
      canvas.width = size;
      canvas.height = size;
      var ctx = canvas.getContext('2d');
      if (!ctx) return null;
      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, size, size);
      ctx.fillStyle = '#1e1338';
      for (var r = 0; r < count; r++) {
        for (var c = 0; c < count; c++) {
          if (qr.isDark(r, c)) {
            ctx.fillRect(margin + c * cellSize, margin + r * cellSize, cellSize, cellSize);
          }
        }
      }
      return canvas.toDataURL('image/png');
    } catch (e) {
      return null;
    }
  }

  function drawDocumentHeader(doc, title, subtitle, logoDataUrl, partnerLogo) {
    doc.setFillColor(30, 19, 56);
    doc.rect(0, 0, 210, 34, 'F');
    doc.setFillColor(40, 208, 138);
    doc.rect(0, 34, 210, 2, 'F');

    var textStartX = logoDataUrl ? 43 : 16;
    if (logoDataUrl) {
      doc.addImage(logoDataUrl, 'PNG', 14, 5, 24, 24);
    }

    var hasPartnerBadge = Boolean(partnerLogo && partnerLogo.dataUrl);
    var maxTextW = hasPartnerBadge ? (156 - textStartX) : (196 - textStartX);

    if (hasPartnerBadge) {
      doc.setFillColor(255, 255, 255);
      doc.roundedRect(160, 5.5, 36, 23, 2.2, 2.2, 'F');
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(5.2);
      doc.setTextColor(90, 76, 124);
      doc.text('REKANAN RESMI', 178, 9.6, { align: 'center' });

      var fitted = fitBoxDimensions(partnerLogo.width, partnerLogo.height, 31.5, 14.5);
      var drawX = 160 + (36 - fitted.w) / 2;
      var drawY = 11 + (15.8 - fitted.h) / 2;
      doc.addImage(partnerLogo.dataUrl, 'PNG', drawX, drawY, fitted.w, fitted.h);
    }

    doc.setTextColor(40, 208, 138);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(hasPartnerBadge ? 7.8 : 8.5);
    doc.text('MILAD KE-31 MTsN 6 TULUNGAGUNG · KOMPAKBIMA 2027', textStartX, 11.2);

    doc.setTextColor(255, 255, 255);
    doc.setFontSize(hasPartnerBadge ? 12.2 : 14.5);
    var titleLines = doc.splitTextToSize(title, maxTextW);
    doc.text(titleLines[0] || title, textStartX, 19.8);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(hasPartnerBadge ? 7.6 : 8.5);
    doc.setTextColor(210, 205, 230);
    var subLines = doc.splitTextToSize(subtitle, maxTextW);
    doc.text(subLines.slice(0, 2), textStartX, 26.8);
  }

  function drawRow(doc, label, value, y) {
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(9.5);
    doc.setTextColor(75, 85, 99);
    doc.text(label, 16, y);

    doc.setFont('helvetica', 'normal');
    doc.setTextColor(17, 24, 39);
    var lines = doc.splitTextToSize(value || '-', 118);
    doc.text(lines, 74, y);
    return y + Math.max(7, lines.length * 5.2 + 1.5);
  }

  function drawCoordinatorCredentialPage(doc, header, totalParticipants, pageLabel, logoDataUrl, partnerLogo) {
    drawDocumentHeader(
      doc,
      'KREDENSIAL LOGIN GURU PENANGGUNG JAWAB',
      'Pendaftaran Kolektif Sekolah · Portal KOMPAKBIMA MILAD Ke-31 MTsN 6 Tulungagung',
      logoDataUrl,
      partnerLogo
    );

    var y = 50;
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(12);
    doc.setTextColor(30, 19, 56);
    doc.text('DATA PENANGGUNG JAWAB KOLEKTIF SEKOLAH', 16, y);
    y += 8;

    doc.setDrawColor(229, 231, 235);
    doc.line(16, y - 3, 194, y - 3);

    y = drawRow(doc, 'Nama Guru PJ', header.namaGuru, y);
    y = drawRow(doc, 'Asal Sekolah / MI', header.asalSekolah, y);
    y = drawRow(doc, 'No. HP / WhatsApp', header.noHpGuru, y);
    y = drawRow(doc, 'Jumlah Peserta', totalParticipants + ' Siswa Terdaftar', y);
    y = drawRow(doc, 'Alamat Portal Login', '/kompakbima (Menu Masuk Portal -> Dashboard Koordinator)', y);

    y += 6;
    doc.setFillColor(236, 253, 245);
    doc.roundedRect(14, y, 182, 40, 2.5, 2.5, 'F');

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(10);
    doc.setTextColor(6, 95, 70);
    doc.text('AKUN LOGIN KOORDINATOR SEKOLAH — HARAP DISIMPAN', 18, y + 8);

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(11.5);
    doc.setTextColor(17, 24, 39);
    doc.text('Username Koordinator : ' + header.coordinatorUsername, 18, y + 17);
    doc.text('Password Koordinator  : ' + (header.coordinatorPassword || '(Gunakan password saat pendaftaran)'), 18, y + 25);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8.5);
    doc.setTextColor(6, 95, 70);
    doc.text('Gunakan akun ini untuk mengelola biodata peserta sekolah, unggah bukti bayar kolektif, & unduh Nomor Tes.', 18, y + 33.5);

    y += 48;
    doc.setFillColor(254, 243, 199);
    doc.roundedRect(14, y, 182, 24, 2.5, 2.5, 'F');
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(9);
    doc.setTextColor(146, 64, 14);
    doc.text('CATATAN PENTING PENANGGUNG JAWAB:', 18, y + 7);
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8.3);
    doc.text('1. Halaman ini khusus berisi kredensial akun Guru Penanggung Jawab (terpisah dari lembar bukti siswa di halaman berikutnya).', 18, y + 13);
    doc.text('2. Bagikan lembar Bukti Pendaftaran pada halaman selanjutnya kepada masing-masing siswa untuk Verifikasi Data & akses ujian.', 18, y + 18.5);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8);
    doc.setTextColor(107, 114, 128);
    doc.text('Dicetak pada: ' + new Date().toLocaleString('id-ID') + ' · ' + pageLabel, 16, 284);
  }

  async function downloadCoordinatorCredentialPdf(header, totalParticipants, fileName) {
    var JsPDF = getJsPdf();
    var assets = await Promise.all([loadCircularLogoDataUrl(), loadPartnerLogoInfo()]);
    var logoDataUrl = assets[0];
    var partnerLogo = assets[1];
    var doc = new JsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
    drawCoordinatorCredentialPage(doc, header, totalParticipants, 'Halaman 1/1', logoDataUrl, partnerLogo);
    var safeSchool = (header.asalSekolah || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
    doc.save(fileName || ('Kredensial-Koordinator-KOMPAKBIMA-' + safeSchool + '.pdf'));
  }

  async function downloadRegistrationProofPdf(items, fileName, collectiveHeader) {
    if (!items || items.length === 0) return;
    var JsPDF = getJsPdf();
    var assets = await Promise.all([loadCircularLogoDataUrl(), loadPartnerLogoInfo()]);
    var logoDataUrl = assets[0];
    var partnerLogo = assets[1];
    var doc = new JsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
    var hasCoordPage = Boolean(collectiveHeader);
    var totalPages = hasCoordPage ? items.length + 1 : items.length;

    var portalMeta = global.KOMPAKBIMA_PORTAL_META || {};
    var waGroupUrl = (portalMeta.whatsappGroupUrl || '').trim();
    var waGroupLabel = (portalMeta.whatsappGroupLabel || 'Grup WA Info KOMPAKBIMA').trim();
    var waQrDataUrl = waGroupUrl ? generateQrDataUrl(waGroupUrl) : null;

    if (collectiveHeader) {
      drawCoordinatorCredentialPage(doc, collectiveHeader, items.length, 'Halaman 1/' + totalPages, logoDataUrl, partnerLogo);
    }

    items.forEach(function (item, index) {
      if (hasCoordPage || index > 0) doc.addPage();
      var pageNum = hasCoordPage ? index + 2 : index + 1;
      var p = item.participant;

      drawDocumentHeader(
        doc,
        'BUKTI PENDAFTARAN PESERTA KOMPAKBIMA',
        'Jl. Raya Dahlia No. 36, Karangrejo, Tulungagung · Mapel: B. Indonesia, IPA, Matematika, Agama',
        logoDataUrl,
        partnerLogo
      );

      var y = 46;
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(11.5);
      doc.setTextColor(30, 19, 56);
      doc.text('Nomor Pendaftaran: ' + p.registrationCode + '   (Revisi Data #' + p.dataRevision + ')', 16, y);
      y += 7.5;

      doc.setDrawColor(229, 231, 235);
      doc.line(16, y - 3, 194, y - 3);

      y = drawRow(doc, 'Jalur Pendaftaran', p.registrationType === 'kolektif' ? 'Kolektif Sekolah' : 'Mandiri', y);
      y = drawRow(doc, 'Nama Lengkap', p.nama, y);
      y = drawRow(doc, 'Tempat Lahir', p.tempatLahir, y);
      y = drawRow(doc, 'Tanggal Lahir', formatTanggalIndonesia(p.tanggalLahir), y);
      y = drawRow(doc, 'Alamat', p.alamat, y);
      y = drawRow(doc, 'Asal Sekolah', p.asalSekolah, y);
      y = drawRow(doc, 'Ortu / Guru PJ', p.namaPenanggungJawab, y);
      y = drawRow(doc, 'No. HP PJ', p.noHpPenanggungJawab, y);
      y = drawRow(
        doc,
        'Status Pembayaran',
        p.hasPaymentProof
          ? (p.paymentStatus === 'lunas' ? 'Lunas & Terverifikasi (Rp 30.000)' : 'Bukti Pembayaran Diunggah (Menunggu Verifikasi)')
          : 'Belum Mengunggah Bukti Pembayaran (Rp 30.000)',
        y
      );
      y = drawRow(
        doc,
        'Status Verifikasi',
        p.verificationStatus === 'terverifikasi'
          ? 'Terverifikasi Panitia'
          : (p.verificationStatus === 'perbaikan' ? 'Perlu Perbaikan Data' : 'Menunggu Jadwal Verifikasi (19–21 Januari 2027)'),
        y
      );

      y += 3;
      doc.setFillColor(236, 253, 245);
      doc.roundedRect(14, y, 182, item.initialPassword ? 28 : 21, 2, 2, 'F');
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(9.2);
      doc.setTextColor(6, 95, 70);
      doc.text('INFORMASI LOGIN AKUN PORTAL (/kompakbima) — HARAP DISIMPAN', 18, y + 6);

      doc.setFont('helvetica', 'bold');
      doc.setFontSize(9.8);
      doc.setTextColor(17, 24, 39);
      doc.text('Nomor Pendaftaran: ' + p.registrationCode, 18, y + 12.2);
      doc.text('Username: ' + p.portalUsername, 95, y + 12.2);

      if (item.initialPassword) {
        doc.text('Password: ' + item.initialPassword, 18, y + 18.2);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(8);
        doc.setTextColor(6, 95, 70);
        doc.text('Akun ini digunakan untuk unggah bukti bayar, perbaikan data, akses ujian, & pengumuman hasil tes/Golden Ticket.', 18, y + 24);
        y += 32;
      } else {
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(8);
        doc.setTextColor(6, 95, 70);
        doc.text('Gunakan akun portal ini untuk unggah bukti bayar, akses ujian, & melihat pengumuman hasil tes/Golden Ticket.', 18, y + 17.5);
        y += 25;
      }

      doc.setFillColor(254, 243, 199);
      doc.roundedRect(14, y, 182, 16.5, 2, 2, 'F');
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(8.3);
      doc.setTextColor(146, 64, 14);
      doc.text('PERINGATAN PENTING — JANGAN SAMPAI HILANG & WAJIB DICETAK!', 18, y + 5.2);
      doc.setFont('helvetica', 'normal');
      doc.setFontSize(7.8);
      doc.text('1. Simpan lembar ini baik-baik karena memuat akun login & pengumuman hasil kompetensi ada di dalam akun tersebut.', 18, y + 9.8);
      doc.text('2. CETAK Bukti Pendaftaran ini untuk dibawa saat Verifikasi Data pada tanggal 19 – 21 Januari 2027.', 18, y + 14.2);
      y += 20.5;

      doc.setFont('helvetica', 'bold');
      doc.setFontSize(8.6);
      doc.setTextColor(30, 19, 56);
      doc.text('Keterangan & Jadwal Resmi KOMPAKBIMA 2027:', 16, y);

      doc.setFont('helvetica', 'normal');
      doc.setFontSize(7.9);
      doc.setTextColor(75, 85, 99);
      [
        '• Pendaftaran: 7 – 16 Januari 2027 (batas akhir pukul 12.00 WIB) | Biaya: Rp 30.000 | Siswa SD/MI Kelas VI.',
        '• Verifikasi Data: 19 – 21 Januari 2027 (08.00–12.00 WIB, bawa print out ini & siapkan uang pendaftaran) | Tryout: 24 Jan 2027.',
        '• Kuota Golden Tiket: 50% dari jumlah pendaftar (lolos tes tulis SPMB, hanya Tes Baca Al Quran) & uang pembinaan peringkat 1–3.',
        '• Pengumuman Hasil: Minggu, 24 Jan 2027 (12.00 WIB) | Syarat Nomor Tes: unggah Bukti Bayar; cetak ulang jika ubah biodata.'
      ].forEach(function (line, idx) {
        doc.text(line, 16, y + 4.5 + idx * 4.1);
      });
      y += 24;

      if (waGroupUrl) {
        var boxY = Math.min(y + 1, 246);
        doc.setFillColor(245, 243, 255);
        doc.setDrawColor(196, 181, 253);
        doc.roundedRect(14, boxY, 182, 31, 2, 2, 'FD');

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(8.8);
        doc.setTextColor(30, 19, 56);
        doc.text(waGroupLabel.toUpperCase() + ' — WAJIB BERGABUNG', 18, boxY + 6.5);

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(7.8);
        doc.setTextColor(75, 85, 99);
        doc.text('Scan QR Code di samping atau klik tautan berikut untuk informasi resmi peserta:', 18, boxY + 12);

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(7.8);
        doc.setTextColor(12, 133, 84);
        var urlLines = doc.splitTextToSize(waGroupUrl, 134);
        urlLines.slice(0, 2).forEach(function (ul, uIdx) {
          var lineY = boxY + 17.5 + uIdx * 4.2;
          doc.text(ul, 18, lineY);
        });
        doc.link(18, boxY + 13.5, 134, 10, { url: waGroupUrl });

        if (waQrDataUrl) {
          doc.addImage(waQrDataUrl, 'PNG', 165.5, boxY + 2.5, 26, 26);
        }
      }

      doc.setFont('helvetica', 'normal');
      doc.setFontSize(8);
      doc.setTextColor(107, 114, 128);
      doc.text('Dicetak pada: ' + new Date().toLocaleString('id-ID') + ' · Halaman ' + pageNum + '/' + totalPages, 16, 286);
    });

    doc.save(fileName);
  }

  async function downloadTestCardPdf(participants, fileName) {
    var eligible = (participants || []).filter(function (p) { return p.hasPaymentProof; });
    if (eligible.length === 0) {
      throw new Error('Nomor Tes baru dapat diunduh setelah Bukti Pembayaran diunggah.');
    }
    var JsPDF = getJsPdf();
    var assets = await Promise.all([loadCircularLogoDataUrl(), loadPartnerLogoInfo()]);
    var logoDataUrl = assets[0];
    var partnerLogo = assets[1];
    var portalMeta = global.KOMPAKBIMA_PORTAL_META || {};
    var partnerName = (partnerLogo && partnerLogo.name) || (portalMeta.partnerName || '').trim();
    var doc = new JsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

    eligible.forEach(function (p, index) {
      if (index > 0) doc.addPage();
      drawDocumentHeader(
        doc,
        'KARTU & NOMOR TES PESERTA KOMPAKBIMA',
        'Tes Pelaksanaan: Minggu, 24 Januari 2027 · Bahasa Indonesia, IPA, Matematika, Pendidikan Agama',
        logoDataUrl,
        partnerLogo
      );

      var y = 48;
      doc.setFillColor(243, 244, 246);
      doc.roundedRect(14, y - 4, 182, 28, 2, 2, 'F');
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(10);
      doc.setTextColor(75, 85, 99);
      doc.text('NOMOR TES PESERTA', 18, y + 3);

      doc.setFontSize(20);
      doc.setTextColor(30, 19, 56);
      doc.text(p.nomorTes || ('MENUNGGU-RILIS (' + p.registrationCode + ')'), 18, y + 13);

      doc.setFont('helvetica', 'normal');
      doc.setFontSize(9);
      doc.setTextColor(55, 65, 81);
      doc.text('Username Tes: ' + (p.testUsername || 'Belum diunggah panitia') + '   |   Password Tes: ' + (p.testPassword || 'Belum diunggah panitia'), 18, y + 20);

      y += 34;
      y = drawRow(doc, 'Kode Pendaftaran', p.registrationCode, y);
      y = drawRow(doc, 'Nama Peserta', p.nama, y);
      y = drawRow(doc, 'Tempat, Tgl Lahir', formatTtlDisplay(p.tempatLahir, p.tanggalLahir), y);
      y = drawRow(doc, 'Asal Sekolah', p.asalSekolah, y);
      y = drawRow(doc, 'Ortu / Guru PJ', p.namaPenanggungJawab + ' (' + p.noHpPenanggungJawab + ')', y);
      y = drawRow(doc, 'Status Pembayaran', p.paymentStatus === 'lunas' ? 'Lunas Terverifikasi' : 'Bukti Pembayaran Diterima (Menunggu Verifikasi)', y);

      y += 8;
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(9.5);
      doc.setTextColor(30, 19, 56);
      doc.text('Keterangan Kartu Tes:', 16, y);
      doc.setFont('helvetica', 'normal');
      doc.setFontSize(8.5);
      doc.setTextColor(75, 85, 99);
      doc.text('1. Kredensial Tes (Username Tes & Password Tes) terpisah dari akun login Portal Pendaftaran.', 16, y + 6);
      doc.text('2. Mata pelajaran yang diujikan: Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama.', 16, y + 11.5);
      var gtCardLines = doc.splitTextToSize(
        '3. Kuota Golden Tiket 50% dari jumlah pendaftar (lolos tes tulis SPMB MTsN 6 TA 2027/2028, hanya Tes Baca Al Quran); peringkat 1–3 dapat uang pembinaan.',
        178
      );
      doc.text(gtCardLines, 16, y + 17);

      if ((partnerLogo && partnerLogo.dataUrl) || partnerName) {
        var boxY = y + 25 + Math.max(0, gtCardLines.length - 1) * 4.2;
        doc.setFillColor(248, 250, 252);
        doc.setDrawColor(226, 232, 240);
        doc.roundedRect(14, boxY, 182, 24, 2, 2, 'FD');

        var textX = 18;
        if (partnerLogo && partnerLogo.dataUrl) {
          var fittedBody = fitBoxDimensions(partnerLogo.width, partnerLogo.height, 44, 16);
          doc.setFillColor(255, 255, 255);
          doc.setDrawColor(226, 232, 240);
          doc.roundedRect(18, boxY + 3, 48, 18, 1.5, 1.5, 'FD');
          doc.addImage(
            partnerLogo.dataUrl,
            'PNG',
            18 + (48 - fittedBody.w) / 2,
            boxY + 3 + (18 - fittedBody.h) / 2,
            fittedBody.w,
            fittedBody.h
          );
          textX = 72;
        }

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(7.8);
        doc.setTextColor(12, 133, 84);
        doc.text('REKANAN RESMI KOMPAKBIMA', textX, boxY + 9.5);

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(9.5);
        doc.setTextColor(30, 19, 56);
        doc.text(partnerName || 'Mitra Resmi Penyelenggaraan KOMPAKBIMA', textX, boxY + 15.5);
      }

      doc.setFont('helvetica', 'normal');
      doc.setFontSize(8);
      doc.setTextColor(107, 114, 128);
      doc.text('Dicetak pada: ' + new Date().toLocaleString('id-ID') + ' · Halaman ' + (index + 1) + '/' + eligible.length, 16, 286);
    });

    doc.save(fileName);
  }

  // ---- CERTIFICATE ENGINE (A4 Landscape Canvas -> PDF & Auto-Print) ----
  function resolveAssetOrUrl(raw) {
    var val = String(raw || '').trim();
    if (!val) return '';
    if (val.indexOf('data:image/') === 0 || /^https?:\/\//i.test(val)) return val;
    return apiUrl('/' + val.replace(/^\/+/, ''));
  }

  function loadCertificateAsset(src, options) {
    var opts = options || {};
    var resolved = resolveAssetOrUrl(src);
    if (!resolved) return Promise.resolve(null);
    return new Promise(function (resolve) {
      var img = new Image();
      if (resolved.indexOf('data:') !== 0) {
        img.crossOrigin = 'anonymous';
      }
      img.onload = function () {
        try {
          var natW = img.naturalWidth || img.width || 300;
          var natH = img.naturalHeight || img.height || 300;
          var maxDim = opts.maxDim || 600;
          var scale = Math.min(1, maxDim / Math.max(natW, natH));
          var w = Math.max(1, Math.round(natW * scale));
          var h = Math.max(1, Math.round(natH * scale));
          var canvas = document.createElement('canvas');
          canvas.width = w;
          canvas.height = h;
          var ctx = canvas.getContext('2d');
          if (!ctx) return resolve(null);
          ctx.clearRect(0, 0, w, h);
          if (opts.circular) {
            var sq = Math.min(w, h);
            canvas.width = sq;
            canvas.height = sq;
            ctx.save();
            ctx.beginPath();
            ctx.arc(sq / 2, sq / 2, sq / 2 - 2, 0, Math.PI * 2);
            ctx.closePath();
            ctx.clip();
            ctx.drawImage(img, 0, 0, sq, sq);
            ctx.restore();
            return resolve({ canvas: canvas, width: sq, height: sq });
          }
          ctx.drawImage(img, 0, 0, w, h);
          if (opts.keyWhite) {
            var imgData = ctx.getImageData(0, 0, w, h);
            var d = imgData.data;
            for (var i = 0; i < d.length; i += 4) {
              if (d[i + 3] === 0) continue;
              var r = d[i], g = d[i + 1], b = d[i + 2];
              var minC = Math.min(r, g, b);
              var avg = (r + g + b) / 3;
              if (minC > 240 || avg > 245) {
                d[i + 3] = 0;
              } else if (minC > 205 && avg > 214) {
                var factor = Math.max(0, Math.min(1, (245 - avg) / 31));
                d[i + 3] = Math.round(d[i + 3] * factor);
              }
            }
            ctx.putImageData(imgData, 0, 0);
          }
          if (opts.trimBlank) {
            var trimData = ctx.getImageData(0, 0, w, h).data;
            var minX = w, minY = h, maxX = -1, maxY = -1;
            for (var ty = 0; ty < h; ty++) {
              for (var tx = 0; tx < w; tx++) {
                if (trimData[(ty * w + tx) * 4 + 3] > 12) {
                  if (tx < minX) minX = tx;
                  if (tx > maxX) maxX = tx;
                  if (ty < minY) minY = ty;
                  if (ty > maxY) maxY = ty;
                }
              }
            }
            if (maxX >= minX && maxY >= minY) {
              var pad = 3;
              var cx0 = Math.max(0, minX - pad);
              var cy0 = Math.max(0, minY - pad);
              var cw = Math.min(w - cx0, (maxX - minX + 1) + pad * 2);
              var ch = Math.min(h - cy0, (maxY - minY + 1) + pad * 2);
              if (cw > 0 && ch > 0) {
                var trimmed = document.createElement('canvas');
                trimmed.width = cw;
                trimmed.height = ch;
                var tctx = trimmed.getContext('2d');
                if (tctx) {
                  tctx.drawImage(canvas, cx0, cy0, cw, ch, 0, 0, cw, ch);
                  return resolve({ canvas: trimmed, width: cw, height: ch });
                }
              }
            }
          }
          resolve({ canvas: canvas, width: w, height: h });
        } catch (e) {
          resolve(null);
        }
      };
      img.onerror = function () { resolve(null); };
      img.src = resolved;
    });
  }

  function resolveCertificateNumber(participant, certCfg, indexFallback) {
    if (participant && participant.nomorSertifikat && String(participant.nomorSertifikat).trim() !== '') {
      return String(participant.nomorSertifikat).trim();
    }
    var tpl = (certCfg && certCfg.numberTemplate) ? String(certCfg.numberTemplate) : '{NO}/KPB-31/MTsN6.TA/I/2027';
    var seqNum = participant && participant.peringkat ? Number(participant.peringkat) : 0;
    if (!seqNum && participant && participant.registrationCode) {
      var m = /(\d+)$/.exec(String(participant.registrationCode));
      if (m) seqNum = Number(m[1]);
    }
    if (!seqNum) seqNum = (indexFallback || 0) + 1;
    var paddedNo = String(seqNum).padStart(3, '0');
    return tpl
      .replace(/\{NO\}/g, paddedNo)
      .replace(/\{KODE\}/g, String((participant && participant.registrationCode) || paddedNo))
      .replace(/\{RANK\}/g, participant && participant.peringkat ? String(participant.peringkat) : '-')
      .replace(/\{TAHUN\}/g, '2027');
  }

  function wrapCanvasText(ctx, text, x, y, maxWidth, lineHeight) {
    var words = String(text || '').split(/\s+/);
    var line = '';
    var curY = y;
    for (var n = 0; n < words.length; n++) {
      var testLine = line ? (line + ' ' + words[n]) : words[n];
      if (ctx.measureText(testLine).width > maxWidth && line) {
        ctx.fillText(line, x, curY);
        line = words[n];
        curY += lineHeight;
      } else {
        line = testLine;
      }
    }
    if (line) {
      ctx.fillText(line, x, curY);
    }
    return curY + lineHeight;
  }

  function drawRoundedBox(ctx, x, y, w, h, r) {
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.lineTo(x + w - r, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + r);
    ctx.lineTo(x + w, y + h - r);
    ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    ctx.lineTo(x + r, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - r);
    ctx.lineTo(x, y + r);
    ctx.quadraticCurveTo(x, y, x + r, y);
    ctx.closePath();
  }

  function drawImageFitInBox(ctx, loaded, bx, by, bw, bh, alpha) {
    if (!loaded || !loaded.canvas) return;
    var fit = fitBoxDimensions(loaded.width, loaded.height, bw, bh);
    var dx = bx + (bw - fit.w) / 2;
    var dy = by + (bh - fit.h) / 2;
    ctx.save();
    if (alpha != null) ctx.globalAlpha = alpha;
    ctx.drawImage(loaded.canvas, dx, dy, fit.w, fit.h);
    ctx.restore();
  }

  async function preloadAllCertificateAssets(certCfg) {
    var cfg = certCfg || {};
    var portalMeta = global.KOMPAKBIMA_PORTAL_META || {};
    var partnerSrc = (cfg.partnerLogoUrl && String(cfg.partnerLogoUrl).trim())
      ? cfg.partnerLogoUrl
      : (portalMeta.partnerLogoProxyUrl || 'api/kompakbima/partner-logo');

    var ketua = cfg.ketuaPanitia || {};
    var kepala = cfg.kepalaMadrasah || {};
    var rekanan = cfg.rekanan || {};

    var results = await Promise.all([
      loadCertificateAsset(cfg.kemenagLogoUrl || 'assets/images/cert/logo-kemenag.svg', { maxDim: 420 }),
      loadCertificateAsset(cfg.madrasahLogoUrl || 'assets/images/cert/logo-mtsn6.png', { maxDim: 420 }),
      loadCertificateAsset(cfg.miladLogoUrl || 'assets/images/favicon.png', { maxDim: 420, circular: true }),
      loadCertificateAsset(partnerSrc, { maxDim: 480 }),
      loadCertificateAsset(ketua.stampUrl, { maxDim: 900, keyWhite: true, trimBlank: true }),
      loadCertificateAsset(ketua.signatureUrl, { maxDim: 900, keyWhite: true, trimBlank: true }),
      loadCertificateAsset(kepala.stampUrl, { maxDim: 900, keyWhite: true, trimBlank: true }),
      loadCertificateAsset(kepala.signatureUrl, { maxDim: 900, keyWhite: true, trimBlank: true }),
      loadCertificateAsset(rekanan.stampUrl, { maxDim: 900, keyWhite: true, trimBlank: true }),
      loadCertificateAsset(rekanan.signatureUrl, { maxDim: 900, keyWhite: true, trimBlank: true })
    ]);

    return {
      kemenag: results[0],
      madrasah: results[1],
      milad: results[2],
      partner: results[3],
      ketuaStamp: results[4],
      ketuaTtd: results[5],
      kepalaStamp: results[6],
      kepalaTtd: results[7],
      rekananStamp: results[8],
      rekananTtd: results[9]
    };
  }

  function renderCertificateCanvas(participant, certCfg, loadedAssets, pageIdx) {
    var W = 2480;
    var H = 1754;
    var canvas = document.createElement('canvas');
    canvas.width = W;
    canvas.height = H;
    var ctx = canvas.getContext('2d');
    var isGolden = Boolean(participant && participant.goldenTicket);
    var cfg = certCfg || {};

    // 1. Dasar Putih Bersih (Sesuai permintaan: warna dasar putih)
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, W, H);

    if (isGolden) {
      // GOLDEN TICKET: Lebih colorful menyesuaikan tema website (Ungu #1e1338/#5b2c86 + Mint #28d08a + Emas #f59e0b)
      var bgAura = ctx.createRadialGradient(W / 2, H * 0.45, 80, W / 2, H * 0.45, W * 0.62);
      bgAura.addColorStop(0, 'rgba(40, 208, 138, 0.06)');
      bgAura.addColorStop(0.55, 'rgba(245, 158, 11, 0.04)');
      bgAura.addColorStop(1, 'rgba(91, 44, 134, 0.05)');
      ctx.fillStyle = bgAura;
      ctx.fillRect(0, 0, W, H);

      // Corner Colorful Ribbons
      ctx.save();
      var gradTL = ctx.createLinearGradient(0, 0, 560, 420);
      gradTL.addColorStop(0, '#1e1338');
      gradTL.addColorStop(0.6, '#5b2c86');
      gradTL.addColorStop(1, '#28d08a');
      ctx.fillStyle = gradTL;
      ctx.beginPath();
      ctx.moveTo(0, 0);
      ctx.lineTo(540, 0);
      ctx.lineTo(0, 390);
      ctx.closePath();
      ctx.fill();

      ctx.fillStyle = '#f59e0b';
      ctx.beginPath();
      ctx.moveTo(470, 0);
      ctx.lineTo(575, 0);
      ctx.lineTo(0, 415);
      ctx.lineTo(0, 340);
      ctx.closePath();
      ctx.fill();

      var gradBR = ctx.createLinearGradient(W - 560, H - 420, W, H);
      gradBR.addColorStop(0, '#28d08a');
      gradBR.addColorStop(0.5, '#5b2c86');
      gradBR.addColorStop(1, '#1e1338');
      ctx.fillStyle = gradBR;
      ctx.beginPath();
      ctx.moveTo(W, H);
      ctx.lineTo(W - 540, H);
      ctx.lineTo(W, H - 390);
      ctx.closePath();
      ctx.fill();

      ctx.fillStyle = '#f59e0b';
      ctx.beginPath();
      ctx.moveTo(W - 470, H);
      ctx.lineTo(W - 575, H);
      ctx.lineTo(W, H - 415);
      ctx.lineTo(W, H - 340);
      ctx.closePath();
      ctx.fill();

      // Top-Right & Bottom-Left Mint/Gold geometric corner accents
      ctx.fillStyle = 'rgba(40, 208, 138, 0.22)';
      ctx.beginPath();
      ctx.moveTo(W, 0); ctx.lineTo(W - 310, 0); ctx.lineTo(W, 240); ctx.closePath(); ctx.fill();
      ctx.fillStyle = 'rgba(245, 158, 11, 0.22)';
      ctx.beginPath();
      ctx.moveTo(0, H); ctx.lineTo(310, H); ctx.lineTo(0, H - 240); ctx.closePath(); ctx.fill();
      ctx.restore();

      // Ornate Multi-Color Outer Frame
      ctx.strokeStyle = '#5b2c86';
      ctx.lineWidth = 10;
      ctx.strokeRect(54, 54, W - 108, H - 108);

      ctx.strokeStyle = '#f59e0b';
      ctx.lineWidth = 4;
      ctx.strokeRect(74, 74, W - 148, H - 148);

      ctx.strokeStyle = '#28d08a';
      ctx.lineWidth = 2.5;
      ctx.strokeRect(86, 86, W - 172, H - 172);
    } else {
      // REGULAR PARTICIPANT: Lebih soft dan less color (putih bersih, bingkai tipis slate-lavender/sage lembut)
      ctx.save();
      ctx.fillStyle = 'rgba(165, 152, 199, 0.07)';
      ctx.beginPath();
      ctx.moveTo(0, 0); ctx.lineTo(320, 0); ctx.lineTo(0, 220); ctx.closePath(); ctx.fill();
      ctx.beginPath();
      ctx.moveTo(W, H); ctx.lineTo(W - 320, H); ctx.lineTo(W, H - 220); ctx.closePath(); ctx.fill();
      ctx.restore();

      ctx.strokeStyle = '#cbd5e1';
      ctx.lineWidth = 6;
      ctx.strokeRect(56, 56, W - 112, H - 112);

      ctx.strokeStyle = '#d8d4e8';
      ctx.lineWidth = 2.2;
      ctx.strokeRect(74, 74, W - 148, H - 148);

      ctx.strokeStyle = '#bcead7';
      ctx.lineWidth = 1.5;
      ctx.strokeRect(84, 84, W - 168, H - 168);
    }

    // 2. 4 Header Logos (Kemenag, MTsN 6 Tulungagung, Milad 31, Genza)
    var logoSlots = [
      loadedAssets.kemenag,
      loadedAssets.madrasah,
      loadedAssets.milad,
      loadedAssets.partner
    ];
    var logoCount = 4;
    var logoBoxW = 148;
    var logoBoxH = 126;
    var logoGap = 46;
    var totalLogoRowW = logoCount * logoBoxW + (logoCount - 1) * logoGap;
    var logoStartX = (W - totalLogoRowW) / 2;
    var logoY = 114;

    logoSlots.forEach(function (asset, idx) {
      var lx = logoStartX + idx * (logoBoxW + logoGap);
      if (asset) {
        if (idx === 3) {
          // Genza / Rekanan rectangular badge container soft
          ctx.fillStyle = '#ffffff';
          ctx.strokeStyle = isGolden ? 'rgba(91, 44, 134, 0.2)' : 'rgba(148, 163, 184, 0.25)';
          ctx.lineWidth = 2;
          drawRoundedBox(ctx, lx - 18, logoY + 8, logoBoxW + 36, logoBoxH - 16, 16);
          ctx.fill();
          ctx.stroke();
          drawImageFitInBox(ctx, asset, lx - 10, logoY + 14, logoBoxW + 20, logoBoxH - 28, 1);
        } else {
          drawImageFitInBox(ctx, asset, lx, logoY, logoBoxW, logoBoxH, 1);
        }
      }
    });

    // 3. Judul & Nomor Sertifikat
    ctx.textAlign = 'center';
    ctx.fillStyle = isGolden ? '#0c8554' : '#64748b';
    ctx.font = '800 26px Montserrat, Arial, sans-serif';
    ctx.fillText('MILAD KE-31 MTsN 6 TULUNGAGUNG · KOMPAKBIMA 2027', W / 2, 280);

    var mainTitle = isGolden
      ? String(cfg.goldenTitle || 'Sertifikat Golden Ticket')
      : String(cfg.regularTitle || 'Sertifikat Peserta Kompak Bima');

    ctx.font = '900 76px Montserrat, Georgia, serif';
    if (isGolden) {
      var titleGrad = ctx.createLinearGradient(W * 0.25, 0, W * 0.75, 0);
      titleGrad.addColorStop(0, '#1e1338');
      titleGrad.addColorStop(0.5, '#b45309');
      titleGrad.addColorStop(1, '#0c8554');
      ctx.fillStyle = titleGrad;
    } else {
      ctx.fillStyle = '#334155';
    }
    ctx.fillText(mainTitle.toUpperCase(), W / 2, 358);

    // Decorative Divider under Title
    ctx.strokeStyle = isGolden ? '#f59e0b' : '#cbd5e1';
    ctx.lineWidth = isGolden ? 4 : 2;
    ctx.beginPath();
    ctx.moveTo(W / 2 - 340, 380);
    ctx.lineTo(W / 2 + 340, 380);
    ctx.stroke();

    var certNumber = resolveCertificateNumber(participant, cfg, pageIdx);
    ctx.fillStyle = isGolden ? '#4c1d95' : '#475569';
    ctx.font = '700 28px Montserrat, monospace, sans-serif';
    ctx.fillText('Nomor: ' + certNumber, W / 2, 424);

    // 4. Nama & Identitas Peserta
    ctx.fillStyle = '#475569';
    ctx.font = '600 27px "Open Sans", Arial, sans-serif';
    ctx.fillText('Diberikan dengan hormat kepada:', W / 2, 486);

    var pName = String((participant && participant.nama) || 'Nama Peserta').toUpperCase();
    ctx.fillStyle = isGolden ? '#1e1338' : '#1e293b';
    var nameFontSize = pName.length > 30 ? 54 : 66;
    ctx.font = '900 ' + nameFontSize + 'px Montserrat, Georgia, serif';
    ctx.fillText(pName, W / 2, 560);

    // Subtle underline under participant name
    ctx.strokeStyle = isGolden ? '#28d08a' : '#cbd5e1';
    ctx.lineWidth = isGolden ? 4 : 2;
    ctx.beginPath();
    ctx.moveTo(W / 2 - 480, 582);
    ctx.lineTo(W / 2 + 480, 582);
    ctx.stroke();

    var pSchool = (participant && participant.asalSekolah) || '-';
    var pRegNo = (participant && (participant.nomorTes || participant.registrationCode)) || '-';
    ctx.fillStyle = isGolden ? '#3b2566' : '#475569';
    ctx.font = '700 28px "Open Sans", Arial, sans-serif';
    ctx.fillText(pSchool + '   ·   No. Peserta: ' + pRegNo, W / 2, 626);

    // Keterangan Capaian / Golden Ticket
    ctx.fillStyle = isGolden ? '#1f2937' : '#475569';
    ctx.font = '500 26px "Open Sans", Arial, sans-serif';
    var rankTxt = participant && participant.peringkat ? ('#' + participant.peringkat) : '-';
    var descText = isGolden
      ? ('Sebagai PERAIH GOLDEN TICKET (Peringkat ' + rankTxt + ') pada Tryout KOMPAK BIMA Tahun 2027 dan dinyatakan LOLOS TES TULIS SPMB MTsN 6 Tulungagung Tahun Ajaran 2027/2028 (hanya mengikuti Tes Baca Al Quran).')
      : ('Telah berpartisipasi aktif sebagai Peserta Tryout KOMPAK BIMA Tahun 2027 (Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama) yang diselenggarakan oleh MTsN 6 Tulungagung bersama Genza Education cabang Kalangbret.');
    var afterDescY = wrapCanvasText(ctx, descText, W / 2, 680, 1840, 36);

    if (isGolden) {
      ctx.fillStyle = '#fef3c7';
      ctx.strokeStyle = '#f59e0b';
      ctx.lineWidth = 3;
      drawRoundedBox(ctx, W / 2 - 420, afterDescY + 4, 840, 46, 12);
      ctx.fill();
      ctx.stroke();
      ctx.fillStyle = '#92400e';
      ctx.font = '800 24px Montserrat, Arial, sans-serif';
      ctx.fillText('★  GOLDEN TICKET · LOLOS TES TULIS SPMB 2027/2028  ★', W / 2, afterDescY + 35);
      afterDescY += 62;
    } else {
      afterDescY += 14;
    }

    // 5. Kotak Nilai Peserta (Mode Detail Mapel + Skor Akhir ATAU Total/Skor Akhir Saja sesuai pengaturan panitia)
    var scoreMode = String(cfg.scoreDisplayMode || 'detail').toLowerCase();
    var cards;
    var boxAreaW;
    var boxGap;
    if (scoreMode === 'total') {
      cards = [
        {
          label: 'Skor Akhir',
          val: (participant && participant.skorAkhir != null) ? String(participant.skorAkhir) : '-',
          highlight: true
        },
        {
          label: 'Peringkat',
          val: (participant && participant.peringkat) ? ('#' + participant.peringkat) : '-',
          highlight: true
        },
        {
          label: 'Kategori',
          val: isGolden ? 'GOLDEN TICKET' : 'PESERTA',
          highlight: false
        }
      ];
      boxAreaW = 1220;
      boxGap = 28;
    } else {
      var defaultMapels = ['Bahasa Indonesia', 'IPA', 'Matematika', 'Pendidikan Agama'];
      var rawDetails = (participant && Array.isArray(participant.nilaiDetail) && participant.nilaiDetail.length > 0)
        ? participant.nilaiDetail
        : defaultMapels.map(function (m) { return { mapel: m, nilai: '-' }; });

      cards = rawDetails.map(function (d) {
        return { label: d.mapel, val: (d.nilai !== null && d.nilai !== undefined && d.nilai !== '') ? String(d.nilai) : '-' };
      });
      cards.push({
        label: 'Skor Akhir',
        val: (participant && participant.skorAkhir != null) ? String(participant.skorAkhir) : '-',
        highlight: true
      });
      cards.push({
        label: 'Peringkat',
        val: (participant && participant.peringkat) ? ('#' + participant.peringkat) : '-',
        highlight: true
      });
      boxAreaW = Math.min(2040, cards.length * 285);
      boxGap = 20;
    }

    var cardCount = cards.length;
    var cardW = (boxAreaW - (cardCount - 1) * boxGap) / cardCount;
    var cardH = 118;
    var boxStartX = (W - boxAreaW) / 2;
    var boxY = Math.max(afterDescY + 8, 815);

    ctx.fillStyle = isGolden ? 'rgba(30, 19, 56, 0.04)' : 'rgba(248, 250, 252, 0.9)';
    ctx.strokeStyle = isGolden ? 'rgba(91, 44, 134, 0.25)' : '#cbd5e1';
    ctx.lineWidth = 2.5;
    drawRoundedBox(ctx, boxStartX - 24, boxY - 16, boxAreaW + 48, cardH + 32, 18);
    ctx.fill();
    ctx.stroke();

    cards.forEach(function (item, idx) {
      var cx = boxStartX + idx * (cardW + boxGap);
      if (isGolden) {
        ctx.fillStyle = item.highlight ? '#1e1338' : '#ffffff';
        ctx.strokeStyle = item.highlight ? '#f59e0b' : 'rgba(40, 208, 138, 0.55)';
      } else {
        ctx.fillStyle = item.highlight ? '#f1f5f9' : '#ffffff';
        ctx.strokeStyle = '#cbd5e1';
      }
      ctx.lineWidth = 2.2;
      drawRoundedBox(ctx, cx, boxY, cardW, cardH, 14);
      ctx.fill();
      ctx.stroke();

      ctx.textAlign = 'center';
      ctx.fillStyle = (isGolden && item.highlight) ? '#a7f3d0' : '#64748b';
      ctx.font = '700 20px Montserrat, Arial, sans-serif';
      var lbl = item.label.length > 18 ? (item.label.slice(0, 17) + '…') : item.label;
      ctx.fillText(lbl, cx + cardW / 2, boxY + 40);

      ctx.fillStyle = (isGolden && item.highlight) ? '#fbbf24' : (isGolden ? '#1e1338' : '#334155');
      var valStr = String(item.val);
      var valFontSize = valStr.length > 8 ? 30 : 40;
      ctx.font = '900 ' + valFontSize + 'px Montserrat, Arial, sans-serif';
      ctx.fillText(valStr, cx + cardW / 2, boxY + 92);
    });

    // 6. Tanggal & 3 Penandatangan (Ketua Panitia, Kepala Madrasah, Branch Manager Genza)
    // Skala A4 Landscape 2480x1754 (~212 DPI): 12 pt = ~35 px
    var footerTopY = boxY + cardH + 122;
    ctx.textAlign = 'center';
    ctx.fillStyle = '#475569';
    ctx.font = '600 30px "Open Sans", Arial, sans-serif';
    ctx.fillText(String(cfg.cityDate || 'Tulungagung, 24 Januari 2027'), W / 2, footerTopY);

    var ketuaCfg = cfg.ketuaPanitia || {};
    var kepalaCfg = cfg.kepalaMadrasah || {};
    var rekananCfg = cfg.rekanan || {};

    var cols = [
      {
        cx: 540,
        role: ketuaCfg.roleLabel || 'Ketua Panitia KOMPAKBIMA',
        sub: '',
        name: ketuaCfg.name || 'Fatatik Nuriana',
        nip: ketuaCfg.nip || '',
        stamp: loadedAssets.ketuaStamp,
        ttd: loadedAssets.ketuaTtd
      },
      {
        cx: W / 2,
        role: kepalaCfg.roleLabel || 'Kepala MTsN 6 Tulungagung',
        sub: '',
        name: kepalaCfg.name || 'Sri Utami, M.Pd.I',
        nip: kepalaCfg.nip || '',
        stamp: loadedAssets.kepalaStamp,
        ttd: loadedAssets.kepalaTtd
      },
      {
        cx: W - 540,
        role: rekananCfg.roleLabel || 'Branch Manager Genza Education',
        sub: rekananCfg.subLabel || 'Cabang Kalangbret, Kabupaten Tulungagung',
        name: rekananCfg.name || 'Atik Agustina, M.Pd',
        nip: '',
        stamp: loadedAssets.rekananStamp,
        ttd: loadedAssets.rekananTtd
      }
    ];

    var roleY = footerTopY + 130;
    cols.forEach(function (col) {
      ctx.textAlign = 'center';
      ctx.fillStyle = isGolden ? '#1e1338' : '#334155';
      ctx.font = '700 35px Montserrat, Arial, sans-serif';
      ctx.fillText(col.role, col.cx, roleY, 620);

      if (col.sub) {
        ctx.fillStyle = '#64748b';
        ctx.font = '600 25px "Open Sans", Arial, sans-serif';
        ctx.fillText(col.sub, col.cx, roleY + 30, 600);
      }

      var nameY = roleY + 356;
      ctx.fillStyle = '#111827';
      ctx.font = '800 35px Montserrat, Arial, sans-serif';
      ctx.fillText(col.name, col.cx, nameY, 540);

      // Garis bawah nama
      var nw = Math.min(540, Math.max(300, ctx.measureText(col.name).width + 36));
      ctx.strokeStyle = isGolden ? '#5b2c86' : '#94a3b8';
      ctx.lineWidth = 2.2;
      ctx.beginPath();
      ctx.moveTo(col.cx - nw / 2, nameY + 12);
      ctx.lineTo(col.cx + nw / 2, nameY + 12);
      ctx.stroke();

      if (col.nip && String(col.nip).trim() !== '') {
        ctx.fillStyle = '#475569';
        ctx.font = '600 27px Montserrat, monospace, sans-serif';
        ctx.fillText('NIP. ' + String(col.nip).trim(), col.cx, nameY + 42, 540);
      }

      // A4 Landscape 297mm = 2480px -> 1 cm = ~83.5 px.
      // Diameter lingkaran luar stempel sekitar 4 cm (~334 px), ruang TTD minimal 4 paragraf (~356 px dari roleY ke nameY).
      // Tinggi TTD dibuat ~80% ukuran stempel (maks 495x267 setelah margin kosong dipangkas) rata tengah pada col.cx,
      // sedangkan stempel digeser sedikit ke kanan (menumpuk ~43% sisi kanan stempel dengan sisi kiri TTD) tanpa menyentuh pejabat sebelahnya.
      var stampW = 334;
      var stampH = 334;
      var ttdW = 495;
      var ttdH = 267;
      var sigY = roleY + 24;

      if (col.stamp && col.ttd) {
        var stampFit = fitBoxDimensions(col.stamp.width, col.stamp.height, stampW, stampH);
        var ttdFit = fitBoxDimensions(col.ttd.width, col.ttd.height, ttdW, ttdH);
        var ttdX = col.cx - ttdFit.w / 2;
        var ttdY = sigY + Math.round((stampH - ttdFit.h) / 2);
        var overlapW = stampFit.w * 0.43;
        var stampX = ttdX - stampFit.w + overlapW;
        var stampY = sigY + Math.round((stampH - stampFit.h) / 2);
        // Layer bawah: Stempel (di kiri TTD, diameter ~4 cm)
        drawImageFitInBox(ctx, col.stamp, stampX, stampY, stampFit.w, stampFit.h, 0.85);
        // Layer atas: TTD (rata tengah dengan jabatan/nama/NIP)
        drawImageFitInBox(ctx, col.ttd, ttdX, ttdY, ttdFit.w, ttdFit.h, 1.0);
      } else if (col.stamp) {
        drawImageFitInBox(ctx, col.stamp, col.cx - stampW / 2, sigY, stampW, stampH, 0.85);
      } else if (col.ttd) {
        var soloTtdFit = fitBoxDimensions(col.ttd.width, col.ttd.height, ttdW, ttdH);
        drawImageFitInBox(ctx, col.ttd, col.cx - soloTtdFit.w / 2, sigY + Math.round((stampH - soloTtdFit.h) / 2), soloTtdFit.w, soloTtdFit.h, 1.0);
      }
    });

    return canvas;
  }

  async function renderCertificatesAsImages(participants, certCfg) {
    var list = (participants || []).filter(Boolean);
    if (list.length === 0) {
      throw new Error('Tidak ada peserta yang dipilih untuk sertifikat.');
    }
    if (global.document && global.document.fonts && global.document.fonts.ready) {
      try { await global.document.fonts.ready; } catch (e) {}
    }
    var assets = await preloadAllCertificateAssets(certCfg);
    return list.map(function (p, idx) {
      var canvas = renderCertificateCanvas(p, certCfg, assets, idx);
      return {
        participant: p,
        dataUrl: canvas.toDataURL('image/png')
      };
    });
  }

  async function downloadCertificatePdf(participants, certCfg, fileName) {
    var JsPDF = getJsPdf();
    var rendered = await renderCertificatesAsImages(participants, certCfg);
    var doc = new JsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    rendered.forEach(function (item, idx) {
      if (idx > 0) doc.addPage();
      doc.addImage(item.dataUrl, 'PNG', 0, 0, 297, 210);
    });
    var fallbackName = rendered.length === 1
      ? ('Sertifikat-' + (rendered[0].participant.goldenTicket ? 'GoldenTicket-' : 'Peserta-') + rendered[0].participant.registrationCode + '.pdf')
      : 'Sertifikat-KOMPAKBIMA-2027.pdf';
    doc.save(fileName || fallbackName);
  }

  async function printCertificateAuto(participants, certCfg) {
    var rendered = await renderCertificatesAsImages(participants, certCfg);
    var existing = document.getElementById('kpb-cert-print-iframe');
    if (existing && existing.parentNode) {
      existing.parentNode.removeChild(existing);
    }
    var iframe = document.createElement('iframe');
    iframe.id = 'kpb-cert-print-iframe';
    iframe.setAttribute('aria-hidden', 'true');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '1px';
    iframe.style.height = '1px';
    iframe.style.border = '0';
    iframe.style.opacity = '0';
    document.body.appendChild(iframe);

    var pagesHtml = rendered.map(function (item) {
      return '<div class="cert-page"><img src="' + item.dataUrl + '" alt="Sertifikat KOMPAKBIMA" /></div>';
    }).join('');

    var htmlDoc = '<!doctype html><html><head><meta charset="utf-8"><title>Cetak Sertifikat KOMPAKBIMA</title>' +
      '<style>' +
      '@page { size: A4 landscape; margin: 0; }' +
      'html, body { margin: 0; padding: 0; background: #ffffff; }' +
      '.cert-page { width: 297mm; height: 210mm; page-break-after: always; overflow: hidden; display: flex; align-items: center; justify-content: center; }' +
      '.cert-page:last-child { page-break-after: auto; }' +
      '.cert-page img { width: 297mm; height: 210mm; display: block; object-fit: contain; }' +
      '</style></head><body>' + pagesHtml + '</body></html>';

    var win = iframe.contentWindow;
    var doc = win.document;
    doc.open();
    doc.write(htmlDoc);
    doc.close();

    setTimeout(function () {
      try {
        win.focus();
        win.print();
      } catch (e) {
        window.print();
      }
    }, 350);
  }

  // ---- EXCEL UTILS (SheetJS XLSX) ----
  function getXlsx() {
    if (!global.XLSX) {
      throw new Error('Library SheetJS (XLSX) belum termuat. Periksa koneksi internet.');
    }
    return global.XLSX;
  }

  function normKey(key) {
    return String(key).toLowerCase().replace(/[^a-z0-9]/g, '');
  }

  function getField(row, candidates) {
    var keys = Object.keys(row);
    for (var i = 0; i < keys.length; i++) {
      var nk = normKey(keys[i]);
      for (var c = 0; c < candidates.length; c++) {
        if (nk === candidates[c] || nk.indexOf(candidates[c]) !== -1) {
          var val = row[keys[i]];
          return val == null ? '' : String(val).trim();
        }
      }
    }
    return '';
  }

  function getRawField(row, candidates) {
    var keys = Object.keys(row);
    for (var i = 0; i < keys.length; i++) {
      var nk = normKey(keys[i]);
      for (var c = 0; c < candidates.length; c++) {
        if (nk === candidates[c] || nk.indexOf(candidates[c]) !== -1) {
          return row[keys[i]];
        }
      }
    }
    return '';
  }

  function normalizeExcelDate(rawVal) {
    if (rawVal === undefined || rawVal === null || rawVal === '') return '';
    var XLSX = getXlsx();
    if (typeof rawVal === 'number' && isFinite(rawVal)) {
      var parsed = XLSX.SSF.parse_date_code(rawVal);
      if (parsed && parsed.y && parsed.m && parsed.d) {
        return String(parsed.y).padStart(4, '0') + '-' + String(parsed.m).padStart(2, '0') + '-' + String(parsed.d).padStart(2, '0');
      }
    }
    if (rawVal instanceof Date && !isNaN(rawVal.getTime())) {
      return rawVal.toISOString().slice(0, 10);
    }
    var str = String(rawVal).trim();
    var mIso = /^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$/.exec(str);
    if (mIso) {
      return mIso[1] + '-' + mIso[2].padStart(2, '0') + '-' + mIso[3].padStart(2, '0');
    }
    var mDmy = /^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$/.exec(str);
    if (mDmy) {
      return mDmy[3] + '-' + mDmy[2].padStart(2, '0') + '-' + mDmy[1].padStart(2, '0');
    }
    return '';
  }

  function downloadKolektifTemplate() {
    var XLSX = getXlsx();
    var headers = [
      ['Nama', 'Alamat', 'Tempat Lahir', 'Tanggal Lahir (YYYY-MM-DD)', 'Asal Sekolah', 'Nama Orang Tua / Guru Penanggung Jawab', 'No. HP Orang Tua / Guru Penanggung Jawab'],
      ['Contoh: Ahmad Fauzan (Hapus baris ini sebelum unggah)', 'Jl. Melati No. 12, Karangrejo, Tulungagung', 'Tulungagung', '2014-05-14', 'MI Darul Huda Karangrejo', 'Budi Santoso, S.Pd.', '081234567890']
    ];
    var ws = XLSX.utils.aoa_to_sheet(headers);
    ws['!cols'] = [{ wch: 30 }, { wch: 34 }, { wch: 20 }, { wch: 24 }, { wch: 28 }, { wch: 34 }, { wch: 28 }];
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Peserta Kolektif');
    XLSX.writeFile(wb, 'Template_Pendaftaran_Kolektif_KOMPAKBIMA_2027.xlsx');
  }

  async function parseKolektifExcel(file, fallbackSchool, fallbackGuardian, fallbackPhone) {
    var XLSX = getXlsx();
    var buffer = await file.arrayBuffer();
    var wb = XLSX.read(buffer, { type: 'array' });
    var first = wb.SheetNames[0];
    if (!first) return { rows: [], errors: ['File .xlsx tidak memiliki sheet data.'] };
    var rawJson = XLSX.utils.sheet_to_json(wb.Sheets[first], { defval: '' });
    var rows = [];
    var errors = [];
    rawJson.forEach(function (rawRow, idx) {
      var nama = getField(rawRow, ['nama', 'namapeserta', 'namalengkap']);
      if (!nama || nama.toLowerCase().indexOf('contoh:') === 0) return;
      var alamat = getField(rawRow, ['alamat', 'alamatrumah']);
      var tempatLahir = getField(rawRow, ['tempatlahir', 'kotalahir']);
      var tanggalLahir = normalizeExcelDate(getRawField(rawRow, ['tanggallahir', 'tgllahir']));
      var asalSekolah = getField(rawRow, ['asalsekolah', 'sekolah', 'madrasah']) || fallbackSchool || '';
      var namaPJ = getField(rawRow, ['namaorangtuagurupenanggungjawab', 'penanggungjawab', 'namaorangtua', 'namaguru', 'wali']) || fallbackGuardian || '';
      var noHpPJ = getField(rawRow, ['nohp', 'nohporangtuagurupenanggungjawab', 'telepon', 'whatsapp', 'hp']) || fallbackPhone || '';

      if (!alamat || !tempatLahir || !tanggalLahir || !asalSekolah || !namaPJ || !noHpPJ) {
        errors.push('Baris Excel ke-' + (idx + 2) + ' (' + nama + '): ada kolom wajib kosong atau Tanggal Lahir belum format YYYY-MM-DD.');
        return;
      }
      rows.push({
        nama: nama,
        alamat: alamat,
        tempatLahir: tempatLahir,
        tanggalLahir: tanggalLahir,
        asalSekolah: asalSekolah,
        namaPenanggungJawab: namaPJ,
        noHpPenanggungJawab: noHpPJ
      });
    });
    if (rows.length === 0 && errors.length === 0) {
      errors.push('Tidak ditemukan baris data peserta yang valid di dalam file .xlsx.');
    }
    return { rows: rows, errors: errors };
  }

  function downloadTestCredentialsTemplate(participants) {
    var XLSX = getXlsx();
    var data = (participants || []).map(function (p) {
      return {
        registration_code: p.registrationCode,
        nama: p.nama,
        asal_sekolah: p.asalSekolah,
        status_pembayaran: p.paymentStatus,
        nomor_tes: p.nomorTes || '',
        test_username: p.testUsername || '',
        test_password: p.testPassword || ''
      };
    });
    if (data.length === 0) {
      data = [{
        registration_code: 'KPB-2027-0001',
        nama: 'Contoh Nama Peserta',
        asal_sekolah: 'MI Contoh',
        status_pembayaran: 'lunas',
        nomor_tes: '27-001',
        test_username: 'tes27001',
        test_password: 'PASS1234'
      }];
    }
    var ws = XLSX.utils.json_to_sheet(data);
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Kredensial Tes');
    XLSX.writeFile(wb, 'Template_Kredensial_Tes_KOMPAKBIMA_2027.xlsx');
  }

  async function parseTestCredentialsExcel(file) {
    var XLSX = getXlsx();
    var wb = XLSX.read(await file.arrayBuffer(), { type: 'array' });
    var sheet = wb.Sheets[wb.SheetNames[0]];
    if (!sheet) return [];
    return XLSX.utils.sheet_to_json(sheet, { defval: '' }).map(function (row) {
      return {
        registrationCode: getField(row, ['registrationcode', 'kodependaftaran', 'kode']),
        nomorTes: getField(row, ['nomortes', 'notes', 'noujian']),
        testUsername: getField(row, ['testusername', 'usernametes', 'userujian']),
        testPassword: getField(row, ['testpassword', 'passwordtes', 'passujian'])
      };
    }).filter(function (r) { return Boolean(r.registrationCode); });
  }

  function getDetailScoreMap(p) {
    var map = { bindo: '', ipa: '', mat: '', agama: '' };
    var arr = Array.isArray(p && p.nilaiDetail) ? p.nilaiDetail : [];
    arr.forEach(function (d) {
      if (!d || !d.mapel) return;
      var k = normKey(d.mapel);
      if (k.indexOf('indonesia') !== -1 || k.indexOf('bindo') !== -1) map.bindo = d.nilai;
      else if (k === 'ipa' || k.indexOf('pengetahuanalam') !== -1) map.ipa = d.nilai;
      else if (k.indexOf('matematika') !== -1 || k === 'mat' || k === 'mtk') map.mat = d.nilai;
      else if (k.indexOf('agama') !== -1 || k === 'pai') map.agama = d.nilai;
    });
    return map;
  }

  function downloadRankingsTemplate(participants) {
    var XLSX = getXlsx();
    var data = (participants || []).map(function (p) {
      var sm = getDetailScoreMap(p);
      return {
        registration_code: p.registrationCode,
        nama: p.nama,
        asal_sekolah: p.asalSekolah,
        nomor_tes: p.nomorTes || '',
        peringkat: p.peringkat || '',
        skor_akhir: p.skorAkhir != null ? p.skorAkhir : '',
        golden_ticket: p.goldenTicket ? 'YA' : 'TIDAK',
        nomor_sertifikat: p.nomorSertifikat || '',
        nilai_bahasa_indonesia: sm.bindo,
        nilai_ipa: sm.ipa,
        nilai_matematika: sm.mat,
        nilai_pendidikan_agama: sm.agama
      };
    });
    if (data.length === 0) {
      data = [{
        registration_code: 'KPB-2027-0001',
        nama: 'Contoh Nama Peserta',
        asal_sekolah: 'MI Contoh',
        nomor_tes: '27-001',
        peringkat: 1,
        skor_akhir: 95.5,
        golden_ticket: 'YA',
        nomor_sertifikat: '001/KPB-31/MTsN6.TA/I/2027',
        nilai_bahasa_indonesia: 96,
        nilai_ipa: 94,
        nilai_matematika: 97,
        nilai_pendidikan_agama: 95
      }];
    }
    var ws = XLSX.utils.json_to_sheet(data);
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Peringkat');
    XLSX.writeFile(wb, 'Template_Peringkat_KOMPAKBIMA_2027.xlsx');
  }

  async function parseRankingsExcel(file) {
    var XLSX = getXlsx();
    var wb = XLSX.read(await file.arrayBuffer(), { type: 'array' });
    var sheet = wb.Sheets[wb.SheetNames[0]];
    if (!sheet) return [];
    var out = [];
    XLSX.utils.sheet_to_json(sheet, { defval: '' }).forEach(function (row) {
      var code = getField(row, ['registrationcode', 'kodependaftaran', 'kode']);
      if (!code) return;
      var rankStr = getField(row, ['peringkat', 'rank', 'juara']);
      var scoreStr = getField(row, ['skorakhir', 'nilaiakhir', 'skor']);
      var goldenStr = getField(row, ['goldenticket', 'golden', 'tiket']).toUpperCase();
      var certNoStr = getField(row, ['nomorsertifikat', 'nosertifikat', 'sertifikatno']);

      var sBindo = getField(row, ['nilaibahasaindonesia', 'bahasaindonesia', 'bindo', 'nilaibindo']);
      var sIpa = getField(row, ['nilaiipa', 'ipa']);
      var sMat = getField(row, ['nilaimatematika', 'matematika', 'mtk', 'nilaimtk']);
      var sAgama = getField(row, ['nilaipendidikanagama', 'pendidikanagama', 'nilaiagama', 'agama', 'pai']);

      var nilaiDetail = [];
      if (sBindo !== '') nilaiDetail.push({ mapel: 'Bahasa Indonesia', nilai: isFinite(Number(sBindo)) ? Number(sBindo) : sBindo });
      if (sIpa !== '') nilaiDetail.push({ mapel: 'IPA', nilai: isFinite(Number(sIpa)) ? Number(sIpa) : sIpa });
      if (sMat !== '') nilaiDetail.push({ mapel: 'Matematika', nilai: isFinite(Number(sMat)) ? Number(sMat) : sMat });
      if (sAgama !== '') nilaiDetail.push({ mapel: 'Pendidikan Agama', nilai: isFinite(Number(sAgama)) ? Number(sAgama) : sAgama });

      var peringkat = Number(rankStr);
      var skorAkhir = scoreStr !== '' ? Number(scoreStr) : null;
      var goldenTicket = goldenStr === 'YA' || goldenStr === 'YES' || goldenStr === 'TRUE' || goldenStr === '1' || goldenStr === 'GOLDEN';
      out.push({
        registrationCode: code,
        peringkat: isFinite(peringkat) ? peringkat : 0,
        skorAkhir: skorAkhir !== null && isFinite(skorAkhir) ? skorAkhir : null,
        goldenTicket: goldenTicket,
        nomorSertifikat: certNoStr,
        nilaiDetail: nilaiDetail
      });
    });
    return out;
  }

  function exportAllParticipantsExcel(participants) {
    var XLSX = getXlsx();
    var rows = (participants || []).map(function (p) {
      var sm = getDetailScoreMap(p);
      return {
        registration_code: p.registrationCode,
        jenis: p.registrationType,
        portal_username: p.portalUsername,
        portal_password: p.portalPassword || '',
        nama: p.nama,
        alamat: p.alamat,
        tempat_lahir: p.tempatLahir,
        tanggal_lahir: p.tanggalLahir,
        asal_sekolah: p.asalSekolah,
        penanggung_jawab: p.namaPenanggungJawab,
        no_hp_penanggung_jawab: p.noHpPenanggungJawab,
        bukti_bayar_diunggah: p.hasPaymentProof ? 'YA' : 'BELUM',
        status_pembayaran: p.paymentStatus,
        status_verifikasi: p.verificationStatus,
        nomor_tes: p.nomorTes || '',
        test_username: p.testUsername || '',
        test_password: p.testPassword || '',
        peringkat: p.peringkat || '',
        skor_akhir: p.skorAkhir != null ? p.skorAkhir : '',
        golden_ticket: p.goldenTicket ? 'YA' : 'TIDAK',
        nomor_sertifikat: p.nomorSertifikat || '',
        nilai_bahasa_indonesia: sm.bindo,
        nilai_ipa: sm.ipa,
        nilai_matematika: sm.mat,
        nilai_pendidikan_agama: sm.agama
      };
    });
    var ws = XLSX.utils.json_to_sheet(rows);
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Data KOMPAKBIMA PPDB');
    XLSX.writeFile(wb, 'Ekspor_Data_KOMPAKBIMA_2027_PPDB.xlsx');
  }

  function downloadCollectiveAccountsExcel(receipts, schoolName) {
    var XLSX = getXlsx();
    var rows = (receipts || []).map(function (item, idx) {
      return {
        no: idx + 1,
        nomor_pendaftaran: item.participant.registrationCode,
        nama_peserta: item.participant.nama,
        asal_sekolah: item.participant.asalSekolah,
        username_portal: item.participant.portalUsername,
        password_portal: item.initialPortalPassword
      };
    });
    var ws = XLSX.utils.json_to_sheet(rows);
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Akun Peserta Kolektif');
    var safeSchool = (schoolName || 'Sekolah').replace(/[^a-zA-Z0-9]/g, '_');
    XLSX.writeFile(wb, 'Akun_Peserta_Kolektif_' + safeSchool + '.xlsx');
  }

  global.KompakbimaUtils = {
    appUrl: apiUrl,
    apiFetch: apiFetch,
    escapeHtml: escapeHtml,
    formatTanggalIndonesia: formatTanggalIndonesia,
    formatTtlDisplay: formatTtlDisplay,
    formatWhatsappUrl: formatWhatsappUrl,
    readPaymentProofFile: readPaymentProofFile,
    downloadCoordinatorCredentialPdf: downloadCoordinatorCredentialPdf,
    downloadRegistrationProofPdf: downloadRegistrationProofPdf,
    downloadTestCardPdf: downloadTestCardPdf,
    downloadCertificatePdf: downloadCertificatePdf,
    printCertificateAuto: printCertificateAuto,
    renderCertificatesAsImages: renderCertificatesAsImages,
    resolveCertificateNumber: resolveCertificateNumber,
    downloadKolektifTemplate: downloadKolektifTemplate,
    parseKolektifExcel: parseKolektifExcel,
    downloadTestCredentialsTemplate: downloadTestCredentialsTemplate,
    parseTestCredentialsExcel: parseTestCredentialsExcel,
    downloadRankingsTemplate: downloadRankingsTemplate,
    parseRankingsExcel: parseRankingsExcel,
    exportAllParticipantsExcel: exportAllParticipantsExcel,
    downloadCollectiveAccountsExcel: downloadCollectiveAccountsExcel
  };
})(window);

