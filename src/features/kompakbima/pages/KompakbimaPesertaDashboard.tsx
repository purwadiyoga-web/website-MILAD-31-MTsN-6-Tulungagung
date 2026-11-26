import React, { useCallback, useEffect, useState } from 'react';
import { Link, Navigate } from 'react-router-dom';
import {
  AlertTriangle,
  ArrowLeft,
  Award,
  CheckCircle2,
  Download,
  ExternalLink,
  FileText,
  Lock,
  LogOut,
  Save,
  Upload,
} from 'lucide-react';
import { SiteLayout } from '../../../components/layout/SiteLayout';
import { useKompakbimaAuth } from '../context/KompakbimaAuthContext';
import { downloadRegistrationProofPdf, downloadTestCardPdf } from '../utils/pdfUtils';
import { readPaymentProofFile } from '../utils/fileUtils';
import { formatTtlDisplay } from '../utils/formatters';
import type { AdminParticipantView, ParticipantBiodataInput } from '../types';

export function KompakbimaPesertaDashboard() {
  const { session, pesertaPassword, logout, apiFetch } = useKompakbimaAuth();

  const [participant, setParticipant] = useState<AdminParticipantView | null>(null);
  const [examSettings, setExamSettings] = useState<{
    examLink: string | null;
    examLinkEnabled: boolean;
  }>({ examLink: null, examLinkEnabled: false });

  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');

  const [biodata, setBiodata] = useState<ParticipantBiodataInput>({
    nama: '',
    alamat: '',
    tempatLahir: '',
    tanggalLahir: '',
    asalSekolah: '',
    namaPenanggungJawab: '',
    noHpPenanggungJawab: '',
  });
  const [savingBiodata, setSavingBiodata] = useState(false);
  const [uploadingPayment, setUploadingPayment] = useState(false);

  const loadProfile = useCallback(async () => {
    setLoading(true);
    setError('');
    try {
      const res = await apiFetch<{
        participant: AdminParticipantView;
        examSettings: { examLink: string | null; examLinkEnabled: boolean };
      }>('/api/kompakbima/peserta/me');
      setParticipant(res.participant);
      setExamSettings(res.examSettings);
      setBiodata({
        nama: res.participant.nama,
        alamat: res.participant.alamat,
        tempatLahir: res.participant.tempatLahir,
        tanggalLahir: res.participant.tanggalLahir,
        asalSekolah: res.participant.asalSekolah,
        namaPenanggungJawab: res.participant.namaPenanggungJawab,
        noHpPenanggungJawab: res.participant.noHpPenanggungJawab,
      });
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal memuat data peserta.');
    } finally {
      setLoading(false);
    }
  }, [apiFetch]);

  useEffect(() => {
    if (session?.role === 'peserta') {
      loadProfile();
    }
  }, [session, loadProfile]);

  if (!session || session.role !== 'peserta') {
    return <Navigate to="/kompakbima" replace />;
  }

  const needsRedownloadPdf =
    participant !== null && participant.dataRevision > participant.pdfDownloadedRevision;

  const handleSaveBiodata = async (e: React.FormEvent) => {
    e.preventDefault();
    setSavingBiodata(true);
    setError('');
    setNotice('');
    try {
      const res = await apiFetch<{ participant: AdminParticipantView }>(
        '/api/kompakbima/peserta/me',
        {
          method: 'PATCH',
          body: JSON.stringify(biodata),
        }
      );
      setParticipant(res.participant);
      setNotice(
        `Biodata berhasil diperbarui (Revisi #${res.participant.dataRevision}). Silakan unduh Bukti Pendaftaran terbaru.`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal memperbarui biodata.');
    } finally {
      setSavingBiodata(false);
    }
  };

  const handleUploadPayment = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setUploadingPayment(true);
    setError('');
    setNotice('');
    try {
      const paymentProof = await readPaymentProofFile(file);
      const res = await apiFetch<{ participant: AdminParticipantView }>(
        '/api/kompakbima/peserta/me/payment',
        {
          method: 'POST',
          body: JSON.stringify({ paymentProof }),
        }
      );
      setParticipant(res.participant);
      setNotice('Bukti pembayaran berhasil diunggah. Fitur unduh Nomor Tes kini telah terbuka.');
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal mengunggah bukti pembayaran.');
    } finally {
      setUploadingPayment(false);
    }
  };

  const effectivePesertaPassword = participant?.portalPassword || pesertaPassword || undefined;

  const handleDownloadRegistrationPdf = async () => {
    if (!participant) return;
    downloadRegistrationProofPdf(
      [{ participant, initialPassword: effectivePesertaPassword }],
      `Bukti-Pendaftaran-${participant.registrationCode}-Rev${participant.dataRevision}.pdf`
    );
    setNotice(
      'Bukti Pendaftaran PDF telah diunduh! Cek Notification Bar HP atau folder Download perangkat Anda, lalu cetak untuk dibawa saat Verifikasi Data (19–21 Januari 2027).'
    );
    try {
      const res = await apiFetch<{ participant: AdminParticipantView }>(
        '/api/kompakbima/peserta/me/pdf-downloaded',
        { method: 'POST' }
      );
      setParticipant(res.participant);
    } catch {
      // Non-blocking
    }
  };

  const handleDownloadTestCard = () => {
    if (!participant || !participant.hasPaymentProof) return;
    downloadTestCardPdf([participant], `Nomor-Tes-${participant.registrationCode}.pdf`);
  };

  return (
    <SiteLayout>
      <div className="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
        {/* Top Navigation */}
        <div className="flex flex-wrap items-center justify-between gap-4 mb-6">
          <Link
            to="/kompakbima"
            className="inline-flex items-center gap-1.5 text-xs text-brand-lavender hover:text-brand-mint transition-colors"
          >
            <ArrowLeft className="w-3.5 h-3.5" />
            <span>Kembali ke Portal KOMPAKBIMA</span>
          </Link>

          <button
            type="button"
            onClick={logout}
            className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-surface hover:bg-white/10 border border-white/10 text-xs font-heading font-bold text-white transition-colors"
          >
            <LogOut className="w-3.5 h-3.5" />
            <span>Keluar</span>
          </button>
        </div>

        {loading ? (
          <div className="p-8 rounded-2xl bg-brand-surface/60 border border-white/10 text-sm text-brand-lavender">
            Memuat data peserta...
          </div>
        ) : participant ? (
          <div className="space-y-6">
            {/* Header Summary */}
            <section className="rounded-2xl bg-brand-surface/80 border border-white/10 p-6 sm:p-8">
              <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/10">
                <div>
                  <p className="font-heading text-xs font-bold uppercase tracking-wider text-brand-mint mb-1">
                    Dashboard Peserta · {participant.registrationCode}
                  </p>
                  <h1 className="font-heading font-black text-2xl sm:text-3xl text-white">
                    {participant.nama}
                  </h1>
                  <p className="text-xs text-brand-lavender mt-1">
                    {participant.asalSekolah} · Username Portal:{' '}
                    <span className="font-mono font-bold text-white">
                      {participant.portalUsername}
                    </span>
                    {effectivePesertaPassword && (
                      <>
                        {' '}
                        · Password Portal:{' '}
                        <span className="font-mono font-bold text-brand-mint">
                          {effectivePesertaPassword}
                        </span>
                      </>
                    )}
                  </p>
                </div>

                <div className="flex flex-wrap gap-2.5">
                  <button
                    type="button"
                    onClick={handleDownloadRegistrationPdf}
                    className="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-heading font-bold text-white transition-colors"
                  >
                    <Download className="w-4 h-4 text-brand-mint" />
                    <span>Unduh Bukti Pendaftaran (PDF)</span>
                  </button>

                  <button
                    type="button"
                    disabled={!participant.hasPaymentProof}
                    onClick={handleDownloadTestCard}
                    className="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:bg-white/10 disabled:text-white/40 text-brand-darker text-xs font-heading font-extrabold transition-colors"
                  >
                    {participant.hasPaymentProof ? (
                      <Download className="w-4 h-4" />
                    ) : (
                      <Lock className="w-4 h-4" />
                    )}
                    <span>Unduh Nomor Tes (PDF)</span>
                  </button>
                </div>
              </div>

              {/* 4-Column Status Strip */}
              <div className="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Bukti Pembayaran
                  </p>
                  <p className="text-sm font-bold text-white mt-1">
                    {participant.paymentStatus === 'lunas'
                      ? 'Lunas Terverifikasi'
                      : participant.hasPaymentProof
                      ? 'Menunggu Verifikasi'
                      : 'Belum Diunggah'}
                  </p>
                </div>

                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Verifikasi Data
                  </p>
                  <p className="text-sm font-bold text-white mt-1">
                    {participant.verificationStatus === 'terverifikasi'
                      ? 'Terverifikasi Panitia'
                      : participant.verificationStatus === 'perbaikan'
                      ? 'Perlu Perbaikan'
                      : 'Menunggu (19–21 Jan)'}
                  </p>
                  {participant.verificationNote && (
                    <p className="text-xs text-amber-300 mt-1">{participant.verificationNote}</p>
                  )}
                </div>

                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Nomor &amp; Akun Tes
                  </p>
                  {!participant.hasPaymentProof ? (
                    <p className="text-xs text-amber-300 mt-1">
                      Terkunci: Unggah bukti bayar dulu
                    </p>
                  ) : (
                    <div className="mt-1 space-y-0.5 text-xs">
                      <p className="font-mono font-bold text-brand-mint">
                        No. Tes: {participant.nomorTes || 'Menunggu rilis'}
                      </p>
                      <p className="font-mono text-white/90">
                        User Tes: {participant.testUsername || '-'}
                      </p>
                      <p className="font-mono text-white/90">
                        Pass Tes: {participant.testPassword || '-'}
                      </p>
                    </div>
                  )}
                </div>

                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Peringkat &amp; Golden Ticket
                  </p>
                  {participant.peringkat ? (
                    <div className="mt-1">
                      <p className="text-sm font-bold text-white tabular-nums">
                        Peringkat #{participant.peringkat}
                        {participant.skorAkhir !== null ? ` (Skor ${participant.skorAkhir})` : ''}
                      </p>
                      {participant.goldenTicket && (
                        <p className="text-xs font-bold text-brand-mint inline-flex items-center gap-1 mt-0.5">
                          <Award className="w-3.5 h-3.5" />
                          <span>Peraih Golden Ticket</span>
                        </p>
                      )}
                    </div>
                  ) : (
                    <p className="text-xs text-brand-lavender mt-1">
                      Diumumkan setelah tes 24 Jan 2027
                    </p>
                  )}
                </div>
              </div>
            </section>

            {/* Alerts */}
            {needsRedownloadPdf && (
              <div className="p-4 rounded-xl bg-amber-500/15 border border-amber-400/35 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div className="flex items-start gap-3">
                  <AlertTriangle className="w-5 h-5 text-amber-300 shrink-0 mt-0.5" />
                  <div>
                    <p className="font-heading font-bold text-sm text-white">
                      Wajib Unduh Bukti Pendaftaran Terbaru (Revisi #{participant.dataRevision})
                    </p>
                    <p className="text-xs text-amber-100/90 mt-0.5">
                      Biodata Anda telah diubah. Unduh kembali Bukti Pendaftaran PDF agar dokumen sesuai dengan data terbaru.
                    </p>
                  </div>
                </div>
                <button
                  type="button"
                  onClick={handleDownloadRegistrationPdf}
                  className="px-4 py-2 rounded-lg bg-amber-300 text-brand-darker font-heading font-bold text-xs shrink-0"
                >
                  Unduh PDF Terbaru
                </button>
              </div>
            )}

            {error && (
              <div className="p-3.5 rounded-xl bg-red-500/15 border border-red-400/30 text-xs text-red-200">
                {error}
              </div>
            )}

            {notice && (
              <div className="p-3.5 rounded-xl bg-brand-mint/15 border border-brand-mint/35 text-xs text-brand-mint flex items-center gap-2">
                <CheckCircle2 className="w-4 h-4 shrink-0" />
                <span>{notice}</span>
              </div>
            )}

            {/* Dedicated Panel: Hasil Tes, Peringkat & Status Golden Ticket */}
            <section className="rounded-2xl bg-brand-surface/80 border border-white/10 p-6 sm:p-7">
              <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-white/10">
                <div>
                  <div className="inline-flex items-center gap-2 text-brand-mint text-xs font-heading font-bold uppercase mb-1">
                    <Award className="w-4 h-4" />
                    <span>Hasil Evaluasi &amp; Pemeringkatan KOMPAKBIMA 2027</span>
                  </div>
                  <h2 className="font-heading font-extrabold text-xl text-white">
                    Hasil Tes, Peringkat &amp; Status Golden Ticket
                  </h2>
                  <p className="text-xs text-brand-lavender mt-1">
                    Mata pelajaran yang diujikan: Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama. Kuota pendaftar bebas; peringkat 200 besar hasil kompetisi mendapatkan Golden Ticket.
                  </p>
                </div>

                <div>
                  {participant.goldenTicket ? (
                    <span className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-mint text-brand-darker font-heading font-extrabold text-xs uppercase">
                      <Award className="w-4 h-4" />
                      <span>Lolos Golden Ticket (Top 200)</span>
                    </span>
                  ) : participant.peringkat ? (
                    <span className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/15 text-white font-heading font-bold text-xs">
                      <span>Peserta Terperingkat · Non-Golden Ticket</span>
                    </span>
                  ) : (
                    <span className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-darker border border-white/15 text-brand-lavender font-heading font-bold text-xs">
                      <span>Menunggu Rilis Hasil Tes</span>
                    </span>
                  )}
                </div>
              </div>

              <div className="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div className="p-4 rounded-xl bg-brand-darker/70 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Skor Akhir Tes
                  </p>
                  <p className="font-heading font-black text-2xl text-white tabular-nums mt-1">
                    {participant.skorAkhir !== null ? participant.skorAkhir : '-'}
                  </p>
                  <p className="text-xs text-brand-lavender mt-0.5">
                    {participant.skorAkhir !== null
                      ? 'Akumulasi nilai 4 mata pelajaran'
                      : 'Diisi panitia setelah tes 24 Jan 2027'}
                  </p>
                </div>

                <div className="p-4 rounded-xl bg-brand-darker/70 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Peringkat Peserta
                  </p>
                  <p className="font-heading font-black text-2xl text-brand-mint tabular-nums mt-1">
                    {participant.peringkat ? `#${participant.peringkat}` : '-'}
                  </p>
                  <p className="text-xs text-brand-lavender mt-0.5">
                    {participant.peringkat
                      ? 'Peringkat resmi seluruh peserta'
                      : 'Menunggu rekap nilai panitia'}
                  </p>
                </div>

                <div className="p-4 rounded-xl bg-brand-darker/70 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Status Golden Ticket
                  </p>
                  <p
                    className={`font-heading font-extrabold text-lg mt-1 ${
                      participant.goldenTicket ? 'text-brand-mint' : 'text-white'
                    }`}
                  >
                    {participant.goldenTicket
                      ? 'DITERIMA (TOP 200)'
                      : participant.peringkat
                      ? 'Belum Masuk Top 200'
                      : 'Belum Diumumkan'}
                  </p>
                  <p className="text-xs text-brand-lavender mt-0.5">
                    {participant.goldenTicket
                      ? 'Selamat! Anda termasuk peringkat 200 besar penerima Golden Ticket.'
                      : 'Diberikan kepada peringkat 200 besar hasil tes.'}
                  </p>
                </div>
              </div>
            </section>

            {/* Main 2-column grid */}
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
              {/* Left: Edit Biodata */}
              <div className="lg:col-span-7 rounded-2xl bg-brand-surface/70 border border-white/10 p-6">
                <div className="flex items-center gap-2 text-brand-mint text-xs font-heading font-bold uppercase mb-1">
                  <FileText className="w-4 h-4" />
                  <span>Perbaikan Biodata Peserta</span>
                </div>
                <h2 className="font-heading font-bold text-lg text-white mb-1">
                  Data Diri Terdaftar (Revisi #{participant.dataRevision})
                </h2>
                <p className="text-xs text-brand-lavender mb-4">
                  TTL tercatat saat ini: {formatTtlDisplay(participant.tempatLahir, participant.tanggalLahir)}
                </p>

                <form onSubmit={handleSaveBiodata} className="space-y-4">
                  <div>
                    <label className="block text-xs font-heading font-bold text-white/85 mb-1">
                      Nama Lengkap
                    </label>
                    <input
                      type="text"
                      required
                      value={biodata.nama}
                      onChange={(e) => setBiodata({ ...biodata, nama: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-heading font-bold text-white/85 mb-1">
                        Tempat Lahir
                      </label>
                      <input
                        type="text"
                        required
                        value={biodata.tempatLahir}
                        onChange={(e) => setBiodata({ ...biodata, tempatLahir: e.target.value })}
                        className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-heading font-bold text-white/85 mb-1">
                        Tanggal Lahir
                      </label>
                      <input
                        type="date"
                        required
                        value={biodata.tanggalLahir}
                        onChange={(e) => setBiodata({ ...biodata, tanggalLahir: e.target.value })}
                        className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white [color-scheme:dark] focus:outline-none focus:border-brand-mint"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/85 mb-1">
                      Alamat Lengkap
                    </label>
                    <input
                      type="text"
                      required
                      value={biodata.alamat}
                      onChange={(e) => setBiodata({ ...biodata, alamat: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/85 mb-1">
                      Asal Sekolah
                    </label>
                    <input
                      type="text"
                      required
                      value={biodata.asalSekolah}
                      onChange={(e) => setBiodata({ ...biodata, asalSekolah: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-heading font-bold text-white/85 mb-1">
                        Nama Orang Tua / Guru PJ
                      </label>
                      <input
                        type="text"
                        required
                        value={biodata.namaPenanggungJawab}
                        onChange={(e) =>
                          setBiodata({ ...biodata, namaPenanggungJawab: e.target.value })
                        }
                        className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-heading font-bold text-white/85 mb-1">
                        No. HP Orang Tua / Guru PJ
                      </label>
                      <input
                        type="tel"
                        required
                        value={biodata.noHpPenanggungJawab}
                        onChange={(e) =>
                          setBiodata({ ...biodata, noHpPenanggungJawab: e.target.value })
                        }
                        className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                      />
                    </div>
                  </div>

                  <button
                    type="submit"
                    disabled={savingBiodata}
                    className="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-60 text-brand-darker font-heading font-extrabold text-xs uppercase"
                  >
                    <Save className="w-4 h-4" />
                    <span>{savingBiodata ? 'Menyimpan...' : 'Simpan Perubahan Data'}</span>
                  </button>
                </form>
              </div>

              {/* Right: Payment Proof + Exam Link */}
              <div className="lg:col-span-5 space-y-6">
                {/* Payment Upload */}
                <div className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6">
                  <div className="flex items-center gap-2 text-brand-mint text-xs font-heading font-bold uppercase mb-1">
                    <Upload className="w-4 h-4" />
                    <span>Bukti Pembayaran (Rp 25.000)</span>
                  </div>
                  <h2 className="font-heading font-bold text-lg text-white mb-2">
                    Unggah Bukti Transfer / Bayar
                  </h2>
                  <p className="text-xs text-brand-lavender leading-relaxed mb-4">
                    Unduhan Nomor Tes hanya terbuka setelah bukti pembayaran diunggah (format JPG, PNG, atau PDF maks. 2,5 MB).
                  </p>

                  {participant.hasPaymentProof && (
                    <div className="mb-4 p-3 rounded-xl bg-brand-darker/70 border border-brand-mint/30">
                      <p className="text-xs font-semibold text-brand-mint">
                        Terunggah: {participant.paymentProofFileName}
                      </p>
                      {participant.paymentProofDataUrl?.startsWith('data:image/') && (
                        <img
                          src={participant.paymentProofDataUrl}
                          alt="Pratinjau bukti pembayaran"
                          className="mt-2 max-h-40 rounded-lg object-contain border border-white/10"
                        />
                      )}
                    </div>
                  )}

                  <input
                    type="file"
                    accept="image/jpeg,image/png,application/pdf"
                    disabled={uploadingPayment}
                    onChange={handleUploadPayment}
                    className="w-full px-3 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-xs text-brand-lavender file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-brand-mint file:text-brand-darker file:font-bold"
                  />
                </div>

                {/* Exam Link Box (ONLY for student dashboard) */}
                <div className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6">
                  <p className="text-xs font-heading font-bold uppercase text-brand-mint mb-1">
                    Pelaksanaan Tes · 24 Januari 2027
                  </p>
                  <h2 className="font-heading font-bold text-lg text-white mb-2">
                    Akses Link Ujian KOMPAKBIMA
                  </h2>
                  <p className="text-xs text-brand-lavender leading-relaxed mb-4">
                    Gunakan Username Tes dan Password Tes (berbeda dari login portal ini) saat memasuki ruang ujian online.
                  </p>

                  {examSettings.examLinkEnabled &&
                  examSettings.examLink &&
                  (examSettings.examLink.startsWith('https://') ||
                    examSettings.examLink.startsWith('http://')) ? (
                    <a
                      href={examSettings.examLink}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs uppercase"
                    >
                      <span>Buka Link Ujian Sekarang</span>
                      <ExternalLink className="w-4 h-4" />
                    </a>
                  ) : (
                    <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10 flex items-center gap-3 text-xs text-brand-lavender">
                      <Lock className="w-4 h-4 text-brand-mint shrink-0" />
                      <span>
                        Link ujian akan dibuka oleh panitia saat jadwal pelaksanaan tes dimulai.
                      </span>
                    </div>
                  )}
                </div>
              </div>
            </div>
          </div>
        ) : null}
      </div>
    </SiteLayout>
  );
}
