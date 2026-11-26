import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, Navigate } from 'react-router-dom';
import {
  AlertTriangle,
  ArrowLeft,
  CheckCircle2,
  Download,
  Edit3,
  FileSpreadsheet,
  KeyRound,
  Lock,
  LogOut,
  Search,
  Upload,
  X,
} from 'lucide-react';
import { SiteLayout } from '../../../components/layout/SiteLayout';
import { useKompakbimaAuth } from '../context/KompakbimaAuthContext';
import { downloadKolektifTemplate, parseKolektifExcel } from '../utils/excelUtils';
import {
  downloadCoordinatorCredentialPdf,
  downloadRegistrationProofPdf,
  downloadTestCardPdf,
} from '../utils/pdfUtils';
import { readPaymentProofFile } from '../utils/fileUtils';
import { formatTtlDisplay } from '../utils/formatters';
import type {
  AdminCoordinatorView,
  AdminParticipantView,
  ParticipantBiodataInput,
} from '../types';

export function KompakbimaKoordinatorDashboard() {
  const {
    session,
    coordinatorPassword,
    issuedPasswords,
    rememberIssuedPasswords,
    logout,
    apiFetch,
  } = useKompakbimaAuth();

  const [coordinator, setCoordinator] = useState<AdminCoordinatorView | null>(null);
  const [participants, setParticipants] = useState<AdminParticipantView[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');
  const [searchQuery, setSearchQuery] = useState('');

  // Selection for collective payment upload
  const [selectedIds, setSelectedIds] = useState<string[]>([]);
  const [uploadingPayment, setUploadingPayment] = useState(false);

  // Add batch Excel modal
  const [addingBatch, setAddingBatch] = useState(false);

  // Edit single participant modal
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
  const [savingEdit, setSavingEdit] = useState(false);
  const [resettingPasswordId, setResettingPasswordId] = useState<string | null>(null);

  const loadWorkspace = useCallback(async () => {
    setLoading(true);
    setError('');
    try {
      const res = await apiFetch<{
        coordinator: AdminCoordinatorView;
        participants: AdminParticipantView[];
      }>('/api/kompakbima/koordinator/workspace');
      setCoordinator(res.coordinator);
      setParticipants(res.participants);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal memuat dashboard koordinator.');
    } finally {
      setLoading(false);
    }
  }, [apiFetch]);

  useEffect(() => {
    if (session?.role === 'koordinator') {
      loadWorkspace();
    }
  }, [session, loadWorkspace]);

  const filteredParticipants = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();
    if (!q) return participants;
    return participants.filter(
      (p) =>
        p.nama.toLowerCase().includes(q) ||
        p.registrationCode.toLowerCase().includes(q) ||
        (p.nomorTes ?? '').toLowerCase().includes(q)
    );
  }, [participants, searchQuery]);

  if (!session || session.role !== 'koordinator') {
    return <Navigate to="/kompakbima" replace />;
  }

  const paidCount = participants.filter((p) => p.hasPaymentProof).length;
  const verifiedCount = participants.filter((p) => p.verificationStatus === 'terverifikasi').length;
  const needsPdfUpdateCount = participants.filter(
    (p) => p.dataRevision > p.pdfDownloadedRevision
  ).length;

  const toggleSelect = (id: string) => {
    setSelectedIds((prev) =>
      prev.includes(id) ? prev.filter((item) => item !== id) : [...prev, id]
    );
  };

  const toggleSelectAll = () => {
    if (selectedIds.length === filteredParticipants.length) {
      setSelectedIds([]);
    } else {
      setSelectedIds(filteredParticipants.map((p) => p.id));
    }
  };

  const handleBulkPaymentUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const targetIds = selectedIds.length > 0 ? selectedIds : participants.map((p) => p.id);
    if (targetIds.length === 0) return;

    setUploadingPayment(true);
    setError('');
    setNotice('');
    try {
      const paymentProof = await readPaymentProofFile(file);
      await apiFetch('/api/kompakbima/koordinator/payment', {
        method: 'POST',
        body: JSON.stringify({
          participantIds: targetIds,
          paymentProof,
        }),
      });
      await loadWorkspace();
      setSelectedIds([]);
      setNotice(
        `Bukti pembayaran berhasil diterapkan untuk ${targetIds.length} peserta. Nomor Tes kini dapat diunduh.`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal mengunggah bukti pembayaran.');
    } finally {
      setUploadingPayment(false);
    }
  };

  const handleAddExcelBatch = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file || !coordinator) return;
    setAddingBatch(true);
    setError('');
    setNotice('');
    try {
      const parsed = await parseKolektifExcel(
        file,
        coordinator.asalSekolah,
        coordinator.namaGuru,
        coordinator.noHpGuru
      );
      if (parsed.errors.length > 0) {
        setError(parsed.errors[0]);
        return;
      }
      const res = await apiFetch<{
        receipts: { participant: AdminParticipantView; initialPortalPassword: string }[];
      }>('/api/kompakbima/koordinator/participants/batch', {
        method: 'POST',
        body: JSON.stringify({ rows: parsed.rows }),
      });
      if (res.receipts && res.receipts.length > 0) {
        rememberIssuedPasswords(
          res.receipts.map((r) => ({
            participantId: r.participant.id,
            password: r.initialPortalPassword,
          }))
        );
        downloadRegistrationProofPdf(
          res.receipts.map((r) => ({
            participant: r.participant,
            initialPassword: r.initialPortalPassword,
          })),
          `Bukti-Pendaftaran-Tambahan-${coordinator.asalSekolah.replace(/[^a-zA-Z0-9]/g, '_')}.pdf`,
          {
            namaGuru: coordinator.namaGuru,
            asalSekolah: coordinator.asalSekolah,
            noHpGuru: coordinator.noHpGuru,
            coordinatorUsername: coordinator.portalUsername,
            coordinatorPassword: coordinator.portalPassword || coordinatorPassword || undefined,
          }
        );
      }
      await loadWorkspace();
      setNotice(
        `Berhasil menambahkan ${parsed.rows.length} peserta baru. PDF Bukti Pendaftaran telah diunduh — cek Notification Bar HP atau folder Download perangkat Anda, lalu cetak untuk Verifikasi Data.`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal menambahkan peserta Excel.');
    } finally {
      setAddingBatch(false);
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
  };

  const handleSaveEdit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!editingParticipant) return;
    setSavingEdit(true);
    setError('');
    setNotice('');
    try {
      await apiFetch(`/api/kompakbima/koordinator/participants/${editingParticipant.id}`, {
        method: 'PATCH',
        body: JSON.stringify(editForm),
      });
      await loadWorkspace();
      setNotice(
        `Data ${editForm.nama} diperbarui. Harap unduh ulang Bukti Pendaftaran PDF peserta terkait.`
      );
      setEditingParticipant(null);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal menyimpan perubahan data.');
    } finally {
      setSavingEdit(false);
    }
  };

  const handleResetStudentPassword = async (p: AdminParticipantView) => {
    setResettingPasswordId(p.id);
    setError('');
    setNotice('');
    try {
      const res = await apiFetch<{
        participantId: string;
        portalUsername: string;
        initialPortalPassword: string;
      }>(`/api/kompakbima/koordinator/participants/${p.id}/reset-password`, {
        method: 'POST',
      });
      rememberIssuedPasswords([
        { participantId: res.participantId, password: res.initialPortalPassword },
      ]);
      await loadWorkspace();
      setNotice(
        `Password portal baru untuk ${p.nama} (${res.portalUsername}): ${res.initialPortalPassword}.`
      );
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Gagal membuat ulang password peserta.');
    } finally {
      setResettingPasswordId(null);
    }
  };

  const effectiveCoordinatorPassword =
    coordinator?.portalPassword || coordinatorPassword || '';

  const getStudentPassword = (p: AdminParticipantView): string | undefined =>
    p.portalPassword || issuedPasswords[p.id] || undefined;

  const handleDownloadRegistrationAll = async (
    targetList: AdminParticipantView[],
    includeCoordinatorPage = false
  ) => {
    if (!coordinator || targetList.length === 0) return;
    const shouldIncludeCoordinatorPage = includeCoordinatorPage || targetList.length > 1;
    downloadRegistrationProofPdf(
      targetList.map((p) => ({
        participant: p,
        initialPassword: getStudentPassword(p),
      })),
      shouldIncludeCoordinatorPage
        ? `Bukti-Pendaftaran-Kolektif-${coordinator.asalSekolah.replace(/[^a-zA-Z0-9]/g, '_')}.pdf`
        : `Bukti-Pendaftaran-${targetList[0].registrationCode}-Rev${targetList[0].dataRevision}.pdf`,
      shouldIncludeCoordinatorPage
        ? {
            namaGuru: coordinator.namaGuru,
            asalSekolah: coordinator.asalSekolah,
            noHpGuru: coordinator.noHpGuru,
            coordinatorUsername: coordinator.portalUsername,
            coordinatorPassword: effectiveCoordinatorPassword || undefined,
          }
        : undefined
    );
    setNotice(
      'Bukti Pendaftaran PDF telah diunduh! Cek Notification Bar HP atau folder Download perangkat Anda, lalu cetak untuk dibawa saat Verifikasi Data (19–21 Januari 2027).'
    );
    try {
      await apiFetch('/api/kompakbima/koordinator/pdf-downloaded', {
        method: 'POST',
        body: JSON.stringify({ participantIds: targetList.map((p) => p.id) }),
      });
      await loadWorkspace();
    } catch {
      // Non-blocking
    }
  };

  const handleDownloadTestCards = (targetList: AdminParticipantView[]) => {
    const eligible = targetList.filter((p) => p.hasPaymentProof);
    if (eligible.length === 0) {
      setError('Nomor Tes hanya bisa diunduh setelah Bukti Pembayaran diunggah.');
      return;
    }
    downloadTestCardPdf(
      eligible,
      eligible.length === 1
        ? `Nomor-Tes-${eligible[0].registrationCode}.pdf`
        : `Kartu-Nomor-Tes-Kolektif.pdf`
    );
  };

  return (
    <SiteLayout>
      <div className="max-w-6xl mx-auto px-4 sm:px-8 pt-6 pb-20">
        {/* Top Bar */}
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
            Memuat workspace koordinator...
          </div>
        ) : coordinator ? (
          <div className="space-y-6">
            {/* Coordinator Header */}
            <section className="rounded-2xl bg-brand-surface/80 border border-white/10 p-6 sm:p-8">
              <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-white/10">
                <div>
                  <p className="font-heading text-xs font-bold uppercase tracking-wider text-brand-mint mb-1">
                    Dashboard Koordinator Kolektif
                  </p>
                  <h1 className="font-heading font-black text-2xl sm:text-3xl text-white">
                    {coordinator.asalSekolah}
                  </h1>
                  <p className="text-xs text-brand-lavender mt-1">
                    Guru Penanggung Jawab: <span className="text-white font-semibold">{coordinator.namaGuru}</span> · HP: {coordinator.noHpGuru} · Username:{' '}
                    <span className="font-mono font-bold text-brand-mint">{coordinator.portalUsername}</span>
                    {effectiveCoordinatorPassword && (
                      <>
                        {' '}
                        · Password:{' '}
                        <span className="font-mono font-bold text-white">
                          {effectiveCoordinatorPassword}
                        </span>
                      </>
                    )}
                  </p>
                </div>

                <div className="flex flex-wrap gap-2.5">
                  <button
                    type="button"
                    onClick={() => {
                      downloadCoordinatorCredentialPdf(
                        {
                          namaGuru: coordinator.namaGuru,
                          asalSekolah: coordinator.asalSekolah,
                          noHpGuru: coordinator.noHpGuru,
                          coordinatorUsername: coordinator.portalUsername,
                          coordinatorPassword: effectiveCoordinatorPassword || undefined,
                        },
                        participants.length
                      );
                      setNotice(
                        'Kredensial Login Guru Penanggung Jawab (PDF) telah diunduh! Cek Notification Bar HP atau folder Download perangkat Anda.'
                      );
                    }}
                    className="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-brand-darker hover:bg-white/10 border border-brand-mint/40 text-xs font-heading font-bold text-brand-mint"
                  >
                    <KeyRound className="w-4 h-4" />
                    <span>Unduh Kredensial PJ (PDF)</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => handleDownloadRegistrationAll(participants, true)}
                    className="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-heading font-bold text-white"
                  >
                    <Download className="w-4 h-4 text-brand-mint" />
                    <span>PDF Semua Bukti Daftar</span>
                  </button>
                  <button
                    type="button"
                    disabled={paidCount === 0}
                    onClick={() => handleDownloadTestCards(participants)}
                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover disabled:bg-white/10 disabled:text-white/40 text-brand-darker text-xs font-heading font-extrabold"
                  >
                    {paidCount > 0 ? <Download className="w-4 h-4" /> : <Lock className="w-4 h-4" />}
                    <span>PDF Semua Nomor Tes ({paidCount})</span>
                  </button>
                </div>
              </div>

              {/* 4-Column Summary */}
              <div className="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Total Peserta
                  </p>
                  <p className="text-2xl font-heading font-black text-white tabular-nums mt-1">
                    {participants.length}
                  </p>
                </div>
                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Bukti Bayar Masuk
                  </p>
                  <p className="text-2xl font-heading font-black text-brand-mint tabular-nums mt-1">
                    {paidCount}
                  </p>
                </div>
                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Terverifikasi
                  </p>
                  <p className="text-2xl font-heading font-black text-white tabular-nums mt-1">
                    {verifiedCount}
                  </p>
                </div>
                <div className="p-4 rounded-xl bg-brand-darker/60 border border-white/10">
                  <p className="text-[11px] font-heading font-bold text-brand-lavender uppercase">
                    Akses Link Ujian
                  </p>
                  <p className="text-xs text-brand-lavender mt-1.5">
                    Khusus akun peserta individu
                  </p>
                </div>
              </div>
            </section>

            {/* Alerts */}
            {needsPdfUpdateCount > 0 && (
              <div className="p-4 rounded-xl bg-amber-500/15 border border-amber-400/35 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div className="flex items-start gap-3">
                  <AlertTriangle className="w-5 h-5 text-amber-300 shrink-0 mt-0.5" />
                  <p className="text-xs text-amber-100">
                    Ada <strong className="text-white">{needsPdfUpdateCount} peserta</strong> yang datanya diubah. Silakan unduh ulang Bukti Pendaftaran PDF terbaru.
                  </p>
                </div>
                <button
                  type="button"
                  onClick={() => handleDownloadRegistrationAll(participants, true)}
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

            {/* Collective Action Tools: Bulk Payment Upload + Add Excel Batch */}
            <section className="grid grid-cols-1 lg:grid-cols-2 gap-4">
              <div className="p-5 rounded-2xl bg-brand-surface/70 border border-white/10">
                <p className="font-heading font-bold text-xs uppercase text-brand-mint mb-1">
                  Unggah Bukti Pembayaran Kolektif
                </p>
                <p className="text-xs text-brand-lavender mb-3">
                  {selectedIds.length > 0
                    ? `Terpilih ${selectedIds.length} peserta. Unggah bukti bayar untuk membuka Nomor Tes peserta terpilih.`
                    : `Belum ada baris dicentang: unggahan akan diterapkan untuk seluruh ${participants.length} peserta.`}
                </p>
                <input
                  type="file"
                  accept="image/jpeg,image/png,application/pdf"
                  disabled={uploadingPayment}
                  onChange={handleBulkPaymentUpload}
                  className="w-full px-3 py-2 rounded-xl bg-brand-darker border border-white/15 text-xs text-brand-lavender file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-brand-mint file:text-brand-darker file:font-bold"
                />
              </div>

              <div className="p-5 rounded-2xl bg-brand-surface/70 border border-white/10">
                <div className="flex items-center justify-between gap-2 mb-1">
                  <p className="font-heading font-bold text-xs uppercase text-brand-mint">
                    Tambah Peserta Susulan (.xlsx)
                  </p>
                  <button
                    type="button"
                    onClick={downloadKolektifTemplate}
                    className="inline-flex items-center gap-1 text-xs font-bold text-white hover:text-brand-mint"
                  >
                    <FileSpreadsheet className="w-3.5 h-3.5" />
                    <span>Template</span>
                  </button>
                </div>
                <p className="text-xs text-brand-lavender mb-3">
                  Tambahkan peserta baru dari sekolah Anda dengan mengunggah file .xlsx tambahan.
                </p>
                <input
                  type="file"
                  accept=".xlsx,.xls"
                  disabled={addingBatch}
                  onChange={handleAddExcelBatch}
                  className="w-full px-3 py-2 rounded-xl bg-brand-darker border border-white/15 text-xs text-brand-lavender file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-white/15 file:text-white file:font-bold"
                />
              </div>
            </section>

            {/* Participants List (Responsive: Table on Desktop, Cards on Mobile) */}
            <section className="rounded-2xl bg-brand-surface/70 border border-white/10 p-5 sm:p-6">
              <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <h2 className="font-heading font-bold text-lg text-white">
                  Daftar Peserta Sekolah ({filteredParticipants.length})
                </h2>

                <div className="relative w-full sm:w-72">
                  <Search className="w-4 h-4 text-brand-lavender absolute left-3.5 top-1/2 -translate-y-1/2" />
                  <input
                    type="text"
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    placeholder="Cari nama atau kode..."
                    className="w-full pl-10 pr-4 py-2.5 rounded-xl bg-brand-darker border border-white/15 text-xs text-white placeholder:text-white/40 focus:outline-none focus:border-brand-mint"
                  />
                </div>
              </div>

              {/* Desktop Table */}
              <div className="hidden md:block overflow-x-auto rounded-xl border border-white/10">
                <table className="w-full text-left text-xs border-collapse">
                  <thead className="bg-brand-darker/80 text-white/85 uppercase tracking-wider border-b border-white/10">
                    <tr>
                      <th className="py-3 px-3 w-10">
                        <input
                          type="checkbox"
                          checked={
                            filteredParticipants.length > 0 &&
                            selectedIds.length === filteredParticipants.length
                          }
                          onChange={toggleSelectAll}
                          aria-label="Pilih semua peserta"
                        />
                      </th>
                      <th className="py-3 px-3">Kode &amp; Nama</th>
                      <th className="py-3 px-3">Akun Portal Siswa</th>
                      <th className="py-3 px-3">TTL &amp; Wali</th>
                      <th className="py-3 px-3">Pembayaran &amp; Verifikasi</th>
                      <th className="py-3 px-3">Nomor Tes</th>
                      <th className="py-3 px-3 text-right">Aksi</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-white/10">
                    {filteredParticipants.map((p) => (
                      <tr key={p.id} className="hover:bg-white/[0.02]">
                        <td className="py-3 px-3">
                          <input
                            type="checkbox"
                            checked={selectedIds.includes(p.id)}
                            onChange={() => toggleSelect(p.id)}
                            aria-label={`Pilih ${p.nama}`}
                          />
                        </td>
                        <td className="py-3 px-3">
                          <p className="font-mono font-bold text-brand-mint">{p.registrationCode}</p>
                          <p className="font-semibold text-white text-sm">{p.nama}</p>
                          {p.dataRevision > p.pdfDownloadedRevision && (
                            <p className="text-[11px] text-amber-300 mt-0.5">
                              Perlu unduh PDF revisi #{p.dataRevision}
                            </p>
                          )}
                        </td>
                        <td className="py-3 px-3">
                          <p className="font-mono font-bold text-white">
                            User: {p.portalUsername}
                          </p>
                          {getStudentPassword(p) ? (
                            <p className="font-mono font-bold text-brand-mint">
                              Pass: {getStudentPassword(p)}
                            </p>
                          ) : (
                            <button
                              type="button"
                              disabled={resettingPasswordId === p.id}
                              onClick={() => handleResetStudentPassword(p)}
                              className="mt-1 inline-flex items-center gap-1 px-2 py-1 rounded bg-white/10 hover:bg-white/15 text-[11px] font-bold text-brand-mint"
                            >
                              <KeyRound className="w-3 h-3" />
                              <span>
                                {resettingPasswordId === p.id
                                  ? 'Membuat...'
                                  : 'Buat / Reset Password'}
                              </span>
                            </button>
                          )}
                        </td>
                        <td className="py-3 px-3 text-brand-lavender">
                          <p>{formatTtlDisplay(p.tempatLahir, p.tanggalLahir)}</p>
                          <p>
                            {p.namaPenanggungJawab} ({p.noHpPenanggungJawab})
                          </p>
                        </td>
                        <td className="py-3 px-3">
                          <p
                            className={
                              p.hasPaymentProof ? 'text-brand-mint font-semibold' : 'text-amber-300'
                            }
                          >
                            {p.paymentStatus === 'lunas'
                              ? 'Lunas'
                              : p.hasPaymentProof
                              ? 'Bukti Diunggah'
                              : 'Belum Bayar'}
                          </p>
                          <p className="text-brand-lavender capitalize">
                            Verifikasi: {p.verificationStatus}
                          </p>
                        </td>
                        <td className="py-3 px-3 font-mono">
                          {!p.hasPaymentProof ? (
                            <span className="text-white/40">Terkunci</span>
                          ) : (
                            <span className="text-white font-bold">
                              {p.nomorTes || 'Siap (Menunggu Admin)'}
                            </span>
                          )}
                        </td>
                        <td className="py-3 px-3">
                          <div className="flex items-center justify-end gap-1.5">
                            <button
                              type="button"
                              onClick={() => openEditModal(p)}
                              className="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-white"
                              title="Edit biodata"
                            >
                              <Edit3 className="w-3.5 h-3.5" />
                            </button>
                            <button
                              type="button"
                              onClick={() => handleDownloadRegistrationAll([p])}
                              className="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-brand-mint"
                              title="Unduh Bukti Pendaftaran PDF"
                            >
                              <Download className="w-3.5 h-3.5" />
                            </button>
                            <button
                              type="button"
                              disabled={!p.hasPaymentProof}
                              onClick={() => handleDownloadTestCards([p])}
                              className="px-2.5 py-1.5 rounded-lg bg-brand-mint disabled:bg-white/5 text-brand-darker disabled:text-white/30 font-bold"
                              title="Unduh Nomor Tes PDF"
                            >
                              {p.hasPaymentProof ? 'Tes' : <Lock className="w-3.5 h-3.5" />}
                            </button>
                          </div>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>

              {/* Mobile Card List */}
              <div className="md:hidden space-y-3">
                {filteredParticipants.map((p) => (
                  <div
                    key={p.id}
                    className="p-4 rounded-xl bg-brand-darker/70 border border-white/10 space-y-3"
                  >
                    <div className="flex items-start justify-between gap-3">
                      <div>
                        <p className="font-mono text-xs font-bold text-brand-mint">
                          {p.registrationCode}
                        </p>
                        <h3 className="font-heading font-bold text-base text-white">{p.nama}</h3>
                        <p className="text-xs text-brand-lavender">
                          {formatTtlDisplay(p.tempatLahir, p.tanggalLahir)}
                        </p>
                      </div>
                      <input
                        type="checkbox"
                        checked={selectedIds.includes(p.id)}
                        onChange={() => toggleSelect(p.id)}
                        className="w-5 h-5"
                        aria-label={`Pilih ${p.nama}`}
                      />
                    </div>

                    <div className="text-xs text-brand-lavender space-y-1.5 pt-2 border-t border-white/10">
                      <div className="flex flex-wrap items-center justify-between gap-2">
                        <span className="font-mono font-bold text-white">
                          User: {p.portalUsername}
                        </span>
                        {getStudentPassword(p) ? (
                          <span className="font-mono font-bold text-brand-mint">
                            Pass: {getStudentPassword(p)}
                          </span>
                        ) : (
                          <button
                            type="button"
                            disabled={resettingPasswordId === p.id}
                            onClick={() => handleResetStudentPassword(p)}
                            className="inline-flex items-center gap-1 px-2 py-1 rounded bg-white/10 text-[11px] font-bold text-brand-mint"
                          >
                            <KeyRound className="w-3 h-3" />
                            <span>
                              {resettingPasswordId === p.id ? 'Membuat...' : 'Reset Password'}
                            </span>
                          </button>
                        )}
                      </div>
                      <p>
                        Pembayaran:{' '}
                        <span className={p.hasPaymentProof ? 'text-brand-mint' : 'text-amber-300'}>
                          {p.hasPaymentProof ? 'Sudah diunggah' : 'Belum bayar'}
                        </span>{' '}
                        · Verifikasi: {p.verificationStatus}
                      </p>
                      <p>
                        Nomor Tes:{' '}
                        <span className="font-mono text-white">
                          {p.hasPaymentProof ? p.nomorTes || 'Menunggu rilis' : 'Terkunci'}
                        </span>
                      </p>
                    </div>

                    <div className="flex flex-wrap gap-2 pt-1">
                      <button
                        type="button"
                        onClick={() => openEditModal(p)}
                        className="flex-1 px-3 py-2 rounded-lg bg-white/10 text-xs font-bold text-white"
                      >
                        Edit Data
                      </button>
                      <button
                        type="button"
                        onClick={() => handleDownloadRegistrationAll([p])}
                        className="flex-1 px-3 py-2 rounded-lg bg-white/10 text-xs font-bold text-brand-mint"
                      >
                        Bukti PDF
                      </button>
                      <button
                        type="button"
                        disabled={!p.hasPaymentProof}
                        onClick={() => handleDownloadTestCards([p])}
                        className="flex-1 px-3 py-2 rounded-lg bg-brand-mint disabled:bg-white/5 text-brand-darker disabled:text-white/30 text-xs font-bold"
                      >
                        Nomor Tes
                      </button>
                    </div>
                  </div>
                ))}
              </div>
            </section>
          </div>
        ) : null}

        {/* Edit Modal */}
        {editingParticipant && (
          <div
            className="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
          >
            <div className="w-full max-w-lg rounded-2xl bg-brand-surface border border-white/15 p-6">
              <div className="flex items-center justify-between gap-3 mb-4">
                <div>
                  <p className="text-xs font-mono text-brand-mint">
                    {editingParticipant.registrationCode}
                  </p>
                  <h3 className="font-heading font-bold text-lg text-white">
                    Perbaiki Biodata Peserta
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

              <form onSubmit={handleSaveEdit} className="space-y-3">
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
                    className="px-6 py-2.5 rounded-full bg-brand-mint text-brand-darker text-xs font-extrabold uppercase"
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
