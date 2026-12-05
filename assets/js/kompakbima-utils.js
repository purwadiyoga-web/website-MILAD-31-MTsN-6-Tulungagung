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
        '• Verifikasi Data: 19 – 21 Januari 2027 (08.00–12.00 WIB, bawa print out ini) | Tryout: Minggu, 24 Jan 2027 (07.30 WIB).',
        '• Mata Pelajaran Diujikan: Bahasa Indonesia, IPA, Matematika, dan Agama.',
        '• 200 Golden Tiket: Peringkat terbaik lolos seleksi ujian tulis SPMB; pengumuman hasil Minggu, 24 Jan 2027 (12.00 WIB).',
        '• Syarat Nomor Tes & Perubahan Data: Nomor Tes terbit setelah unggah Bukti Bayar; cetak ulang jika mengubah biodata.'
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
      doc.text('3. Peringkat 200 besar hasil kompetisi berhak mendapatkan Golden Ticket (diumumkan melalui akun masing-masing).', 16, y + 17);

      if ((partnerLogo && partnerLogo.dataUrl) || partnerName) {
        var boxY = y + 25;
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

  function downloadRankingsTemplate(participants) {
    var XLSX = getXlsx();
    var data = (participants || []).map(function (p) {
      return {
        registration_code: p.registrationCode,
        nama: p.nama,
        asal_sekolah: p.asalSekolah,
        nomor_tes: p.nomorTes || '',
        peringkat: p.peringkat || '',
        skor_akhir: p.skorAkhir != null ? p.skorAkhir : '',
        golden_ticket: p.goldenTicket ? 'YA' : 'TIDAK'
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
        golden_ticket: 'YA'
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
      var scoreStr = getField(row, ['skorakhir', 'nilai', 'skor']);
      var goldenStr = getField(row, ['goldenticket', 'golden', 'tiket']).toUpperCase();
      var peringkat = Number(rankStr);
      var skorAkhir = scoreStr !== '' ? Number(scoreStr) : null;
      var goldenTicket = goldenStr === 'YA' || goldenStr === 'YES' || goldenStr === 'TRUE' || goldenStr === '1'
        || (isFinite(peringkat) && peringkat >= 1 && peringkat <= 200 && goldenStr === '');
      out.push({
        registrationCode: code,
        peringkat: isFinite(peringkat) ? peringkat : 0,
        skorAkhir: skorAkhir !== null && isFinite(skorAkhir) ? skorAkhir : null,
        goldenTicket: goldenTicket
      });
    });
    return out;
  }

  function exportAllParticipantsExcel(participants) {
    var XLSX = getXlsx();
    var rows = (participants || []).map(function (p) {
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
        golden_ticket: p.goldenTicket ? 'YA' : 'TIDAK'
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

