import { jsPDF } from 'jspdf';
import type { KompakbimaParticipantPublic } from '../types';
import { formatTanggalIndonesia, formatTtlDisplay } from './formatters';

export interface RegistrationPdfItem {
  participant: KompakbimaParticipantPublic;
  initialPassword?: string;
}

export interface CollectivePdfHeaderInfo {
  namaGuru: string;
  asalSekolah: string;
  noHpGuru: string;
  coordinatorUsername: string;
  coordinatorPassword?: string;
}

function drawDocumentHeader(doc: jsPDF, title: string, subtitle: string) {
  doc.setFillColor(30, 19, 56);
  doc.rect(0, 0, 210, 34, 'F');
  doc.setFillColor(40, 208, 138);
  doc.rect(0, 34, 210, 2, 'F');

  doc.setTextColor(40, 208, 138);
  doc.setFont('helvetica', 'bold');
  doc.setFontSize(9);
  doc.text('MILAD KE-31 MTs NEGERI 6 TULUNGAGUNG · KOMPAKBIMA 2027', 16, 12);

  doc.setTextColor(255, 255, 255);
  doc.setFontSize(16);
  doc.text(title, 16, 22);

  doc.setFont('helvetica', 'normal');
  doc.setFontSize(9);
  doc.setTextColor(210, 205, 230);
  doc.text(subtitle, 16, 29);
}

function drawRow(doc: jsPDF, label: string, value: string, y: number): number {
  doc.setFont('helvetica', 'bold');
  doc.setFontSize(9.5);
  doc.setTextColor(75, 85, 99);
  doc.text(label, 16, y);

  doc.setFont('helvetica', 'normal');
  doc.setTextColor(17, 24, 39);
  const lines = doc.splitTextToSize(value || '-', 118) as string[];
  doc.text(lines, 74, y);
  return y + Math.max(7, lines.length * 5.2 + 1.5);
}

function drawCoordinatorCredentialPage(
  doc: jsPDF,
  header: CollectivePdfHeaderInfo,
  totalParticipants: number,
  pageNumberLabel: string
): void {
  drawDocumentHeader(
    doc,
    'KREDENSIAL LOGIN GURU PENANGGUNG JAWAB',
    'Pendaftaran Kolektif Sekolah · Portal KOMPAKBIMA MILAD Ke-31 MTsN 6 Tulungagung'
  );

  let y = 50;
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
  y = drawRow(doc, 'Jumlah Peserta', `${totalParticipants} Siswa Terdaftar`, y);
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
  doc.text(`Username Koordinator : ${header.coordinatorUsername}`, 18, y + 17);
  doc.text(
    `Password Koordinator  : ${
      header.coordinatorPassword || '(Gunakan password saat pendaftaran kolektif)'
    }`,
    18,
    y + 25
  );

  doc.setFont('helvetica', 'normal');
  doc.setFontSize(8.5);
  doc.setTextColor(6, 95, 70);
  doc.text(
    'Gunakan akun ini untuk mengelola biodata peserta sekolah, unggah bukti pembayaran kolektif, & unduh Nomor Tes.',
    18,
    y + 33.5
  );

  y += 48;
  doc.setFillColor(254, 243, 199);
  doc.roundedRect(14, y, 182, 24, 2.5, 2.5, 'F');
  doc.setFont('helvetica', 'bold');
  doc.setFontSize(9);
  doc.setTextColor(146, 64, 14);
  doc.text('CATATAN PENTING PENANGGUNG JAWAB:', 18, y + 7);
  doc.setFont('helvetica', 'normal');
  doc.setFontSize(8.3);
  doc.text(
    '1. Halaman ini khusus berisi kredensial akun Guru Penanggung Jawab (terpisah dari lembar bukti siswa di halaman berikutnya).',
    18,
    y + 13
  );
  doc.text(
    '2. Bagikan lembar Bukti Pendaftaran pada halaman selanjutnya kepada masing-masing siswa untuk Verifikasi Data & akses ujian.',
    18,
    y + 18.5
  );

  doc.setFont('helvetica', 'normal');
  doc.setFontSize(8);
  doc.setTextColor(107, 114, 128);
  doc.text(
    `Dicetak pada: ${new Date().toLocaleString('id-ID')} · ${pageNumberLabel}`,
    16,
    284
  );
}

export function downloadCoordinatorCredentialPdf(
  header: CollectivePdfHeaderInfo,
  totalParticipants: number,
  fileName?: string
): void {
  const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
  drawCoordinatorCredentialPage(doc, header, totalParticipants, 'Halaman 1/1');
  const safeSchool = header.asalSekolah.replace(/[^a-zA-Z0-9]/g, '_') || 'Sekolah';
  doc.save(fileName || `Kredensial-Koordinator-KOMPAKBIMA-${safeSchool}.pdf`);
}

export function downloadRegistrationProofPdf(
  items: RegistrationPdfItem[],
  fileName: string,
  collectiveHeader?: CollectivePdfHeaderInfo
): void {
  if (items.length === 0) return;

  const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
  const hasSeparateCoordPage = Boolean(collectiveHeader);
  const totalPages = hasSeparateCoordPage ? items.length + 1 : items.length;

  if (collectiveHeader) {
    drawCoordinatorCredentialPage(
      doc,
      collectiveHeader,
      items.length,
      `Halaman 1/${totalPages}`
    );
  }

  items.forEach((item, index) => {
    if (hasSeparateCoordPage || index > 0) {
      doc.addPage();
    }

    const pageNum = hasSeparateCoordPage ? index + 2 : index + 1;
    const p = item.participant;
    drawDocumentHeader(
      doc,
      'BUKTI PENDAFTARAN PESERTA KOMPAKBIMA',
      'Jl. Raya Dahlia No. 36, Karangrejo, Tulungagung · Mapel: B. Indonesia, IPA, Matematika, Agama'
    );

    let y = 48;

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(12);
    doc.setTextColor(30, 19, 56);
    doc.text(
      `Nomor Pendaftaran: ${p.registrationCode}   (Revisi Data #${p.dataRevision})`,
      16,
      y
    );
    y += 8;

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
        ? p.paymentStatus === 'lunas'
          ? 'Lunas & Terverifikasi (Rp 25.000)'
          : 'Bukti Pembayaran Diunggah (Menunggu Verifikasi)'
        : 'Belum Mengunggah Bukti Pembayaran (Rp 25.000)',
      y
    );
    y = drawRow(
      doc,
      'Status Verifikasi',
      p.verificationStatus === 'terverifikasi'
        ? 'Terverifikasi Panitia'
        : p.verificationStatus === 'perbaikan'
        ? 'Perlu Perbaikan Data'
        : 'Menunggu Jadwal Verifikasi (19–21 Januari 2027)',
      y
    );

    y += 4;
    doc.setFillColor(236, 253, 245);
    doc.roundedRect(14, y, 182, item.initialPassword ? 30 : 22, 2, 2, 'F');
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(9.5);
    doc.setTextColor(6, 95, 70);
    doc.text('INFORMASI LOGIN AKUN PORTAL (/kompakbima) — HARAP DISIMPAN', 18, y + 6.5);

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(10);
    doc.setTextColor(17, 24, 39);
    doc.text(`Nomor Pendaftaran: ${p.registrationCode}`, 18, y + 13);
    doc.text(`Username: ${p.portalUsername}`, 95, y + 13);

    if (item.initialPassword) {
      doc.text(`Password: ${item.initialPassword}`, 18, y + 19.5);
      doc.setFont('helvetica', 'normal');
      doc.setFontSize(8.2);
      doc.setTextColor(6, 95, 70);
      doc.text(
        'Akun ini digunakan untuk unggah bukti bayar, perbaikan data, akses ujian, & pengumuman hasil tes/Golden Ticket.',
        18,
        y + 25.5
      );
      y += 35;
    } else {
      doc.setFont('helvetica', 'normal');
      doc.setFontSize(8.2);
      doc.setTextColor(6, 95, 70);
      doc.text(
        'Gunakan akun portal ini untuk unggah bukti bayar, akses ujian, & melihat pengumuman hasil tes/Golden Ticket.',
        18,
        y + 18.5
      );
      y += 27;
    }

    // Highlighted Important Warning Box
    doc.setFillColor(254, 243, 199);
    doc.roundedRect(14, y, 182, 18, 2, 2, 'F');
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(8.5);
    doc.setTextColor(146, 64, 14);
    doc.text(
      'PERINGATAN PENTING — JANGAN SAMPAI HILANG & WAJIB DICETAK!',
      18,
      y + 5.5
    );
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8);
    doc.text(
      '1. Simpan lembar ini baik-baik karena memuat akun login & pengumuman hasil kompetensi ada di dalam akun tersebut.',
      18,
      y + 10.5
    );
    doc.text(
      '2. CETAK Bukti Pendaftaran ini untuk dibawa saat Verifikasi Data pada tanggal 19 – 21 Januari 2027.',
      18,
      y + 15
    );
    y += 23;

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(8.8);
    doc.setTextColor(30, 19, 56);
    doc.text('Keterangan & Jadwal Resmi KOMPAKBIMA 2027:', 16, y);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8.1);
    doc.setTextColor(75, 85, 99);
    const notes = [
      '• Pendaftaran: 7 – 16 Januari 2027 (ditutup pukul 12.00 WIB) | Biaya: Rp 25.000 | Kuota Pendaftar: Bebas.',
      '• Verifikasi Data: 19 – 21 Januari 2027 (bawa cetakan Bukti Pendaftaran ini) | Pelaksanaan Tes: Minggu, 24 Januari 2027.',
      '• Mata Pelajaran Diujikan: Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama.',
      '• Penghargaan Golden Ticket: Peserta peringkat 200 besar hasil tes berhak mendapatkan Golden Ticket (via akun).',
      '• Syarat Nomor Tes & Perubahan Data: Nomor Tes terbit setelah unggah Bukti Bayar; cetak ulang jika mengubah biodata.',
    ];
    notes.forEach((line, idx) => {
      doc.text(line, 16, y + 5 + idx * 4.5);
    });

    doc.setFontSize(8);
    doc.text(
      `Dicetak pada: ${new Date().toLocaleString('id-ID')} · Halaman ${pageNum}/${totalPages}`,
      16,
      284
    );
  });

  doc.save(fileName);
}

export function downloadTestCardPdf(
  participants: KompakbimaParticipantPublic[],
  fileName: string
): void {
  const eligible = participants.filter((p) => p.hasPaymentProof);
  if (eligible.length === 0) {
    throw new Error('Nomor Tes baru dapat diunduh setelah Bukti Pembayaran diunggah.');
  }

  const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

  eligible.forEach((p, index) => {
    if (index > 0) doc.addPage();

    drawDocumentHeader(
      doc,
      'KARTU & NOMOR TES PESERTA KOMPAKBIMA',
      'Tes Pelaksanaan: Minggu, 24 Januari 2027 · Bahasa Indonesia, IPA, Matematika, Pendidikan Agama'
    );

    let y = 48;
    doc.setFillColor(243, 244, 246);
    doc.roundedRect(14, y - 4, 182, 28, 2, 2, 'F');

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(10);
    doc.setTextColor(75, 85, 99);
    doc.text('NOMOR TES PESERTA', 18, y + 3);

    doc.setFontSize(20);
    doc.setTextColor(30, 19, 56);
    doc.text(p.nomorTes || `MENUNGGU-RILS (${p.registrationCode})`, 18, y + 13);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(9);
    doc.setTextColor(55, 65, 81);
    doc.text(
      `Username Tes: ${p.testUsername || 'Belum diunggah panitia'}   |   Password Tes: ${
        p.testPassword || 'Belum diunggah panitia'
      }`,
      18,
      y + 20
    );

    y += 34;
    y = drawRow(doc, 'Kode Pendaftaran', p.registrationCode, y);
    y = drawRow(doc, 'Nama Peserta', p.nama, y);
    y = drawRow(
      doc,
      'Tempat, Tgl Lahir',
      formatTtlDisplay(p.tempatLahir, p.tanggalLahir),
      y
    );
    y = drawRow(doc, 'Asal Sekolah', p.asalSekolah, y);
    y = drawRow(doc, 'Ortu / Guru PJ', `${p.namaPenanggungJawab} (${p.noHpPenanggungJawab})`, y);
    y = drawRow(
      doc,
      'Status Pembayaran',
      p.paymentStatus === 'lunas' ? 'Lunas Terverifikasi' : 'Bukti Pembayaran Diterima (Menunggu Verifikasi)',
      y
    );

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
    doc.text(
      '3. Peringkat 200 besar hasil kompetisi berhak mendapatkan Golden Ticket (diumumkan melalui akun masing-masing).',
      16,
      y + 17
    );
  });

  doc.save(fileName);
}
