import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowLeft,
  Award,
  CheckCircle2,
  Download,
  Edit3,
  Eye,
  FileSpreadsheet,
  KeyRound,
  LogOut,
  Printer,
  Save,
  Search,
  Settings,
  Shield,
  Trash2,
  Upload,
  Users,
  X,
} from 'lucide-react';
import { SiteLayout } from '../../../components/layout/SiteLayout';
import { useKompakbimaAuth } from '../context/KompakbimaAuthContext';
import {
  downloadRankingsTemplate,
  downloadTestCredentialsTemplate,
  exportAllParticipantsExcel,
  parseRankingsExcel,
  parseTestCredentialsExcel,
} from '../utils/excelUtils';
import {
  downloadCoordinatorCredentialPdf,
  downloadRegistrationProofPdf,
} from '../utils/pdfUtils';
import { formatTtlDisplay } from '../utils/formatters';
import type {
  AdminCoordinatorView,
  AdminParticipantView,
  KompakbimaAdminStats,
  KompakbimaSettingsPublic,
  ParticipantBiodataInput,
  PaymentStatus,
  VerificationStatus,
} from '../types';

type AdminTab = 'peserta' | 'koordinator' | 'kredensial' | 'peringkat' | 'pengaturan';

export function KompakbimaAdminPage() {
  const { session, setSession, logout, apiFetch } = useKompakbimaAuth();

  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [authError, setAuthError] = useState('');
  const [authLoading, setAuthLoading] = useState(false);

  const [activeTab, setActiveTab] = useState<AdminTab>('peserta');
  const [stats, setStats] = useState<KompakbimaAdminStats | null>(null);
  const [participants, setParticipants] = useState<AdminParticipantView[]>([]);
  const [coordinators, setCoordinators] = useState<AdminCoordinatorView[]>([]);
  const [settings, setSettings] = useState<KompakbimaSettingsPublic | null>(null);
  const [credentialKeyConfigured, setCredentialKeyConfigured] = useState<boolean | null>(null);
  const [searchQuery, setSearchQuery] = useState('');
  const [coordinatorSearch, setCoordinatorSearch] = useState('');
  const [resettingCoordId, setResettingCoordId] = useState<string | null>(null);
  const [resetCoordPasswords, setResetCoordPasswords] = useState<Record<string, string>>({});
  const [resettingParticipantId, setResettingParticipantId] = useState<string | null>(null);
  const [resetParticipantPasswords, setResetParticipantPasswords] = useState<
    Record<string, string>
  >({});
  const [filterMode, setFilterMode] = useState<'all' | 'unverified' | 'unpaid' | 'golden'>('all');

  const [notice, setNotice] = useState('');
  const [error, setError] = useState('');

  // Settings form state
  const [examLinkInput, setExamLinkInput] = useState('');
  const [examLinkEnabledInput, setExamLinkEnabledInput] = useState(false);
  const [registrationOpenInput, setRegistrationOpenInput] = useState(true);
  const [savingSettings, setSavingSettings] = useState(false);

  // Admin verification: Edit, Delete, and Payment Proof Inspection state
  const [editingParticipant, setEditingParticipant] = useState<AdminParticipantView | null>(null);
  const [editForm, setEditForm] = useState<ParticipantBiodataInput>({
    nama: '',
    alamat: '',
    tempatLahir: '',
    tanggalLahir: '',
    asalSekolah: '',
    namaPenanggungJawab: '',
    noHpPenanggungJawab: '',
  });
  const [editVerificationNote, setEditVerificationNote] = useState('');
  const [savingEdit, setSavingEdit] = useState(false);
  const [confirmDeleteId, setConfirmDeleteId] = useState<string | null>(null);
  const [deletingId, setDeletingId] = useState<string | null>(null);
  const [viewingProofParticipant, setViewingProofParticipant] =
    useState<AdminParticipantView | null>(null);
  const [proofPdfBlobUrl, setProofPdfBlobUrl] = useState<string | null>(null);

  useEffect(() => {
    const dataUrl = viewingProofParticipant?.paymentProofDataUrl;
    if (!dataUrl || !dataUrl.startsWith('data:application/pdf;base64,')) {
      setProofPdfBlobUrl(null);
      return;
    }
    try {
      const base64 = dataUrl.slice('data:application/pdf;base64,'.length);
      const binary = atob(base64);
      const bytes = new Uint8Array(binary.length);
      for (let i = 0; i < binary.length; i++) {
        bytes[i] = binary.charCodeAt(i);
      }
      const blob = new Blob([bytes], { type: 'application/pdf' });
      const objectUrl = URL.createObjectURL(blob);
      setProofPdfBlobUrl(objectUrl);
      return () => {
        URL.revokeObjectURL(objectUrl);
      };
    } catch {
      setProofPdfBlobUrl(null);
    }
  }, [viewingProofParticipant]);

  const loadOverview = useCallback(async () => {
    setError('');
    try {
      const res = await apiFetch<{
        stats: KompakbimaAdminStats;
        participants: AdminParticipantView[];
        coordinators: AdminCoordinatorView[];
        settings: KompakbimaSettingsPublic;
        credentialKeyConfigured?: boolean;
      }>('/api/kompakbima/admin/overview');
      setStats(res.stats);
      setParticipants(res.participants);
      setCoordinators(res.coordinators || []);
      setSettings(res.settings);
      setCredentialKeyConfigured(
        typeof res.credentialKeyConfigured === 'boolean' ? res.credentialKeyConfigured : null
      );
      setExamLinkInput(res.settings.examLink);
      setExamLinkEnabledInput(res.settings.examLinkEnabled);
      setRegistrationOpenInput(res.settings.registrationOpen);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal memuat data admin.');
    }
  }, [apiFetch]);

  useEffect(() => {
    if (session?.role === 'admin') {
      loadOverview();
    }
  }, [session, loadOverview]);

  const handleAdminAuth = async (e: React.FormEvent) => {
    e.preventDefault();
    setAuthError('');
    setAuthLoading(true);
    try {
      const res = await apiFetch<{ token: string; role: 'admin' }>('/api/kompakbima/admin/login', {
        method: 'POST',
        body: JSON.stringify({ username, password }),
      });
      setSession({ token: res.token, role: 'admin' });
      setPassword('');
    } catch (err) {
      setAuthError(err instanceof Error ? err.message : 'Autentikasi admin gagal.');
    } finally {
      setAuthLoading(false);
    }
  };

  const filteredParticipants = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();
    return participants.filter((p) => {
      if (filterMode === 'unverified' && p.verificationStatus === 'terverifikasi') return false;
      if (filterMode === 'unpaid' && p.paymentStatus === 'lunas') return false;
      if (filterMode === 'golden' && !p.goldenTicket) return false;
      if (!q) return true;
      return (
        p.nama.toLowerCase().includes(q) ||
        p.registrationCode.toLowerCase().includes(q) ||
        p.asalSekolah.toLowerCase().includes(q) ||
        (p.nomorTes ?? '').toLowerCase().includes(q)
      );
    });
  }, [participants, searchQuery, filterMode]);

  const coordinatorMap = useMemo(() => {
    const map: Record<string, AdminCoordinatorView> = {};
    for (const c of coordinators) {
      map[c.id] = c;
    }
    return map;
  }, [coordinators]);

  const filteredCoordinators = useMemo(() => {
    const q = coordinatorSearch.trim().toLowerCase();
    if (!q) return coordinators;
    return coordinators.filter(
      (c) =>
        c.namaGuru.toLowerCase().includes(q) ||
        c.asalSekolah.toLowerCase().includes(q) ||
        c.portalUsername.toLowerCase().includes(q) ||
        c.noHpGuru.toLowerCase().includes(q)
    );
  }, [coordinators, coordinatorSearch]);

  const handleResetCoordinatorPassword = async (coord: AdminCoordinatorView) => {
    setResettingCoordId(coord.id);
    setError('');
    setNotice('');
    try {
      const res = await apiFetch<{
        coordinatorId: string;
        portalUsername: string;
        initialPortalPassword: string;
      }>(`/api/kompakbima/admin/coordinators/${coord.id}/reset-password`, {
        method: 'POST',
      });
      setResetCoordPasswords((prev) => ({
        ...prev,
        [coord.id]: res.initialPortalPassword,
      }));
      await loadOverview();
      setNotice(
        `Password baru akun Guru Penanggung Jawab ${coord.namaGuru} (${coord.asalSekolah}) — Username: ${res.portalUsername} | Password: ${res.initialPortalPassword}`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal mereset password koordinator.');
    } finally {
      setResettingCoordId(null);
    }
  };

  const handleResetParticipantPassword = async (p: AdminParticipantView) => {
    setResettingParticipantId(p.id);
    setError('');
    setNotice('');
    try {
      const res = await apiFetch<{
        participantId: string;
        portalUsername: string;
        initialPortalPassword: string;
      }>(`/api/kompakbima/admin/participants/${p.id}/reset-password`, {
        method: 'POST',
      });
      setResetParticipantPasswords((prev) => ({
        ...prev,
        [p.id]: res.initialPortalPassword,
      }));
      await loadOverview();
      setNotice(
        `Password portal baru untuk ${p.nama} (${p.registrationCode}) — Username: ${res.portalUsername} | Password: ${res.initialPortalPassword}`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal mereset password peserta.');
    } finally {
      setResettingParticipantId(null);
    }
  };

  const handlePrintParticipantsPdf = async (
    targetList: AdminParticipantView[],
    fileName?: string,
    coordHeader?: AdminCoordinatorView
  ) => {
    if (targetList.length === 0) return;
    setError('');
    const resolvedFileName =
      fileName ||
      (targetList.length === 1
        ? `Bukti-Pendaftaran-${targetList[0].registrationCode}-Rev${targetList[0].dataRevision}.pdf`
        : `Bukti-Pendaftaran-KOMPAKBIMA-${targetList.length}-Peserta.pdf`);

    downloadRegistrationProofPdf(
      targetList.map((p) => ({
        participant: p,
        initialPassword: p.portalPassword || resetParticipantPasswords[p.id] || undefined,
      })),
      resolvedFileName,
      coordHeader
        ? {
            namaGuru: coordHeader.namaGuru,
            asalSekolah: coordHeader.asalSekolah,
            noHpGuru: coordHeader.noHpGuru,
            coordinatorUsername: coordHeader.portalUsername,
            coordinatorPassword:
              coordHeader.portalPassword || resetCoordPasswords[coordHeader.id] || undefined,
          }
        : undefined
    );

    setNotice(
      `PDF Bukti Pendaftaran (${targetList.length} peserta) berhasil dibuat & diunduh (${resolvedFileName}).`
    );
    try {
      await apiFetch('/api/kompakbima/admin/pdf-downloaded', {
        method: 'POST',
        body: JSON.stringify({ participantIds: targetList.map((p) => p.id) }),
      });
      await loadOverview();
    } catch {
      // Non-blocking sync
    }
  };

  const handleVerifyUpdate = async (
    id: string,
    verificationStatus?: VerificationStatus,
    paymentStatus?: PaymentStatus
  ) => {
    setError('');
    setNotice('');
    try {
      await apiFetch(`/api/kompakbima/admin/participants/${id}/verify`, {
        method: 'PATCH',
        body: JSON.stringify({ verificationStatus, paymentStatus }),
      });
      await loadOverview();
      setNotice('Status peserta berhasil diperbarui.');
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal memperbarui status.');
    }
  };

  const openEditModal = (p: AdminParticipantView) => {
    setEditingParticipant(p);
    setEditForm({
      nama: p.nama,
      alamat: p.alamat,
      tempatLahir: p.tempatLahir,
      tanggalLahir: p.tanggalLahir,
      asalSekolah: p.asalSekolah,
      namaPenanggungJawab: p.namaPenanggungJawab,
      noHpPenanggungJawab: p.noHpPenanggungJawab,
    });
    setEditVerificationNote(p.verificationNote ?? '');
  };

  const handleSaveParticipantEdit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!editingParticipant) return;
    setSavingEdit(true);
    setError('');
    setNotice('');
    try {
      await apiFetch(`/api/kompakbima/admin/participants/${editingParticipant.id}`, {
        method: 'PATCH',
        body: JSON.stringify({
          ...editForm,
          verificationNote: editVerificationNote || null,
        }),
      });
      await loadOverview();
      setNotice(`Data peserta ${editForm.nama} berhasil diperbarui.`);
      setEditingParticipant(null);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal menyimpan perubahan data peserta.');
    } finally {
      setSavingEdit(false);
    }
  };

  const handleDeleteParticipant = async (id: string, nama: string) => {
    setDeletingId(id);
    setError('');
    setNotice('');
    try {
      await apiFetch(`/api/kompakbima/admin/participants/${id}`, {
        method: 'DELETE',
      });
      await loadOverview();
      setConfirmDeleteId(null);
      setNotice(`Data peserta ${nama} berhasil dihapus.`);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal menghapus data peserta.');
    } finally {
      setDeletingId(null);
    }
  };

  const handleImportTestCredentials = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setError('');
    setNotice('');
    try {
      const rows = await parseTestCredentialsExcel(file);
      if (rows.length === 0) {
        setError('File tidak berisi kolom registration_code yang valid.');
        return;
      }
      const res = await apiFetch<{ updatedCount: number; notFoundCodes: string[] }>(
        '/api/kompakbima/admin/import/test-credentials',
        {
          method: 'POST',
          body: JSON.stringify({ rows }),
        }
      );
      await loadOverview();
      setNotice(
        `Berhasil memperbarui kredensial tes untuk ${res.updatedCount} peserta.${
          res.notFoundCodes.length > 0
            ? ` Kode tidak ditemukan: ${res.notFoundCodes.join(', ')}`
            : ''
        }`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal mengimpor kredensial tes.');
    }
  };

  const handleImportRankings = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setError('');
    setNotice('');
    try {
      const rows = await parseRankingsExcel(file);
      if (rows.length === 0) {
        setError('File tidak berisi baris peringkat yang valid.');
        return;
      }
      const res = await apiFetch<{ updatedCount: number; notFoundCodes: string[] }>(
        '/api/kompakbima/admin/import/rankings',
        {
          method: 'POST',
          body: JSON.stringify({ rows }),
        }
      );
      await loadOverview();
      setNotice(
        `Berhasil memperbarui peringkat & Golden Ticket untuk ${res.updatedCount} peserta.`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal mengimpor peringkat.');
    }
  };

  const handleSaveSettings = async (e: React.FormEvent) => {
    e.preventDefault();
    setSavingSettings(true);
    setError('');
    setNotice('');
    try {
      const res = await apiFetch<{ settings: KompakbimaSettingsPublic }>(
        '/api/kompakbima/admin/settings',
        {
          method: 'PATCH',
          body: JSON.stringify({
            registrationOpen: registrationOpenInput,
            examLink: examLinkInput,
            examLinkEnabled: examLinkEnabledInput,
          }),
        }
      );
      setSettings(res.settings);
      setNotice('Pengaturan portal dan link ujian berhasil disimpan.');
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal menyimpan pengaturan.');
    } finally {
      setSavingSettings(false);
    }
  };

  return (
    <SiteLayout>
      <div className="max-w-6xl mx-auto px-4 sm:px-8 pt-6 pb-20">
        <div className="flex flex-wrap items-center justify-between gap-4 mb-6">
          <Link
            to="/kompakbima"
            className="inline-flex items-center gap-1.5 text-xs text-brand-lavender hover:text-brand-mint transition-colors"
          >
            <ArrowLeft className="w-3.5 h-3.5" />
            <span>Kembali ke Portal KOMPAKBIMA</span>
          </Link>

          {session?.role === 'admin' && (
            <button
              type="button"
              onClick={logout}
              className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-surface hover:bg-white/10 border border-white/10 text-xs font-heading font-bold text-white"
            >
              <LogOut className="w-3.5 h-3.5" />
              <span>Keluar Admin</span>
            </button>
          )}
        </div>

        {/* Admin Auth Gate */}
        {session?.role !== 'admin' ? (
          <section className="max-w-md mx-auto rounded-2xl bg-brand-surface/80 border border-white/10 p-6 sm:p-8 mt-8">
            <div className="flex items-center gap-2 text-brand-mint text-xs font-heading font-bold uppercase mb-2">
              <Shield className="w-4 h-4" />
              <span>Panel Admin Panitia KOMPAKBIMA</span>
            </div>
            <h1 className="font-heading font-black text-2xl text-white mb-2">
              Masuk Panel Panitia
            </h1>
            <p className="text-sm text-brand-lavender mb-6">
              Masukkan username dan password panitia untuk verifikasi peserta, unggah kredensial tes (.xlsx), dan kelola peringkat.
            </p>

            <form onSubmit={handleAdminAuth} className="space-y-4">
              <div>
                <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                  Username Admin
                </label>
                <input
                  type="text"
                  required
                  value={username}
                  onChange={(e) => setUsername(e.target.value)}
                  placeholder="Masukkan username admin"
                  className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                />
              </div>

              <div>
                <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                  Password Admin
                </label>
                <input
                  type="password"
                  required
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="Masukkan password admin"
                  className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white focus:outline-none focus:border-brand-mint"
                />
              </div>

              {authError && (
                <p className="p-3 rounded-xl bg-red-500/15 border border-red-400/30 text-xs text-red-200">
                  {authError}
                </p>
              )}

              <button
                type="submit"
                disabled={authLoading}
                className="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs uppercase"
              >
                <KeyRound className="w-4 h-4" />
                <span>{authLoading ? 'Memproses...' : 'Masuk Panel Admin'}</span>
              </button>
            </form>
          </section>
        ) : (
          <div className="space-y-6">
            {/* Admin Stats Header */}
            <section className="rounded-2xl bg-brand-surface/80 border border-white/10 p-6 sm:p-8">
              <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/10">
                <div>
                  <p className="font-heading text-xs font-bold uppercase tracking-wider text-brand-mint mb-1">
                    Admin Panitia · KOMPAKBIMA 2027
                  </p>
                  <h1 className="font-heading font-black text-2xl sm:text-3xl text-white">
                    Manajemen Peserta, Tes &amp; Peringkat
                  </h1>
                </div>

                <button
                  type="button"
                  onClick={() => exportAllParticipantsExcel(participants)}
                  className="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs uppercase shrink-0"
                >
                  <Download className="w-4 h-4" />
                  <span>Ekspor Data DB (.xlsx)</span>
                </button>
              </div>

              {stats && (
                <div className="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                  <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                    <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                      Total Peserta
                    </p>
                    <p className="text-2xl font-heading font-black text-white tabular-nums mt-1">
                      {stats.totalPeserta}
                    </p>
                    <p className="text-xs text-brand-lavender">
                      {stats.mandiriCount} Mandiri · {stats.kolektifCount} Kolektif
                    </p>
                  </div>

                  <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                    <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                      Pembayaran Lunas
                    </p>
                    <p className="text-2xl font-heading font-black text-brand-mint tabular-nums mt-1">
                      {stats.paymentVerifiedCount}
                    </p>
                    <p className="text-xs text-brand-lavender">
                      {stats.paidUploadedCount} sudah unggah bukti
                    </p>
                  </div>

                  <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                    <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                      Data Terverifikasi
                    </p>
                    <p className="text-2xl font-heading font-black text-white tabular-nums mt-1">
                      {stats.dataVerifiedCount}
                    </p>
                    <p className="text-xs text-brand-lavender">
                      {stats.coordinatorCount} Koordinator Sekolah
                    </p>
                  </div>

                  <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                    <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                      Golden Ticket
                    </p>
                    <p className="text-2xl font-heading font-black text-brand-mint tabular-nums mt-1">
                      {stats.goldenTicketCount} / 200
                    </p>
                    <p className="text-xs text-brand-lavender">
                      Peringkat 200 besar hasil tes (pendaftar bebas)
                    </p>
                  </div>
                </div>
              )}
            </section>

            {/* Admin Tabs */}
            <div className="flex flex-wrap gap-2 p-1.5 rounded-2xl bg-brand-darker/80 border border-white/10">
              {(
                [
                  { id: 'peserta', label: 'Verifikasi Data & Bayar', icon: CheckCircle2 },
                  {
                    id: 'koordinator',
                    label: `Koordinator Sekolah (${coordinators.length})`,
                    icon: Users,
                  },
                  { id: 'kredensial', label: 'Upload Kredensial Tes (.xlsx)', icon: FileSpreadsheet },
                  { id: 'peringkat', label: 'Upload Peringkat (.xlsx)', icon: Award },
                  { id: 'pengaturan', label: 'Link Ujian & Portal', icon: Settings },
                ] as const
              ).map((t) => {
                const Icon = t.icon;
                return (
                  <button
                    key={t.id}
                    type="button"
                    onClick={() => setActiveTab(t.id)}
                    className={`flex-1 min-w-[160px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-heading font-bold text-xs transition-colors ${
                      activeTab === t.id
                        ? 'bg-brand-mint text-brand-darker'
                        : 'text-brand-lavender hover:text-white hover:bg-white/5'
                    }`}
                  >
                    <Icon className="w-4 h-4" />
                    <span>{t.label}</span>
                  </button>
                );
              })}
            </div>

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

            {credentialKeyConfigured === false &&
              (activeTab === 'peserta' || activeTab === 'koordinator') &&
              (participants.some((p) => !p.portalPassword) ||
                coordinators.some((c) => !c.portalPassword)) && (
                <div className="p-3.5 rounded-xl bg-amber-500/15 border border-amber-400/35 text-xs text-amber-100 leading-relaxed">
                  <strong>Catatan Kredensial:</strong> Login akun peserta/koordinator tetap berfungsi normal dan pengubahan biodata/verifikasi tidak mengubah password. Agar password teks tetap selalu terbaca setelah server restart atau pembaruan sistem tanpa perlu reset, tambahkan environment secret{' '}
                  <code className="px-1.5 py-0.5 rounded bg-black/30 text-amber-200">
                    KOMPAKBIMA_CREDENTIAL_KEY
                  </code>{' '}
                  (minimal 16 karakter acak) di menu <strong>Settings → Secrets</strong>.
                </div>
              )}

            {/* TAB 1: VERIFIKASI PESERTA */}
            {activeTab === 'peserta' && (
              <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-5 sm:p-6">
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                  <div className="flex flex-wrap gap-1.5">
                    {(
                      [
                        { id: 'all', label: 'Semua' },
                        { id: 'unverified', label: 'Belum Verifikasi' },
                        { id: 'unpaid', label: 'Belum Lunas' },
                        { id: 'golden', label: 'Golden Ticket' },
                      ] as const
                    ).map((f) => (
                      <button
                        key={f.id}
                        type="button"
                        onClick={() => setFilterMode(f.id)}
                        className={`px-3 py-1.5 rounded-lg text-xs font-heading font-bold ${
                          filterMode === f.id
                            ? 'bg-brand-mint text-brand-darker'
                            : 'bg-brand-darker text-brand-lavender hover:text-white'
                        }`}
                      >
                        {f.label}
                      </button>
                    ))}
                  </div>

                  <div className="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                    <div className="relative flex-1 md:w-72">
                      <Search className="w-4 h-4 text-brand-lavender absolute left-3.5 top-1/2 -translate-y-1/2" />
                      <input
                        type="text"
                        value={searchQuery}
                        onChange={(e) => setSearchQuery(e.target.value)}
                        placeholder="Cari kode, nama, sekolah..."
                        className="w-full pl-10 pr-4 py-2 rounded-xl bg-brand-darker border border-white/15 text-xs text-white"
                      />
                    </div>
                    <button
                      type="button"
                      disabled={filteredParticipants.length === 0}
                      onClick={() => handlePrintParticipantsPdf(filteredParticipants)}
                      className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand-mint hover:bg-brand-mintHover disabled:opacity-40 text-brand-darker font-heading font-extrabold text-xs shrink-0"
                    >
                      <Printer className="w-3.5 h-3.5" />
                      <span>Cetak PDF ({filteredParticipants.length})</span>
                    </button>
                  </div>
                </div>

                <div className="space-y-3">
                  {filteredParticipants.length === 0 ? (
                    <p className="text-sm text-brand-lavender py-8 text-center">
                      Belum ada data peserta yang cocok dengan filter.
                    </p>
                  ) : (
                    filteredParticipants.map((p) => {
                      const effectivePassword =
                        p.portalPassword || resetParticipantPasswords[p.id] || null;
                      const linkedCoord = p.coordinatorId ? coordinatorMap[p.coordinatorId] : undefined;
                      const effectiveCoordPassword = linkedCoord
                        ? linkedCoord.portalPassword || resetCoordPasswords[linkedCoord.id] || null
                        : null;

                      return (
                        <div
                          key={p.id}
                          className="p-4 rounded-xl bg-brand-darker/70 border border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-4"
                        >
                          <div className="space-y-1.5">
                            <div className="flex flex-wrap items-center gap-2 text-xs">
                              <span className="font-mono font-bold text-brand-mint">
                                {p.registrationCode}
                              </span>
                              <span className="text-white/40">·</span>
                              <span className="uppercase font-bold text-white/80">
                                {p.registrationType}
                              </span>
                              {p.nomorTes && (
                                <>
                                  <span className="text-white/40">·</span>
                                  <span className="font-mono text-white">No. Tes: {p.nomorTes}</span>
                                </>
                              )}
                              {p.peringkat && (
                                <>
                                  <span className="text-white/40">·</span>
                                  <span className="text-brand-mint font-bold">
                                    Rank #{p.peringkat} {p.goldenTicket ? '(Golden Ticket)' : ''}
                                  </span>
                                </>
                              )}
                            </div>
                            <h3 className="font-heading font-bold text-base text-white">{p.nama}</h3>
                            <p className="text-xs text-brand-lavender">
                              {p.asalSekolah} · TTL:{' '}
                              {formatTtlDisplay(p.tempatLahir, p.tanggalLahir)} · PJ:{' '}
                              {p.namaPenanggungJawab} ({p.noHpPenanggungJawab})
                            </p>

                            {/* Kredensial Akun Portal Peserta & PJ */}
                            <div className="flex flex-wrap items-center gap-2 pt-0.5 text-[11px]">
                              <span className="px-2 py-0.5 rounded bg-white/10 text-white font-mono font-bold">
                                User: {p.portalUsername}
                              </span>
                              {effectivePassword ? (
                                <span className="px-2 py-0.5 rounded bg-brand-mint/15 text-brand-mint font-mono font-bold">
                                  Pass: {effectivePassword}
                                </span>
                              ) : (
                                <span className="px-2 py-0.5 rounded bg-amber-500/15 text-amber-200">
                                  Akun lama (klik Reset 1x / login peserta)
                                </span>
                              )}
                              {linkedCoord && (
                                <span className="px-2 py-0.5 rounded bg-white/5 text-brand-lavender">
                                  PJ Kolektif:{' '}
                                  <strong className="text-white">{linkedCoord.namaGuru}</strong> (
                                  <span className="font-mono text-brand-mint">
                                    {linkedCoord.portalUsername}
                                  </span>
                                  {effectiveCoordPassword ? (
                                    <>
                                      {' / '}
                                      <span className="font-mono text-white">
                                        {effectiveCoordPassword}
                                      </span>
                                    </>
                                  ) : null}
                                  )
                                </span>
                              )}
                              {(p.testUsername || p.testPassword) && (
                                <span className="px-2 py-0.5 rounded bg-white/5 text-brand-lavender font-mono">
                                  CBT: {p.testUsername || '-'} / {p.testPassword || '-'}
                                </span>
                              )}
                            </div>

                            {p.hasPaymentProof && p.paymentProofDataUrl && (
                              <div className="flex flex-wrap items-center gap-3 pt-1">
                                <span className="text-xs text-brand-mint">
                                  Bukti Bayar: {p.paymentProofFileName}
                                </span>
                                <button
                                  type="button"
                                  onClick={() => setViewingProofParticipant(p)}
                                  className="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-brand-mint/15 hover:bg-brand-mint/25 text-brand-mint text-xs font-bold"
                                >
                                  <Eye className="w-3.5 h-3.5" />
                                  <span>Cek Bukti Bayar</span>
                                </button>
                              </div>
                            )}
                          </div>

                          <div className="flex flex-wrap items-center gap-2 shrink-0">
                            <select
                              aria-label={`Status pembayaran ${p.nama}`}
                              value={p.paymentStatus}
                              onChange={(e) =>
                                handleVerifyUpdate(p.id, undefined, e.target.value as PaymentStatus)
                              }
                              className="px-3 py-2 rounded-lg bg-brand-surface border border-white/15 text-xs text-white"
                            >
                              <option value="belum_bayar">Bayar: Belum</option>
                              <option value="menunggu_verifikasi">Bayar: Menunggu Cek</option>
                              <option value="lunas">Bayar: Lunas</option>
                            </select>

                            <select
                              aria-label={`Status verifikasi ${p.nama}`}
                              value={p.verificationStatus}
                              onChange={(e) =>
                                handleVerifyUpdate(
                                  p.id,
                                  e.target.value as VerificationStatus,
                                  undefined
                                )
                              }
                              className="px-3 py-2 rounded-lg bg-brand-surface border border-white/15 text-xs text-white"
                            >
                              <option value="menunggu">Data: Menunggu</option>
                              <option value="terverifikasi">Data: Terverifikasi</option>
                              <option value="perbaikan">Data: Perlu Perbaikan</option>
                            </select>

                            <button
                              type="button"
                              onClick={() => handlePrintParticipantsPdf([p])}
                              className="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-brand-mint/15 hover:bg-brand-mint/25 text-xs font-bold text-brand-mint"
                              title="Cetak / Unduh Bukti Pendaftaran PDF"
                            >
                              <Printer className="w-3.5 h-3.5" />
                              <span>Bukti PDF</span>
                            </button>

                            <button
                              type="button"
                              disabled={resettingParticipantId === p.id}
                              onClick={() => handleResetParticipantPassword(p)}
                              className="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-white/10 hover:bg-white/15 disabled:opacity-60 text-xs font-bold text-amber-200"
                              title="Reset & tampilkan password portal baru"
                            >
                              <KeyRound className="w-3.5 h-3.5" />
                              <span>
                                {resettingParticipantId === p.id ? '...' : 'Reset Pass'}
                              </span>
                            </button>

                            <button
                              type="button"
                              onClick={() => openEditModal(p)}
                              className="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-white/10 hover:bg-white/15 text-xs font-bold text-white"
                              title="Ubah biodata peserta"
                            >
                              <Edit3 className="w-3.5 h-3.5" />
                              <span>Ubah</span>
                            </button>

                            {confirmDeleteId === p.id ? (
                              <div className="inline-flex items-center gap-1.5">
                                <button
                                  type="button"
                                  disabled={deletingId === p.id}
                                  onClick={() => handleDeleteParticipant(p.id, p.nama)}
                                  className="px-2.5 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-xs font-bold text-white"
                                >
                                  {deletingId === p.id ? '...' : 'Ya, Hapus'}
                                </button>
                                <button
                                  type="button"
                                  onClick={() => setConfirmDeleteId(null)}
                                  className="px-2.5 py-2 rounded-lg bg-white/10 text-xs text-white"
                                >
                                  Batal
                                </button>
                              </div>
                            ) : (
                              <button
                                type="button"
                                onClick={() => setConfirmDeleteId(p.id)}
                                className="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-red-500/15 hover:bg-red-500/25 text-xs font-bold text-red-200"
                                title="Hapus data peserta"
                              >
                                <Trash2 className="w-3.5 h-3.5" />
                                <span>Hapus</span>
                              </button>
                            )}
                          </div>
                        </div>
                      );
                    })
                  )}
                </div>
              </section>
            )}

            {/* TAB 2: DAFTAR KOORDINATOR SEKOLAH (GURU PENANGGUNG JAWAB) */}
            {activeTab === 'koordinator' && (
              <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-5 sm:p-6">
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                  <div>
                    <h2 className="font-heading font-extrabold text-lg sm:text-xl text-white">
                      Akun Guru Penanggung Jawab Kolektif ({filteredCoordinators.length})
                    </h2>
                    <p className="text-xs text-brand-lavender mt-1">
                      Daftar akun koordinator sekolah yang terdaftar melalui pendaftaran kolektif beserta username portal dan jumlah peserta binaan.
                    </p>
                  </div>

                  <div className="relative w-full md:w-72">
                    <Search className="w-4 h-4 text-brand-lavender absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                      type="text"
                      value={coordinatorSearch}
                      onChange={(e) => setCoordinatorSearch(e.target.value)}
                      placeholder="Cari guru, sekolah, username..."
                      className="w-full pl-10 pr-4 py-2 rounded-xl bg-brand-darker border border-white/15 text-xs text-white"
                    />
                  </div>
                </div>

                {filteredCoordinators.length === 0 ? (
                  <p className="text-sm text-brand-lavender py-8 text-center">
                    Belum ada akun Guru Penanggung Jawab kolektif yang terdaftar.
                  </p>
                ) : (
                  <div className="space-y-3">
                    {filteredCoordinators.map((coord) => {
                      const coordStudents = participants.filter(
                        (p) => p.coordinatorId === coord.id
                      );
                      const effectiveCoordPass =
                        coord.portalPassword || resetCoordPasswords[coord.id] || null;

                      return (
                        <div
                          key={coord.id}
                          className="p-4 rounded-xl bg-brand-darker/70 border border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-4"
                        >
                          <div className="space-y-1.5">
                            <div className="flex flex-wrap items-center gap-2 text-xs">
                              <span className="px-2.5 py-0.5 rounded-md bg-brand-mint/15 text-brand-mint font-mono font-bold">
                                User: {coord.portalUsername}
                              </span>
                              {effectiveCoordPass ? (
                                <span className="px-2.5 py-0.5 rounded-md bg-white/10 text-white font-mono font-bold">
                                  Pass: {effectiveCoordPass}
                                </span>
                              ) : (
                                <span className="px-2.5 py-0.5 rounded-md bg-amber-500/15 text-amber-200">
                                  Akun lama (klik Reset 1x / login PJ)
                                </span>
                              )}
                              <span className="text-white/40">·</span>
                              <span className="text-white font-semibold tabular-nums">
                                {coordStudents.length} Peserta Kolektif
                              </span>
                            </div>

                            <h3 className="font-heading font-bold text-base text-white">
                              {coord.namaGuru} — {coord.asalSekolah}
                            </h3>

                            <p className="text-xs text-brand-lavender">
                              No. HP / WhatsApp: <span className="text-white">{coord.noHpGuru}</span> · Terdaftar:{' '}
                              {new Date(coord.createdAt).toLocaleString('id-ID')}
                            </p>
                          </div>

                          <div className="flex flex-wrap items-center gap-2 shrink-0">
                            <button
                              type="button"
                              onClick={() => {
                                downloadCoordinatorCredentialPdf(
                                  {
                                    namaGuru: coord.namaGuru,
                                    asalSekolah: coord.asalSekolah,
                                    noHpGuru: coord.noHpGuru,
                                    coordinatorUsername: coord.portalUsername,
                                    coordinatorPassword: effectiveCoordPass || undefined,
                                  },
                                  coordStudents.length
                                );
                                setNotice(
                                  `PDF Kredensial Guru PJ ${coord.namaGuru} (${coord.asalSekolah}) berhasil diunduh.`
                                );
                              }}
                              className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-brand-mint/15 hover:bg-brand-mint/25 text-xs font-heading font-bold text-brand-mint"
                            >
                              <Printer className="w-3.5 h-3.5" />
                              <span>Cetak Kredensial PJ</span>
                            </button>

                            <button
                              type="button"
                              disabled={coordStudents.length === 0}
                              onClick={() =>
                                handlePrintParticipantsPdf(
                                  coordStudents,
                                  `Bukti-Pendaftaran-Kolektif-${coord.asalSekolah.replace(
                                    /[^a-zA-Z0-9]/g,
                                    '_'
                                  )}.pdf`,
                                  coord
                                )
                              }
                              className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/15 disabled:opacity-40 text-xs font-heading font-bold text-white"
                            >
                              <Download className="w-3.5 h-3.5 text-brand-mint" />
                              <span>PDF Kolektif ({coordStudents.length})</span>
                            </button>

                            <button
                              type="button"
                              disabled={resettingCoordId === coord.id}
                              onClick={() => handleResetCoordinatorPassword(coord)}
                              className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/15 disabled:opacity-60 text-xs font-heading font-bold text-amber-200"
                            >
                              <KeyRound className="w-3.5 h-3.5" />
                              <span>
                                {resettingCoordId === coord.id
                                  ? 'Mereset...'
                                  : 'Reset Password PJ'}
                              </span>
                            </button>
                          </div>
                        </div>
                      );
                    })}
                  </div>
                )}
              </section>
            )}

            {/* TAB 2: UPLOAD KREDENSIAL TES */}
            {activeTab === 'kredensial' && (
              <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 sm:p-8 space-y-5">
                <div>
                  <h2 className="font-heading font-extrabold text-xl text-white">
                    Upload Kredensial Tes Peserta (.xlsx)
                  </h2>
                  <p className="text-sm text-brand-lavender mt-1">
                    Unduh template yang sudah terisi kode pendaftaran peserta, lalu lengkapi kolom <code className="text-brand-mint">nomor_tes</code>, <code className="text-brand-mint">test_username</code>, dan <code className="text-brand-mint">test_password</code> (terpisah dari login portal pendaftaran).
                  </p>
                </div>

                <div className="flex flex-wrap gap-3">
                  <button
                    type="button"
                    onClick={() => downloadTestCredentialsTemplate(participants)}
                    className="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-brand-darker border border-brand-mint/40 text-brand-mint font-heading font-bold text-xs"
                  >
                    <Download className="w-4 h-4" />
                    <span>Unduh Template Kredensial Tes (.xlsx)</span>
                  </button>
                </div>

                <div className="p-5 rounded-xl bg-brand-darker/60 border border-dashed border-white/25">
                  <label className="block text-xs font-heading font-bold text-white mb-2">
                    Unggah File Excel Kredensial Tes (.xlsx)
                  </label>
                  <input
                    type="file"
                    accept=".xlsx,.xls"
                    onChange={handleImportTestCredentials}
                    className="w-full text-xs text-brand-lavender file:mr-3 file:px-4 file:py-2.5 file:rounded-lg file:border-0 file:bg-brand-mint file:text-brand-darker file:font-bold"
                  />
                </div>
              </section>
            )}

            {/* TAB 3: UPLOAD PERINGKAT */}
            {activeTab === 'peringkat' && (
              <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 sm:p-8 space-y-5">
                <div>
                  <h2 className="font-heading font-extrabold text-xl text-white">
                    Upload Peringkat &amp; Golden Ticket Top 200 (.xlsx)
                  </h2>
                  <p className="text-sm text-brand-lavender mt-1">
                    Unduh template peringkat, isi kolom <code className="text-brand-mint">peringkat</code>, <code className="text-brand-mint">skor_akhir</code>, dan <code className="text-brand-mint">golden_ticket</code> (YA / TIDAK), lalu unggah kembali.
                  </p>
                </div>

                <div className="flex flex-wrap gap-3">
                  <button
                    type="button"
                    onClick={() => downloadRankingsTemplate(participants)}
                    className="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-brand-darker border border-brand-mint/40 text-brand-mint font-heading font-bold text-xs"
                  >
                    <Download className="w-4 h-4" />
                    <span>Unduh Template Peringkat (.xlsx)</span>
                  </button>
                </div>

                <div className="p-5 rounded-xl bg-brand-darker/60 border border-dashed border-white/25">
                  <label className="block text-xs font-heading font-bold text-white mb-2">
                    Unggah File Excel Peringkat (.xlsx)
                  </label>
                  <input
                    type="file"
                    accept=".xlsx,.xls"
                    onChange={handleImportRankings}
                    className="w-full text-xs text-brand-lavender file:mr-3 file:px-4 file:py-2.5 file:rounded-lg file:border-0 file:bg-brand-mint file:text-brand-darker file:font-bold"
                  />
                </div>
              </section>
            )}

            {/* TAB 4: PENGATURAN LINK UJIAN */}
            {activeTab === 'pengaturan' && settings && (
              <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 sm:p-8 max-w-2xl">
                <h2 className="font-heading font-extrabold text-xl text-white mb-2">
                  Pengaturan Pendaftaran &amp; Link Ujian
                </h2>
                <p className="text-sm text-brand-lavender mb-6">
                  Link ujian hanya tampil pada dashboard peserta individu ketika diaktifkan (tidak pernah muncul di dashboard koordinator kolektif).
                </p>

                <form onSubmit={handleSaveSettings} className="space-y-5">
                  <label className="flex items-center gap-3 p-4 rounded-xl bg-brand-darker/60 border border-white/10 cursor-pointer">
                    <input
                      type="checkbox"
                      checked={registrationOpenInput}
                      onChange={(e) => setRegistrationOpenInput(e.target.checked)}
                      className="w-4 h-4"
                    />
                    <div>
                      <p className="text-sm font-bold text-white">Buka Pendaftaran Baru</p>
                      <p className="text-xs text-brand-lavender">
                        Jadwal resmi: 7 – 16 Januari 2027 pukul 12.00 WIB
                      </p>
                    </div>
                  </label>

                  <div>
                    <label className="block text-xs font-heading font-bold text-white/90 mb-1.5">
                      URL Link Ujian KOMPAKBIMA (https://...)
                    </label>
                    <input
                      type="url"
                      value={examLinkInput}
                      onChange={(e) => setExamLinkInput(e.target.value)}
                      placeholder="https://cbt.mtsn6tulungagung.sch.id/kompakbima"
                      className="w-full px-4 py-3 rounded-xl bg-brand-darker border border-white/15 text-sm text-white placeholder:text-white/35"
                    />
                  </div>

                  <label className="flex items-center gap-3 p-4 rounded-xl bg-brand-darker/60 border border-white/10 cursor-pointer">
                    <input
                      type="checkbox"
                      checked={examLinkEnabledInput}
                      onChange={(e) => setExamLinkEnabledInput(e.target.checked)}
                      className="w-4 h-4"
                    />
                    <div>
                      <p className="text-sm font-bold text-white">
                        Tampilkan Link Ujian ke Peserta Sekarang
                      </p>
                      <p className="text-xs text-brand-lavender">
                        Aktifkan hanya saat waktu pelaksanaan tes (24 Januari 2027) tiba.
                      </p>
                    </div>
                  </label>

                  <button
                    type="submit"
                    disabled={savingSettings}
                    className="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs uppercase"
                  >
                    <Save className="w-4 h-4" />
                    <span>{savingSettings ? 'Menyimpan...' : 'Simpan Pengaturan'}</span>
                  </button>
                </form>

                <div className="mt-8 pt-6 border-t border-white/10">
                  <h3 className="font-heading font-bold text-sm text-white mb-2">
                    Ketahanan Tampilan Password Portal
                  </h3>
                  {credentialKeyConfigured ? (
                    <div className="p-4 rounded-xl bg-brand-mint/10 border border-brand-mint/30 text-xs text-brand-mint leading-relaxed">
                      <strong>Kunci Enkripsi Permanen Aktif.</strong> Seluruh password baru maupun akun yang sudah login akan tetap tampil konsisten di Admin, Koordinator, dan Bukti Pendaftaran PDF meskipun server mengalami restart atau pembaruan.
                    </div>
                  ) : (
                    <div className="p-4 rounded-xl bg-amber-500/15 border border-amber-400/35 text-xs text-amber-100 leading-relaxed space-y-1.5">
                      <p>
                        <strong>Kunci Enkripsi Permanen Belum Diatur:</strong> Password akun tetap aman dan tidak berubah saat edit biodata atau verifikasi data, tetapi tampilan password terdekripsi membutuhkan{' '}
                        <code className="px-1.5 py-0.5 rounded bg-black/30 text-amber-200">
                          KOMPAKBIMA_CREDENTIAL_KEY
                        </code>{' '}
                        agar tetap terbaca lintas restart server.
                      </p>
                      <p>
                        Atur <code className="text-amber-200">KOMPAKBIMA_CREDENTIAL_KEY</code> (minimal 16 karakter acak) di menu{' '}
                        <strong>Settings → Secrets</strong> satu kali saja. Akun lama akan otomatis tersinkron saat login atau klik Reset 1x.
                      </p>
                    </div>
                  )}
                </div>
              </section>
            )}
          </div>
        )}

        {/* Modal Cek Bukti Pembayaran */}
        {viewingProofParticipant && (
          <div
            className="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
          >
            <div className="w-full max-w-3xl rounded-2xl bg-brand-surface border border-white/15 p-5 sm:p-6 space-y-4 my-6">
              <div className="flex items-center justify-between gap-3">
                <div>
                  <p className="text-xs font-mono text-brand-mint">
                    {viewingProofParticipant.registrationCode} ·{' '}
                    {viewingProofParticipant.paymentProofFileName}
                  </p>
                  <h3 className="font-heading font-bold text-lg text-white">
                    Cek Bukti Pembayaran · {viewingProofParticipant.nama}
                  </h3>
                </div>
                <button
                  type="button"
                  onClick={() => setViewingProofParticipant(null)}
                  className="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 flex items-center justify-center text-white shrink-0"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>

              {viewingProofParticipant.paymentProofDataUrl?.startsWith('data:image/jpeg;base64,') ||
              viewingProofParticipant.paymentProofDataUrl?.startsWith('data:image/png;base64,') ? (
                <div className="rounded-xl bg-brand-darker border border-white/10 p-2 flex items-center justify-center">
                  <img
                    src={viewingProofParticipant.paymentProofDataUrl}
                    alt={`Bukti pembayaran ${viewingProofParticipant.nama}`}
                    className="w-full max-h-[65vh] object-contain rounded-lg"
                  />
                </div>
              ) : proofPdfBlobUrl ? (
                <div className="rounded-xl overflow-hidden border border-white/10 bg-brand-darker">
                  <object
                    data={proofPdfBlobUrl}
                    type="application/pdf"
                    aria-label={`Pratinjau PDF bukti pembayaran ${viewingProofParticipant.nama}`}
                    className="w-full h-[65vh] bg-white"
                  >
                    <iframe
                      title={`Pratinjau PDF bukti pembayaran ${viewingProofParticipant.nama}`}
                      src={proofPdfBlobUrl}
                      className="w-full h-[65vh] border-0 bg-white"
                    />
                  </object>
                </div>
              ) : (
                <div className="p-4 rounded-xl bg-brand-darker border border-white/10 text-xs text-brand-lavender">
                  File bukti pembayaran ({viewingProofParticipant.paymentProofFileName}) tidak dapat dipratinjau di browser ini. Silakan klik tombol Unduh File Asli di bawah.
                </div>
              )}

              <div className="flex flex-wrap items-center justify-between gap-3 pt-2">
                {viewingProofParticipant.paymentProofDataUrl && (
                  <a
                    href={viewingProofParticipant.paymentProofDataUrl}
                    download={viewingProofParticipant.paymentProofFileName || 'bukti-bayar'}
                    className="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/15 text-xs font-bold text-white"
                  >
                    <Download className="w-3.5 h-3.5" />
                    <span>Unduh File Asli</span>
                  </a>
                )}

                <div className="flex gap-2 ml-auto">
                  <button
                    type="button"
                    onClick={async () => {
                      await handleVerifyUpdate(viewingProofParticipant.id, undefined, 'lunas');
                      setViewingProofParticipant(null);
                    }}
                    className="px-4 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker text-xs font-extrabold uppercase"
                  >
                    Tandai Lunas
                  </button>
                  <button
                    type="button"
                    onClick={() => setViewingProofParticipant(null)}
                    className="px-4 py-2.5 rounded-full bg-white/10 text-xs font-bold text-white"
                  >
                    Tutup
                  </button>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* Modal Ubah Data Peserta oleh Admin */}
        {editingParticipant && (
          <div
            className="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
          >
            <div className="w-full max-w-lg rounded-2xl bg-brand-surface border border-white/15 p-6 my-8">
              <div className="flex items-center justify-between gap-3 mb-4">
                <div>
                  <p className="text-xs font-mono text-brand-mint">
                    {editingParticipant.registrationCode}
                  </p>
                  <h3 className="font-heading font-bold text-lg text-white">
                    Ubah Data Peserta (Verifikasi Admin)
                  </h3>
                </div>
                <button
                  type="button"
                  onClick={() => setEditingParticipant(null)}
                  className="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>

              <form onSubmit={handleSaveParticipantEdit} className="space-y-3">
                <div>
                  <label className="block text-xs font-bold text-white/80 mb-1">Nama Lengkap</label>
                  <input
                    type="text"
                    required
                    value={editForm.nama}
                    onChange={(e) => setEditForm({ ...editForm, nama: e.target.value })}
                    className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white"
                  />
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="block text-xs font-bold text-white/80 mb-1">Tempat Lahir</label>
                    <input
                      type="text"
                      required
                      value={editForm.tempatLahir}
                      onChange={(e) => setEditForm({ ...editForm, tempatLahir: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-white/80 mb-1">Tanggal Lahir</label>
                    <input
                      type="date"
                      required
                      value={editForm.tanggalLahir}
                      onChange={(e) => setEditForm({ ...editForm, tanggalLahir: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white [color-scheme:dark]"
                    />
                  </div>
                </div>
                <div>
                  <label className="block text-xs font-bold text-white/80 mb-1">Alamat</label>
                  <input
                    type="text"
                    required
                    value={editForm.alamat}
                    onChange={(e) => setEditForm({ ...editForm, alamat: e.target.value })}
                    className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white"
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-white/80 mb-1">Asal Sekolah</label>
                  <input
                    type="text"
                    required
                    value={editForm.asalSekolah}
                    onChange={(e) => setEditForm({ ...editForm, asalSekolah: e.target.value })}
                    className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white"
                  />
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label className="block text-xs font-bold text-white/80 mb-1">
                      Ortu / Guru PJ
                    </label>
                    <input
                      type="text"
                      required
                      value={editForm.namaPenanggungJawab}
                      onChange={(e) =>
                        setEditForm({ ...editForm, namaPenanggungJawab: e.target.value })
                      }
                      className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-white/80 mb-1">No. HP PJ</label>
                    <input
                      type="tel"
                      required
                      value={editForm.noHpPenanggungJawab}
                      onChange={(e) =>
                        setEditForm({ ...editForm, noHpPenanggungJawab: e.target.value })
                      }
                      className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white"
                    />
                  </div>
                </div>
                <div>
                  <label className="block text-xs font-bold text-white/80 mb-1">
                    Catatan Verifikasi (Opsional)
                  </label>
                  <input
                    type="text"
                    value={editVerificationNote}
                    onChange={(e) => setEditVerificationNote(e.target.value)}
                    placeholder="Contoh: Nama sudah disesuaikan dengan akta"
                    className="w-full px-3.5 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-sm text-white"
                  />
                </div>

                <div className="pt-3 flex justify-end gap-2">
                  <button
                    type="button"
                    onClick={() => setEditingParticipant(null)}
                    className="px-4 py-2.5 rounded-full bg-white/10 text-xs font-bold text-white"
                  >
                    Batal
                  </button>
                  <button
                    type="submit"
                    disabled={savingEdit}
                    className="px-5 py-2.5 rounded-full bg-brand-mint text-brand-darker text-xs font-extrabold uppercase"
                  >
                    {savingEdit ? 'Menyimpan...' : 'Simpan Perubahan'}
                  </button>
                </div>
              </form>
            </div>
          </div>
        )}
      </div>
    </SiteLayout>
  );
}
