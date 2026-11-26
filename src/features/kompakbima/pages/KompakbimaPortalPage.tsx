import React, { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import {
  ArrowLeft,
  ArrowRight,
  CheckCircle2,
  Download,
  FileSpreadsheet,
  KeyRound,
  LogIn,
  Shield,
  Upload,
  UserPlus,
  Users,
} from 'lucide-react';
import { SiteLayout } from '../../../components/layout/SiteLayout';
import { EventLineArtIcon } from '../../../components/icons/EventIcons';
import { useKompakbimaAuth } from '../context/KompakbimaAuthContext';
import {
  downloadCollectiveAccountsExcel,
  downloadKolektifTemplate,
  parseKolektifExcel,
} from '../utils/excelUtils';
import {
  downloadCoordinatorCredentialPdf,
  downloadRegistrationProofPdf,
} from '../utils/pdfUtils';
import { readPaymentProofFile } from '../utils/fileUtils';
import { formatTtlDisplay } from '../utils/formatters';
import type {
  KompakbimaCoordinatorPublic,
  KompakbimaSettingsPublic,
  ParticipantBiodataInput,
  PaymentProofPayload,
  RegisteredParticipantReceipt,
} from '../types';

type PortalTab = 'login' | 'mandiri' | 'kolektif';

const EMPTY_BIODATA: ParticipantBiodataInput = {
  nama: '',
  alamat: '',
  tempatLahir: '',
  tanggalLahir: '',
  asalSekolah: '',
  namaPenanggungJawab: '',
  noHpPenanggungJawab: '',
};

export function KompakbimaPortalPage() {
  const navigate = useNavigate();
  const {
    session,
    setSession,
    setPesertaPassword,
    setCoordinatorPassword,
    rememberIssuedPasswords,
    apiFetch,
  } = useKompakbimaAuth();

  const [activeTab, setActiveTab] = useState<PortalTab>('login');
  const [showRegisterChoices, setShowRegisterChoices] = useState(false);
  const [settings, setSettings] = useState<KompakbimaSettingsPublic | null>(null);

  // Login state
  const [loginUsername, setLoginUsername] = useState('');
  const [loginPassword, setLoginPassword] = useState('');
  const [loginError, setLoginError] = useState('');
  const [loginLoading, setLoginLoading] = useState(false);

  // Mandiri registration state
  const [mandiriForm, setMandiriForm] = useState<ParticipantBiodataInput>(EMPTY_BIODATA);
  const [mandiriProof, setMandiriProof] = useState<PaymentProofPayload | null>(null);
  const [mandiriError, setMandiriError] = useState('');
  const [mandiriLoading, setMandiriLoading] = useState(false);
  const [mandiriSuccess, setMandiriSuccess] = useState<RegisteredParticipantReceipt | null>(null);

  // Kolektif registration state
  const [namaGuru, setNamaGuru] = useState('');
  const [asalSekolahKoor, setAsalSekolahKoor] = useState('');
  const [noHpGuru, setNoHpGuru] = useState('');
  const [preferredUsername, setPreferredUsername] = useState('');
  const [customPassword, setCustomPassword] = useState('');
  const [kolektifRows, setKolektifRows] = useState<ParticipantBiodataInput[]>([]);
  const [kolektifFileName, setKolektifFileName] = useState('');
  const [kolektifParseErrors, setKolektifParseErrors] = useState<string[]>([]);
  const [kolektifError, setKolektifError] = useState('');
  const [kolektifLoading, setKolektifLoading] = useState(false);
  const [kolektifSuccess, setKolektifSuccess] = useState<{
    coordinator: KompakbimaCoordinatorPublic;
    coordinatorUsername: string;
    coordinatorPassword: string;
    receipts: RegisteredParticipantReceipt[];
  } | null>(null);

  useEffect(() => {
    window.scrollTo({ top: 0 });
    apiFetch<KompakbimaSettingsPublic>('/api/kompakbima/settings')
      .then(setSettings)
      .catch(() => {
        // Fallback defaults if settings temporarily unreachable
      });
  }, [apiFetch]);

  const handleContinueSession = () => {
    if (!session) return;
    if (session.role === 'peserta') navigate('/kompakbima/peserta');
    if (session.role === 'koordinator') navigate('/kompakbima/koordinator');
    if (session.role === 'admin') navigate('/kompakbima/admin');
  };

  const handleLoginSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoginError('');
    setLoginLoading(true);
    try {
      const res = await apiFetch<{
        token: string;
        role: 'peserta' | 'koordinator';
      }>('/api/kompakbima/login', {
        method: 'POST',
        body: JSON.stringify({
          username: loginUsername,
          password: loginPassword,
        }),
      });
      setSession({ token: res.token, role: res.role });
      if (res.role === 'koordinator') {
        setCoordinatorPassword(loginPassword);
      } else {
        setPesertaPassword(loginPassword);
      }
      navigate(res.role === 'koordinator' ? '/kompakbima/koordinator' : '/kompakbima/peserta');
    } catch (err) {
      setLoginError(err instanceof Error ? err.message : 'Gagal masuk ke portal.');
    } finally {
      setLoginLoading(false);
    }
  };

  const handleMandiriProofChange = async (e: React.ChangeEvent<HTMLInputElement>) => {
    setMandiriError('');
    const file = e.target.files?.[0];
    if (!file) {
      setMandiriProof(null);
      return;
    }
    try {
      const payload = await readPaymentProofFile(file);
      setMandiriProof(payload);
    } catch (err) {
      setMandiriProof(null);
      setMandiriError(err instanceof Error ? err.message : 'File bukti pembayaran tidak valid.');
    }
  };

  const handleMandiriSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setMandiriError('');
    setMandiriLoading(true);
    try {
      const res = await apiFetch<{
        token: string;
        role: 'peserta';
        receipt: RegisteredParticipantReceipt;
      }>('/api/kompakbima/register/mandiri', {
        method: 'POST',
        body: JSON.stringify({
          biodata: mandiriForm,
          paymentProof: mandiriProof,
        }),
      });
      setSession({ token: res.token, role: 'peserta' });
      setPesertaPassword(res.receipt.initialPortalPassword);
      setMandiriSuccess(res.receipt);
      downloadRegistrationProofPdf(
        [
          {
            participant: res.receipt.participant,
            initialPassword: res.receipt.initialPortalPassword,
          },
        ],
        `Bukti-Pendaftaran-${res.receipt.participant.registrationCode}.pdf`
      );
    } catch (err) {
      setMandiriError(err instanceof Error ? err.message : 'Gagal mendaftarkan peserta.');
    } finally {
      setMandiriLoading(false);
    }
  };

  const handleKolektifFileChange = async (e: React.ChangeEvent<HTMLInputElement>) => {
    setKolektifError('');
    setKolektifParseErrors([]);
    const file = e.target.files?.[0];
    if (!file) return;

    setKolektifFileName(file.name);
    const parsed = await parseKolektifExcel(file, asalSekolahKoor, namaGuru, noHpGuru);
    setKolektifRows(parsed.rows);
    setKolektifParseErrors(parsed.errors);
  };

  const handleKolektifSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setKolektifError('');
    if (kolektifRows.length === 0) {
      setKolektifError('Silakan unggah file .xlsx peserta yang valid terlebih dahulu.');
      return;
    }
    setKolektifLoading(true);
    try {
      const res = await apiFetch<{
        token: string;
        role: 'koordinator';
        coordinator: KompakbimaCoordinatorPublic;
        coordinatorUsername: string;
        coordinatorPassword: string;
        receipts: RegisteredParticipantReceipt[];
      }>('/api/kompakbima/register/kolektif', {
        method: 'POST',
        body: JSON.stringify({
          namaGuru,
          asalSekolah: asalSekolahKoor,
          noHpGuru,
          preferredUsername,
          customPassword,
          rows: kolektifRows,
        }),
      });
      setSession({ token: res.token, role: 'koordinator' });
      setCoordinatorPassword(res.coordinatorPassword);
      rememberIssuedPasswords(
        res.receipts.map((r) => ({
          participantId: r.participant.id,
          password: r.initialPortalPassword,
        }))
      );
      setKolektifSuccess(res);

      // Auto-download collective PDF proof for every participant immediately
      downloadRegistrationProofPdf(
        res.receipts.map((r) => ({
          participant: r.participant,
          initialPassword: r.initialPortalPassword,
        })),
        `Bukti-Pendaftaran-Kolektif-${res.coordinator.asalSekolah.replace(/[^a-zA-Z0-9]/g, '_')}.pdf`,
        {
          namaGuru: res.coordinator.namaGuru,
          asalSekolah: res.coordinator.asalSekolah,
          noHpGuru: res.coordinator.noHpGuru,
          coordinatorUsername: res.coordinatorUsername,
          coordinatorPassword: res.coordinatorPassword,
        }
      );
    } catch (err) {
      setKolektifError(err instanceof Error ? err.message : 'Gagal mendaftarkan peserta kolektif.');
    } finally {
      setKolektifLoading(false);
    }
  };

  return (
    <SiteLayout>
      <div className="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
        {/* Breadcrumb + Admin Link */}
        <div className="flex flex-wrap items-center justify-between gap-4 mb-6">
          <nav aria-label="Breadcrumb">
            <ol className="flex items-center gap-2 text-xs text-brand-lavender">
              <li>
                <Link to="/" className="hover:text-brand-mint transition-colors inline-flex items-center gap-1.5">
                  <ArrowLeft className="w-3.5 h-3.5" />
                  <span>Beranda</span>
                </Link>
              </li>
              <li aria-hidden="true">/</li>
              <li className="text-white font-semibold" aria-current="page">
                Portal KOMPAKBIMA
              </li>
            </ol>
          </nav>

          <Link
            to="/kompakbima/admin"
            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-brand-surface/80 hover:bg-brand-surface border border-white/10 text-xs font-heading font-semibold text-brand-lavender hover:text-brand-mint transition-colors"
          >
            <Shield className="w-3.5 h-3.5" />
            <span>Panel Admin Panitia</span>
          </Link>
        </div>

        {/* Hero Overview */}
        <section className="rounded-2xl bg-brand-surface/80 border border-white/10 p-6 sm:p-8 mb-8">
          <div className="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div className="flex items-start gap-4">
              <div className="w-16 h-16 rounded-2xl bg-brand-darker/80 border border-white/10 flex items-center justify-center text-brand-mint shrink-0">
                <EventLineArtIcon iconKey="kompakbima" className="w-12 h-12" />
              </div>
              <div>
                <p className="font-heading text-xs font-bold tracking-[0.14em] uppercase text-brand-mint mb-1">
                  MILAD Ke-31 MTsN 6 Tulungagung
                </p>
                <h1 className="font-heading font-black text-2xl sm:text-4xl text-white tracking-tight">
                  Portal KOMPAKBIMA 2027
                </h1>
                <p className="text-sm text-brand-lavender mt-1.5 max-w-2xl leading-relaxed">
                  Kompetensi Akademik Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama. Mendukung pendaftaran Mandiri maupun Kolektif sekolah (.xlsx).
                </p>
              </div>
            </div>

            {session && (
              <button
                type="button"
                onClick={handleContinueSession}
                className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase shrink-0"
              >
                <span>Buka Dashboard Aktif</span>
                <ArrowRight className="w-4 h-4" />
              </button>
            )}
          </div>

          {/* 4-Column Schedule Strip */}
          <div className="mt-6 pt-6 border-t border-white/10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            <div className="p-3.5 rounded-xl bg-brand-darker/60 border border-white/10">
              <p className="text-[11px] font-heading font-bold text-brand-mint uppercase">Pendaftaran</p>
              <p className="text-sm font-bold text-white mt-0.5 tabular-nums">7 – 16 Januari 2027</p>
              <p className="text-xs text-brand-lavender">Ditutup pukul 12.00 WIB</p>
            </div>
            <div className="p-3.5 rounded-xl bg-brand-darker/60 border border-white/10">
              <p className="text-[11px] font-heading font-bold text-brand-mint uppercase">Verifikasi Data</p>
              <p className="text-sm font-bold text-white mt-0.5 tabular-nums">19 – 21 Januari 2027</p>
              <p className="text-xs text-brand-lavender">Validasi data &amp; bukti bayar</p>
            </div>
            <div className="p-3.5 rounded-xl bg-brand-darker/60 border border-white/10">
              <p className="text-[11px] font-heading font-bold text-brand-mint uppercase">Pelaksanaan Tes</p>
              <p className="text-sm font-bold text-white mt-0.5 tabular-nums">24 Januari 2027</p>
              <p className="text-xs text-brand-lavender">B. Indonesia, IPA, Matematika, Agama</p>
            </div>
            <div className="p-3.5 rounded-xl bg-brand-darker/60 border border-white/10">
              <p className="text-[11px] font-heading font-bold text-brand-mint uppercase">
                Biaya &amp; Penghargaan
              </p>
              <p className="text-sm font-bold text-white mt-0.5 tabular-nums">Rp 25.000 / Peserta</p>
              <p className="text-xs text-brand-lavender">
                Kuota Pendaftar Bebas · Top 200 Golden Ticket
              </p>
            </div>
          </div>
        </section>

        {/* Registration Closed Banner if toggled off */}
        {settings && !settings.registrationOpen && (
          <div className="mb-6 p-4 rounded-xl bg-amber-500/10 border border-amber-400/30 text-amber-200 text-sm">
            Pendaftaran baru sedang ditutup oleh panitia. Peserta dan koordinator yang sudah terdaftar tetap dapat masuk ke portal.
          </div>
        )}

        {/* Segmented Mode Tabs */}
        <div
          role="tablist"
          aria-label="Menu Portal KOMPAKBIMA"
          className="grid grid-cols-1 sm:grid-cols-3 gap-2 p-1.5 rounded-2xl bg-brand-darker/80 border border-white/10 mb-8"
        >
          <button
            role="tab"
            type="button"
            aria-selected={activeTab === 'login'}
            onClick={() => setActiveTab('login')}
            className={`inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-heading font-bold text-xs tracking-wide transition-colors ${
              activeTab === 'login'
                ? 'bg-brand-mint text-brand-darker'
                : 'text-brand-lavender hover:text-white hover:bg-white/5'
            }`}
          >
            <LogIn className="w-4 h-4" />
            <span>Masuk Portal (Siswa / Guru)</span>
          </button>

          <button
            role="tab"
            type="button"
            aria-selected={activeTab === 'mandiri'}
            onClick={() => setActiveTab('mandiri')}
            className={`inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-heading font-bold text-xs tracking-wide transition-colors ${
              activeTab === 'mandiri'
                ? 'bg-brand-mint text-brand-darker'
                : 'text-brand-lavender hover:text-white hover:bg-white/5'
            }`}
          >
            <UserPlus className="w-4 h-4" />
            <span>Daftar Mandiri</span>
          </button>

          <button
            role="tab"
            type="button"
            aria-selected={activeTab === 'kolektif'}
            onClick={() => setActiveTab('kolektif')}
            className={`inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-heading font-bold text-xs tracking-wide transition-colors ${
              activeTab === 'kolektif'
                ? 'bg-brand-mint text-brand-darker'
                : 'text-brand-lavender hover:text-white hover:bg-white/5'
            }`}
          >
            <Users className="w-4 h-4" />
            <span>Daftar Kolektif (.xlsx)</span>
          </button>
        </div>

        {/* TAB 1: LOGIN PORTAL */}
        {activeTab === 'login' && (
          <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 sm:p-8 max-w-xl mx-auto">
            <div className="flex items-center gap-2.5 text-brand-mint text-xs font-heading font-bold uppercase tracking-wider mb-2">
              <KeyRound className="w-4 h-4" />
              <span>Login Akun Portal</span>
            </div>
            <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white mb-2">
              Masuk Dashboard KOMPAKBIMA
            </h2>
            <p className="text-sm text-brand-lavender mb-6">
              Gunakan username/kode pendaftaran dan password portal untuk mengakses dashboard peserta mandiri maupun dashboard koordinator kolektif sekolah.
            </p>

            <form onSubmit={handleLoginSubmit} className="space-y-4">
              <div>
                <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                  Username Portal atau Kode Pendaftaran
                </label>
                <input
                  type="text"
                  required
                  value={loginUsername}
                  onChange={(e) => setLoginUsername(e.target.value)}
                  placeholder="Contoh: kpb270001 atau koor_sdn1"
                  className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                />
              </div>

              <div>
                <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                  Password Portal
                </label>
                <input
                  type="password"
                  required
                  value={loginPassword}
                  onChange={(e) => setLoginPassword(e.target.value)}
                  placeholder="Masukkan password akun portal"
                  className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                />
              </div>

              {loginError && (
                <p className="p-3 rounded-xl bg-red-500/15 border border-red-400/30 text-xs text-red-200">
                  {loginError}
                </p>
              )}

              <button
                type="submit"
                disabled={loginLoading}
                className="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-60 text-brand-darker font-heading font-extrabold text-xs uppercase tracking-wide transition-colors"
              >
                <span>{loginLoading ? 'Memverifikasi...' : 'Masuk ke Dashboard'}</span>
                <ArrowRight className="w-4 h-4" />
              </button>
            </form>

            <div className="mt-6 pt-5 border-t border-white/10 text-center">
              <p className="text-xs text-brand-lavender">
                Anda belum daftar?{' '}
                <button
                  type="button"
                  onClick={() => setShowRegisterChoices((prev) => !prev)}
                  className="font-heading font-bold text-brand-mint hover:underline ml-1"
                >
                  Daftar Sekarang
                </button>
              </p>

              {showRegisterChoices && (
                <div className="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-left">
                  <button
                    type="button"
                    onClick={() => {
                      setShowRegisterChoices(false);
                      setActiveTab('mandiri');
                    }}
                    className="p-3.5 rounded-xl bg-brand-darker hover:bg-brand-darker/80 border border-brand-mint/40 transition-colors flex items-center gap-3"
                  >
                    <UserPlus className="w-5 h-5 text-brand-mint shrink-0" />
                    <div>
                      <p className="font-heading font-bold text-xs text-white">Daftar Mandiri</p>
                      <p className="text-[11px] text-brand-lavender">Untuk pendaftaran individu</p>
                    </div>
                  </button>

                  <button
                    type="button"
                    onClick={() => {
                      setShowRegisterChoices(false);
                      setActiveTab('kolektif');
                    }}
                    className="p-3.5 rounded-xl bg-brand-darker hover:bg-brand-darker/80 border border-brand-mint/40 transition-colors flex items-center gap-3"
                  >
                    <Users className="w-5 h-5 text-brand-mint shrink-0" />
                    <div>
                      <p className="font-heading font-bold text-xs text-white">
                        Daftar Kolektif (.xlsx)
                      </p>
                      <p className="text-[11px] text-brand-lavender">Melalui Guru Penanggung Jawab</p>
                    </div>
                  </button>
                </div>
              )}
            </div>
          </section>
        )}

        {/* TAB 2: DAFTAR MANDIRI */}
        {activeTab === 'mandiri' && (
          <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 sm:p-8">
            {mandiriSuccess ? (
              <div className="max-w-2xl mx-auto">
                <div className="flex items-center gap-3 text-brand-mint mb-3">
                  <CheckCircle2 className="w-7 h-7 shrink-0" />
                  <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white">
                    Pendaftaran Mandiri Berhasil
                  </h2>
                </div>

                <div className="p-4 rounded-xl bg-amber-500/15 border border-amber-400/35 text-xs text-amber-100 space-y-1.5 mb-5 leading-relaxed">
                  <p className="font-heading font-bold text-amber-300 uppercase">
                    Bukti Pendaftaran PDF Telah Terunduh!
                  </p>
                  <p>
                    • Silakan cek <strong>Notification Bar (bilah notifikasi) HP</strong> atau buka folder{' '}
                    <strong>Download / Unduhan</strong> di HP maupun laptop Anda.
                  </p>
                  <p>
                    • <strong>Jangan sampai hilang</strong> karena lembar tersebut memuat{' '}
                    <strong>informasi login akun</strong> dan pengumuman hasil kompetisi / Golden Ticket nanti ada di dalam akun tersebut.
                  </p>
                  <p>
                    • <strong>Cetak Bukti Pendaftaran</strong> tersebut untuk dibawa saat{' '}
                    <strong>Verifikasi Data (19 – 21 Januari 2027)</strong>.
                  </p>
                </div>

                <div className="p-5 rounded-xl bg-brand-darker/80 border border-brand-mint/35 space-y-3 mb-6">
                  <div className="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-white/10">
                    <span className="text-xs text-brand-lavender">Nomor Pendaftaran</span>
                    <span className="font-mono font-extrabold text-base text-brand-mint">
                      {mandiriSuccess.participant.registrationCode}
                    </span>
                  </div>
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <span className="text-xs text-brand-lavender">Username Portal</span>
                    <span className="font-mono font-extrabold text-base text-white">
                      {mandiriSuccess.participant.portalUsername}
                    </span>
                  </div>
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <span className="text-xs text-brand-lavender">Password Portal</span>
                    <span className="font-mono font-extrabold text-base text-brand-mint">
                      {mandiriSuccess.initialPortalPassword}
                    </span>
                  </div>
                </div>

                <div className="flex flex-wrap gap-3">
                  <button
                    type="button"
                    onClick={() =>
                      downloadRegistrationProofPdf(
                        [
                          {
                            participant: mandiriSuccess.participant,
                            initialPassword: mandiriSuccess.initialPortalPassword,
                          },
                        ],
                        `Bukti-Pendaftaran-${mandiriSuccess.participant.registrationCode}.pdf`
                      )
                    }
                    className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-white/10 hover:bg-white/15 text-white font-heading font-bold text-xs"
                  >
                    <Download className="w-4 h-4" />
                    <span>Unduh Ulang Bukti Pendaftaran (PDF)</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => navigate('/kompakbima/peserta')}
                    className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs uppercase"
                  >
                    <span>Lanjut ke Dashboard Peserta</span>
                    <ArrowRight className="w-4 h-4" />
                  </button>
                </div>
              </div>
            ) : (
              <div>
                <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white mb-2">
                  Formulir Pendaftaran Mandiri
                </h2>
                <p className="text-sm text-brand-lavender mb-6">
                  Bukti pembayaran dapat diunggah sekarang atau menyusul setelah login. Nomor Tes hanya dapat diunduh setelah Bukti Pembayaran terisi.
                </p>

                <form onSubmit={handleMandiriSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div className="md:col-span-2">
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      Nama Lengkap Peserta *
                    </label>
                    <input
                      type="text"
                      required
                      value={mandiriForm.nama}
                      onChange={(e) => setMandiriForm({ ...mandiriForm, nama: e.target.value })}
                      placeholder="Sesuai akta kelahiran / ijazah"
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      Tempat Lahir *
                    </label>
                    <input
                      type="text"
                      required
                      value={mandiriForm.tempatLahir}
                      onChange={(e) =>
                        setMandiriForm({ ...mandiriForm, tempatLahir: e.target.value })
                      }
                      placeholder="Contoh: Tulungagung"
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      Tanggal Lahir *
                    </label>
                    <input
                      type="date"
                      required
                      value={mandiriForm.tanggalLahir}
                      onChange={(e) =>
                        setMandiriForm({ ...mandiriForm, tanggalLahir: e.target.value })
                      }
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white [color-scheme:dark] focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div className="md:col-span-2">
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      Alamat Lengkap *
                    </label>
                    <input
                      type="text"
                      required
                      value={mandiriForm.alamat}
                      onChange={(e) => setMandiriForm({ ...mandiriForm, alamat: e.target.value })}
                      placeholder="Dusun/Jalan, Desa/Kelurahan, Kecamatan"
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      Asal Sekolah (SD/MI) *
                    </label>
                    <input
                      type="text"
                      required
                      value={mandiriForm.asalSekolah}
                      onChange={(e) =>
                        setMandiriForm({ ...mandiriForm, asalSekolah: e.target.value })
                      }
                      placeholder="Contoh: MI Darul Huda Karangrejo"
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      Nama Orang Tua / Guru Penanggung Jawab *
                    </label>
                    <input
                      type="text"
                      required
                      value={mandiriForm.namaPenanggungJawab}
                      onChange={(e) =>
                        setMandiriForm({ ...mandiriForm, namaPenanggungJawab: e.target.value })
                      }
                      placeholder="Nama lengkap orang tua atau wali"
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      No. HP Orang Tua / Guru Penanggung Jawab *
                    </label>
                    <input
                      type="tel"
                      required
                      value={mandiriForm.noHpPenanggungJawab}
                      onChange={(e) =>
                        setMandiriForm({ ...mandiriForm, noHpPenanggungJawab: e.target.value })
                      }
                      placeholder="0812xxxxxxxx"
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      Bukti Pembayaran Rp 25.000 (Bisa diisi nanti setelah membayar)
                    </label>
                    <input
                      type="file"
                      accept="image/jpeg,image/png,application/pdf"
                      onChange={handleMandiriProofChange}
                      className="w-full px-3 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-xs text-brand-lavender file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-brand-mint file:text-brand-darker file:font-bold"
                    />
                    {mandiriProof && (
                      <p className="text-xs text-brand-mint mt-1">
                        File siap diunggah: {mandiriProof.fileName}
                      </p>
                    )}
                  </div>

                  {mandiriError && (
                    <div className="md:col-span-2 p-3 rounded-xl bg-red-500/15 border border-red-400/30 text-xs text-red-200">
                      {mandiriError}
                    </div>
                  )}

                  <div className="md:col-span-2 flex justify-end pt-2">
                    <button
                      type="submit"
                      disabled={mandiriLoading}
                      className="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-60 text-brand-darker font-heading font-extrabold text-xs uppercase tracking-wide transition-colors"
                    >
                      <span>{mandiriLoading ? 'Memproses...' : 'Daftar & Buat Akun Peserta'}</span>
                      <ArrowRight className="w-4 h-4" />
                    </button>
                  </div>
                </form>
              </div>
            )}
          </section>
        )}

        {/* TAB 3: DAFTAR KOLEKTIF (.xlsx) */}
        {activeTab === 'kolektif' && (
          <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 sm:p-8">
            {kolektifSuccess ? (
              <div>
                <div className="flex items-center gap-3 text-brand-mint mb-3">
                  <CheckCircle2 className="w-7 h-7 shrink-0" />
                  <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white">
                    Pendaftaran Kolektif ({kolektifSuccess.receipts.length} Peserta) Berhasil
                  </h2>
                </div>
                <div className="p-4 rounded-xl bg-amber-500/15 border border-amber-400/35 text-xs text-amber-100 space-y-1.5 mb-5 leading-relaxed">
                  <p className="font-heading font-bold text-amber-300 uppercase">
                    File PDF Bukti Pendaftaran Kolektif Telah Terunduh!
                  </p>
                  <p>
                    • Silakan cek <strong>Notification Bar HP</strong> atau buka folder{' '}
                    <strong>Download / Unduhan</strong> pada perangkat Anda.
                  </p>
                  <p>
                    • <strong>Halaman 1 PDF</strong> berisi <strong>Kredensial Login Guru Penanggung Jawab</strong> (halaman terpisah), dan <strong>Halaman 2 dst</strong> berisi lembar Bukti Pendaftaran masing-masing siswa.
                  </p>
                  <p>
                    • <strong>Jangan sampai hilang</strong> &amp; <strong>cetak setiap lembar Bukti Pendaftaran</strong> untuk dibawa saat Verifikasi Data (19 – 21 Januari 2027). Informasi login &amp; pengumuman hasil/Golden Ticket setiap siswa ada di akun masing-masing.
                  </p>
                </div>

                <div className="p-5 rounded-xl bg-brand-darker/80 border border-brand-mint/35 space-y-2.5 mb-6 max-w-xl">
                  <p className="text-xs font-heading font-bold text-brand-mint uppercase">
                    Akun Guru Penanggung Jawab Kolektif
                  </p>
                  <p className="text-sm text-white">
                    Nama: <span className="font-bold">{kolektifSuccess.coordinator.namaGuru}</span> ({kolektifSuccess.coordinator.asalSekolah})
                  </p>
                  <p className="text-sm text-white">
                    Username Koordinator:{' '}
                    <span className="font-mono font-extrabold text-brand-mint">
                      {kolektifSuccess.coordinatorUsername}
                    </span>
                  </p>
                  <p className="text-sm text-white">
                    Password Koordinator:{' '}
                    <span className="font-mono font-extrabold text-brand-mint">
                      {kolektifSuccess.coordinatorPassword}
                    </span>
                  </p>
                </div>

                {/* Daftar Akun Setiap Peserta Kolektif */}
                <div className="mb-6">
                  <h3 className="font-heading font-bold text-sm text-white uppercase tracking-wide mb-3">
                    Daftar Akun Portal Peserta Kolektif ({kolektifSuccess.receipts.length} Siswa)
                  </h3>
                  <div className="overflow-x-auto rounded-xl border border-white/10 bg-brand-darker/70">
                    <table className="w-full text-left text-xs border-collapse">
                      <thead className="bg-brand-darker text-white/85 uppercase border-b border-white/10">
                        <tr>
                          <th className="py-2.5 px-3">No</th>
                          <th className="py-2.5 px-3">Nama Peserta</th>
                          <th className="py-2.5 px-3">Nomor Pendaftaran</th>
                          <th className="py-2.5 px-3">Username Portal</th>
                          <th className="py-2.5 px-3">Password Portal</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-white/10">
                        {kolektifSuccess.receipts.map((item, idx) => (
                          <tr key={item.participant.id}>
                            <td className="py-2.5 px-3 tabular-nums text-brand-lavender">{idx + 1}</td>
                            <td className="py-2.5 px-3 font-semibold text-white">
                              {item.participant.nama}
                            </td>
                            <td className="py-2.5 px-3 font-mono font-extrabold text-brand-mint">
                              {item.participant.registrationCode}
                            </td>
                            <td className="py-2.5 px-3 font-mono font-extrabold text-white">
                              {item.participant.portalUsername}
                            </td>
                            <td className="py-2.5 px-3 font-mono font-extrabold text-brand-mint">
                              {item.initialPortalPassword}
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>

                <div className="flex flex-wrap gap-3">
                  <button
                    type="button"
                    onClick={() =>
                      downloadRegistrationProofPdf(
                        kolektifSuccess.receipts.map((r) => ({
                          participant: r.participant,
                          initialPassword: r.initialPortalPassword,
                        })),
                        `Bukti-Pendaftaran-Kolektif-${kolektifSuccess.coordinator.asalSekolah.replace(
                          /[^a-zA-Z0-9]/g,
                          '_'
                        )}.pdf`,
                        {
                          namaGuru: kolektifSuccess.coordinator.namaGuru,
                          asalSekolah: kolektifSuccess.coordinator.asalSekolah,
                          noHpGuru: kolektifSuccess.coordinator.noHpGuru,
                          coordinatorUsername: kolektifSuccess.coordinatorUsername,
                          coordinatorPassword: kolektifSuccess.coordinatorPassword,
                        }
                      )
                    }
                    className="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/10 hover:bg-white/15 text-white font-heading font-bold text-xs"
                  >
                    <Download className="w-4 h-4" />
                    <span>Unduh Ulang PDF Kolektif</span>
                  </button>

                  <button
                    type="button"
                    onClick={() =>
                      downloadCoordinatorCredentialPdf(
                        {
                          namaGuru: kolektifSuccess.coordinator.namaGuru,
                          asalSekolah: kolektifSuccess.coordinator.asalSekolah,
                          noHpGuru: kolektifSuccess.coordinator.noHpGuru,
                          coordinatorUsername: kolektifSuccess.coordinatorUsername,
                          coordinatorPassword: kolektifSuccess.coordinatorPassword,
                        },
                        kolektifSuccess.receipts.length
                      )
                    }
                    className="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/10 hover:bg-white/15 text-brand-mint font-heading font-bold text-xs"
                  >
                    <KeyRound className="w-4 h-4" />
                    <span>Unduh Kredensial PJ (PDF)</span>
                  </button>

                  <button
                    type="button"
                    onClick={() =>
                      downloadCollectiveAccountsExcel(
                        kolektifSuccess.receipts,
                        kolektifSuccess.coordinator.asalSekolah
                      )
                    }
                    className="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/10 hover:bg-white/15 text-brand-mint font-heading font-bold text-xs"
                  >
                    <FileSpreadsheet className="w-4 h-4" />
                    <span>Unduh Rekap Akun Siswa (.xlsx)</span>
                  </button>

                  <button
                    type="button"
                    onClick={() => navigate('/kompakbima/koordinator')}
                    className="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs uppercase"
                  >
                    <span>Buka Dashboard Koordinator</span>
                    <ArrowRight className="w-4 h-4" />
                  </button>
                </div>
              </div>
            ) : (
              <div>
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/10 mb-6">
                  <div>
                    <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white">
                      Pendaftaran Kolektif Sekolah (.xlsx)
                    </h2>
                    <p className="text-sm text-brand-lavender mt-1">
                      Unduh template Excel resmi, isi data peserta kolektif, buat 1 akun Guru Penanggung Jawab, lalu unggah file .xlsx di bawah ini.
                    </p>
                  </div>

                  <button
                    type="button"
                    onClick={downloadKolektifTemplate}
                    className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-brand-darker hover:bg-white/10 border border-brand-mint/40 text-brand-mint font-heading font-bold text-xs shrink-0 whitespace-nowrap"
                  >
                    <FileSpreadsheet className="w-4 h-4" />
                    <span>Unduh Template .xlsx</span>
                  </button>
                </div>

                <form onSubmit={handleKolektifSubmit} className="space-y-6">
                  <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                      <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                        Nama Guru Penanggung Jawab *
                      </label>
                      <input
                        type="text"
                        required
                        value={namaGuru}
                        onChange={(e) => setNamaGuru(e.target.value)}
                        placeholder="Contoh: Drs. Ahmad Suryadi"
                        className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                      />
                    </div>

                    <div>
                      <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                        Asal Sekolah / Madrasah *
                      </label>
                      <input
                        type="text"
                        required
                        value={asalSekolahKoor}
                        onChange={(e) => setAsalSekolahKoor(e.target.value)}
                        placeholder="Contoh: SDN 1 Karangrejo"
                        className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                      />
                    </div>

                    <div>
                      <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                        No. HP / WhatsApp Guru *
                      </label>
                      <input
                        type="tel"
                        required
                        value={noHpGuru}
                        onChange={(e) => setNoHpGuru(e.target.value)}
                        placeholder="0812xxxxxxxx"
                        className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                        Username Akun Koordinator (Opsional)
                      </label>
                      <input
                        type="text"
                        value={preferredUsername}
                        onChange={(e) => setPreferredUsername(e.target.value)}
                        placeholder="Kosongkan untuk dibuat otomatis"
                        className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                      />
                    </div>

                    <div>
                      <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                        Password Akun Koordinator (Min. 6 karakter, opsional)
                      </label>
                      <input
                        type="password"
                        value={customPassword}
                        onChange={(e) => setCustomPassword(e.target.value)}
                        placeholder="Kosongkan untuk password otomatis"
                        className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35 focus:outline-none focus:border-brand-mint"
                      />
                    </div>
                  </div>

                  {/* Excel Upload */}
                  <div className="p-5 rounded-xl bg-brand-darker/60 border border-dashed border-white/25">
                    <label className="block text-xs font-heading font-bold text-brand-mint uppercase mb-2">
                      Unggah File Excel Peserta (.xlsx) *
                    </label>
                    <div className="flex flex-col sm:flex-row sm:items-center gap-3">
                      <input
                        type="file"
                        accept=".xlsx,.xls"
                        onChange={handleKolektifFileChange}
                        className="w-full text-xs text-brand-lavender file:mr-3 file:px-4 file:py-2.5 file:rounded-lg file:border-0 file:bg-brand-mint file:text-brand-darker file:font-bold"
                      />
                      {kolektifFileName && (
                        <span className="text-xs text-white/80 shrink-0 inline-flex items-center gap-1.5">
                          <Upload className="w-3.5 h-3.5 text-brand-mint" />
                          {kolektifFileName}
                        </span>
                      )}
                    </div>

                    {kolektifParseErrors.length > 0 && (
                      <ul className="mt-3 space-y-1 text-xs text-red-300">
                        {kolektifParseErrors.map((errMsg, idx) => (
                          <li key={idx}>• {errMsg}</li>
                        ))}
                      </ul>
                    )}

                    {kolektifRows.length > 0 && (
                      <div className="mt-4">
                        <p className="text-xs font-heading font-bold text-brand-mint mb-2 tabular-nums">
                          Pratinjau Data Siap Daftar: {kolektifRows.length} Peserta
                        </p>
                        <div className="overflow-x-auto max-h-60 rounded-lg border border-white/10">
                          <table className="w-full text-left text-xs border-collapse">
                            <thead className="bg-brand-darker text-white/80 sticky top-0">
                              <tr>
                                <th className="py-2 px-3">No</th>
                                <th className="py-2 px-3">Nama</th>
                                <th className="py-2 px-3">TTL</th>
                                <th className="py-2 px-3">Asal Sekolah</th>
                                <th className="py-2 px-3">PJ &amp; No. HP</th>
                              </tr>
                            </thead>
                            <tbody className="divide-y divide-white/10">
                              {kolektifRows.map((row, idx) => (
                                <tr key={idx}>
                                  <td className="py-2 px-3 tabular-nums">{idx + 1}</td>
                                  <td className="py-2 px-3 font-semibold text-white">{row.nama}</td>
                                  <td className="py-2 px-3 text-brand-lavender">
                                    {formatTtlDisplay(row.tempatLahir, row.tanggalLahir)}
                                  </td>
                                  <td className="py-2 px-3 text-brand-lavender">{row.asalSekolah}</td>
                                  <td className="py-2 px-3 text-brand-lavender">
                                    {row.namaPenanggungJawab} ({row.noHpPenanggungJawab})
                                  </td>
                                </tr>
                              ))}
                            </tbody>
                          </table>
                        </div>
                      </div>
                    )}
                  </div>

                  {kolektifError && (
                    <p className="p-3 rounded-xl bg-red-500/15 border border-red-400/30 text-xs text-red-200">
                      {kolektifError}
                    </p>
                  )}

                  <div className="flex justify-end">
                    <button
                      type="submit"
                      disabled={kolektifLoading || kolektifRows.length === 0}
                      className="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:opacity-50 text-brand-darker font-heading font-extrabold text-xs uppercase tracking-wide transition-colors"
                    >
                      <span>
                        {kolektifLoading
                          ? 'Mendaftarkan & Membuat PDF...'
                          : `Daftarkan ${kolektifRows.length || 0} Peserta & Unduh PDF`}
                      </span>
                      <ArrowRight className="w-4 h-4" />
                    </button>
                  </div>
                </form>
              </div>
            )}
          </section>
        )}
      </div>
    </SiteLayout>
  );
}
