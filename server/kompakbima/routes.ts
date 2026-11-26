import express from 'express';
import type { NextFunction, Request, Response } from 'express';
import type {
  AuthRole,
  ParticipantBiodataInput,
  PaymentStatus,
  RankingRowInput,
  TestCredentialRowInput,
  VerificationStatus,
} from '../../src/features/kompakbima/types.ts';
import { kompakbimaRepo } from './repository.ts';
import {
  sanitizeText,
  signSessionToken,
  validatePaymentProof,
  validateSafeHttpUrl,
  verifySessionToken,
} from './security.ts';
import type { SessionPayload } from './security.ts';

interface AuthenticatedRequest extends Request {
  auth?: SessionPayload;
}

function isValidIsoDate(value: string): boolean {
  if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
  const parsed = new Date(`${value}T00:00:00Z`);
  return !Number.isNaN(parsed.getTime()) && parsed.toISOString().slice(0, 10) === value;
}

function validateBiodata(raw: unknown): ParticipantBiodataInput | null {
  if (!raw || typeof raw !== 'object') return null;
  const obj = raw as Record<string, unknown>;
  const nama = sanitizeText(obj.nama, 150);
  const alamat = sanitizeText(obj.alamat, 300);
  const tempatLahir = sanitizeText(obj.tempatLahir, 100);
  const tanggalLahir = sanitizeText(obj.tanggalLahir, 20);
  const asalSekolah = sanitizeText(obj.asalSekolah, 150);
  const namaPenanggungJawab = sanitizeText(obj.namaPenanggungJawab, 150);
  const noHpPenanggungJawab = sanitizeText(obj.noHpPenanggungJawab, 32);

  if (
    !nama ||
    !alamat ||
    !tempatLahir ||
    !isValidIsoDate(tanggalLahir) ||
    !asalSekolah ||
    !namaPenanggungJawab ||
    !noHpPenanggungJawab
  ) {
    return null;
  }

  return {
    nama,
    alamat,
    tempatLahir,
    tanggalLahir,
    asalSekolah,
    namaPenanggungJawab,
    noHpPenanggungJawab,
  };
}

function requireRole(allowedRole: AuthRole) {
  return (req: AuthenticatedRequest, res: Response, next: NextFunction) => {
    const authHeader = req.headers.authorization;
    if (!authHeader || !authHeader.startsWith('Bearer ')) {
      res.status(401).json({ error: 'Silakan masuk terlebih dahulu.' });
      return;
    }

    const token = authHeader.slice('Bearer '.length).trim();
    const payload = verifySessionToken(token);
    if (!payload || payload.role !== allowedRole) {
      res.status(403).json({ error: 'Akses ditolak atau sesi telah berakhir.' });
      return;
    }

    req.auth = payload;
    next();
  };
}

export function createKompakbimaRouter(): express.Router {
  const router = express.Router();

  // Public settings (notice: examLink is NEVER returned in public/coordinator settings unless enabled for student)
  router.get('/settings', (_req: Request, res: Response) => {
    const settings = kompakbimaRepo.getSettings();
    res.json({
      ...settings,
      examLink: '',
    });
  });

  // Mandiri registration
  router.post('/register/mandiri', (req: Request, res: Response) => {
    const settings = kompakbimaRepo.getSettings();
    if (!settings.registrationOpen) {
      res.status(403).json({ error: 'Pendaftaran KOMPAKBIMA sedang ditutup oleh panitia.' });
      return;
    }

    const biodata = validateBiodata(req.body?.biodata ?? req.body);
    if (!biodata) {
      res.status(400).json({
        error:
          'Semua kolom wajib (Nama, Alamat, Tempat Lahir, Tanggal Lahir, Asal Sekolah, Nama Orang Tua/Guru, No. HP) harus diisi dengan benar.',
      });
      return;
    }

    let proof = null;
    if (req.body?.paymentProof) {
      proof = validatePaymentProof(req.body.paymentProof);
      if (!proof) {
        res.status(400).json({
          error: 'Format bukti pembayaran harus JPG, PNG, atau PDF dengan ukuran maksimal 2,5 MB.',
        });
        return;
      }
    }

    const receipt = kompakbimaRepo.registerMandiri(biodata, proof);
    const token = signSessionToken(receipt.participant.id, 'peserta');
    const examSettings = kompakbimaRepo.getPublicExamSettingsForStudent();

    res.status(201).json({
      token,
      role: 'peserta',
      receipt,
      examSettings,
    });
  });

  // Kolektif registration (Coordinator account + batch .xlsx student rows)
  router.post('/register/kolektif', (req: Request, res: Response) => {
    const settings = kompakbimaRepo.getSettings();
    if (!settings.registrationOpen) {
      res.status(403).json({ error: 'Pendaftaran KOMPAKBIMA sedang ditutup oleh panitia.' });
      return;
    }

    const namaGuru = sanitizeText(req.body?.namaGuru, 150);
    const asalSekolah = sanitizeText(req.body?.asalSekolah, 150);
    const noHpGuru = sanitizeText(req.body?.noHpGuru, 32);
    const preferredUsername = sanitizeText(req.body?.preferredUsername, 40);
    const customPassword = typeof req.body?.customPassword === 'string' ? req.body.customPassword : '';
    const rawRows = Array.isArray(req.body?.rows) ? req.body.rows : [];

    if (!namaGuru || !asalSekolah || !noHpGuru) {
      res.status(400).json({
        error: 'Data Guru Penanggung Jawab (Nama, Asal Sekolah, dan No. HP) wajib dilengkapi.',
      });
      return;
    }

    if (rawRows.length === 0 || rawRows.length > 300) {
      res.status(400).json({
        error: 'Daftar peserta dari file .xlsx harus berisi minimal 1 dan maksimal 300 baris.',
      });
      return;
    }

    const validatedRows: ParticipantBiodataInput[] = [];
    for (let i = 0; i < rawRows.length; i++) {
      const parsedRow = validateBiodata(rawRows[i]);
      if (!parsedRow) {
        res.status(400).json({
          error: `Baris peserta ke-${i + 1} belum lengkap. Pastikan seluruh kolom wajib terisi.`,
        });
        return;
      }
      validatedRows.push(parsedRow);
    }

    const result = kompakbimaRepo.registerKolektif({
      namaGuru,
      asalSekolah,
      noHpGuru,
      preferredUsername,
      customPassword,
      rows: validatedRows,
    });

    const token = signSessionToken(result.coordinator.id, 'koordinator');

    res.status(201).json({
      token,
      role: 'koordinator',
      ...result,
    });
  });

  // Unified Portal Login (Peserta Mandiri / Siswa Kolektif / Guru Koordinator)
  router.post('/login', (req: Request, res: Response) => {
    const username = sanitizeText(req.body?.username, 80);
    const password = typeof req.body?.password === 'string' ? req.body.password : '';

    if (!username || !password) {
      res.status(400).json({ error: 'Username dan password wajib diisi.' });
      return;
    }

    const authResult = kompakbimaRepo.authenticatePortal(username, password);
    if (!authResult) {
      res.status(401).json({ error: 'Username atau password tidak sesuai.' });
      return;
    }

    if (authResult.role === 'koordinator') {
      const token = signSessionToken(authResult.coordinator.id, 'koordinator');
      res.json({
        token,
        role: 'koordinator',
        coordinator: authResult.coordinator,
      });
      return;
    }

    const token = signSessionToken(authResult.participant.id, 'peserta');
    res.json({
      token,
      role: 'peserta',
      participant: authResult.participant,
      examSettings: kompakbimaRepo.getPublicExamSettingsForStudent(),
    });
  });

  // ---- PESERTA ROUTES ----
  router.get('/peserta/me', requireRole('peserta'), (req: AuthenticatedRequest, res: Response) => {
    const participant = kompakbimaRepo.getParticipantById(req.auth!.sub);
    if (!participant) {
      res.status(404).json({ error: 'Data peserta tidak ditemukan.' });
      return;
    }
    res.json({
      participant,
      settings: kompakbimaRepo.getSettings(),
      examSettings: kompakbimaRepo.getPublicExamSettingsForStudent(),
    });
  });

  router.patch('/peserta/me', requireRole('peserta'), (req: AuthenticatedRequest, res: Response) => {
    const biodata = validateBiodata(req.body);
    if (!biodata) {
      res.status(400).json({ error: 'Semua kolom biodata wajib diisi dengan lengkap.' });
      return;
    }
    const updated = kompakbimaRepo.updateParticipantBiodata(req.auth!.sub, biodata);
    if (!updated) {
      res.status(404).json({ error: 'Data peserta tidak ditemukan.' });
      return;
    }
    res.json({ participant: updated });
  });

  router.post(
    '/peserta/me/payment',
    requireRole('peserta'),
    (req: AuthenticatedRequest, res: Response) => {
      const proof = validatePaymentProof(req.body?.paymentProof ?? req.body);
      if (!proof) {
        res.status(400).json({
          error: 'File bukti pembayaran harus berupa JPG, PNG, atau PDF maksimal 2,5 MB.',
        });
        return;
      }
      const updated = kompakbimaRepo.uploadPaymentProofForParticipants([req.auth!.sub], proof);
      if (updated.length === 0) {
        res.status(404).json({ error: 'Data peserta tidak ditemukan.' });
        return;
      }
      res.json({ participant: updated[0] });
    }
  );

  router.post(
    '/peserta/me/pdf-downloaded',
    requireRole('peserta'),
    (req: AuthenticatedRequest, res: Response) => {
      const updated = kompakbimaRepo.markPdfDownloaded([req.auth!.sub]);
      if (updated.length === 0) {
        res.status(404).json({ error: 'Data peserta tidak ditemukan.' });
        return;
      }
      res.json({ participant: updated[0] });
    }
  );

  // ---- KOORDINATOR ROUTES (Strictly NO exam link exposed!) ----
  router.get(
    '/koordinator/workspace',
    requireRole('koordinator'),
    (req: AuthenticatedRequest, res: Response) => {
      const workspace = kompakbimaRepo.getCoordinatorWorkspace(req.auth!.sub);
      if (!workspace) {
        res.status(404).json({ error: 'Data koordinator tidak ditemukan.' });
        return;
      }
      const settings = kompakbimaRepo.getSettings();
      res.json({
        ...workspace,
        settings: {
          ...settings,
          examLink: '',
          examLinkEnabled: false,
        },
      });
    }
  );

  router.post(
    '/koordinator/participants/batch',
    requireRole('koordinator'),
    (req: AuthenticatedRequest, res: Response) => {
      const settings = kompakbimaRepo.getSettings();
      if (!settings.registrationOpen) {
        res.status(403).json({ error: 'Penambahan peserta ditutup oleh panitia.' });
        return;
      }

      const rawRows = Array.isArray(req.body?.rows) ? req.body.rows : [];
      if (rawRows.length === 0 || rawRows.length > 200) {
        res.status(400).json({ error: 'Minimal 1 dan maksimal 200 baris peserta per unggahan.' });
        return;
      }

      const validatedRows: ParticipantBiodataInput[] = [];
      for (let i = 0; i < rawRows.length; i++) {
        const parsedRow = validateBiodata(rawRows[i]);
        if (!parsedRow) {
          res.status(400).json({ error: `Baris ke-${i + 1} tidak lengkap.` });
          return;
        }
        validatedRows.push(parsedRow);
      }

      const receipts = kompakbimaRepo.addCollectiveParticipants(req.auth!.sub, validatedRows);
      if (!receipts) {
        res.status(404).json({ error: 'Akun koordinator tidak ditemukan.' });
        return;
      }
      res.status(201).json({ receipts });
    }
  );

  router.patch(
    '/koordinator/participants/:id',
    requireRole('koordinator'),
    (req: AuthenticatedRequest, res: Response) => {
      const biodata = validateBiodata(req.body);
      if (!biodata) {
        res.status(400).json({ error: 'Semua kolom biodata wajib diisi.' });
        return;
      }
      const updated = kompakbimaRepo.updateParticipantBiodata(
        req.params.id,
        biodata,
        req.auth!.sub
      );
      if (!updated) {
        res.status(404).json({ error: 'Peserta tidak ditemukan atau bukan binaan Anda.' });
        return;
      }
      res.json({ participant: updated });
    }
  );

  router.post(
    '/koordinator/payment',
    requireRole('koordinator'),
    (req: AuthenticatedRequest, res: Response) => {
      const participantIds = Array.isArray(req.body?.participantIds)
        ? req.body.participantIds.filter((id: unknown): id is string => typeof id === 'string')
        : [];
      if (participantIds.length === 0) {
        res.status(400).json({ error: 'Pilih minimal 1 peserta untuk unggah bukti pembayaran.' });
        return;
      }

      const proof = validatePaymentProof(req.body?.paymentProof);
      if (!proof) {
        res.status(400).json({
          error: 'Bukti pembayaran harus berformat JPG, PNG, atau PDF maksimal 2,5 MB.',
        });
        return;
      }

      const updated = kompakbimaRepo.uploadPaymentProofForParticipants(
        participantIds,
        proof,
        req.auth!.sub
      );
      res.json({ updated });
    }
  );

  router.post(
    '/koordinator/pdf-downloaded',
    requireRole('koordinator'),
    (req: AuthenticatedRequest, res: Response) => {
      const participantIds = Array.isArray(req.body?.participantIds)
        ? req.body.participantIds.filter((id: unknown): id is string => typeof id === 'string')
        : [];
      const updated = kompakbimaRepo.markPdfDownloaded(participantIds, req.auth!.sub);
      res.json({ updated });
    }
  );

  router.post(
    '/koordinator/participants/:id/reset-password',
    requireRole('koordinator'),
    (req: AuthenticatedRequest, res: Response) => {
      const result = kompakbimaRepo.resetCollectiveParticipantPassword(
        req.params.id,
        req.auth!.sub
      );
      if (!result) {
        res.status(404).json({ error: 'Peserta tidak ditemukan atau bukan binaan Anda.' });
        return;
      }
      res.json(result);
    }
  );

  // ---- ADMIN ROUTES ----
  router.get('/admin/status', (_req: Request, res: Response) => {
    res.json(kompakbimaRepo.getAdminStatus());
  });

  router.post('/admin/claim', (req: Request, res: Response) => {
    const passcode = typeof req.body?.passcode === 'string' ? req.body.passcode.trim() : '';
    if (passcode.length < 6) {
      res.status(400).json({ error: 'Passcode admin minimal 6 karakter.' });
      return;
    }
    const ok = kompakbimaRepo.claimAdminPasscode(passcode);
    if (!ok) {
      res.status(409).json({ error: 'Passcode admin sudah pernah diatur sebelumnya.' });
      return;
    }
    const token = signSessionToken('admin-panitia', 'admin');
    res.status(201).json({ token, role: 'admin' });
  });

  router.post('/admin/login', (req: Request, res: Response) => {
    const username = sanitizeText(req.body?.username, 80);
    const password =
      typeof req.body?.password === 'string'
        ? req.body.password
        : typeof req.body?.passcode === 'string'
        ? req.body.passcode
        : '';

    if (!username || !password || !kompakbimaRepo.verifyAdminCredentials(username, password)) {
      res.status(401).json({ error: 'Username atau password admin tidak sesuai.' });
      return;
    }
    const token = signSessionToken('admin-panitia', 'admin');
    res.json({ token, role: 'admin' });
  });

  router.get('/admin/overview', requireRole('admin'), (_req: AuthenticatedRequest, res: Response) => {
    res.json(kompakbimaRepo.getAdminOverview());
  });

  router.patch(
    '/admin/participants/:id/verify',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const verificationStatus = req.body?.verificationStatus as VerificationStatus | undefined;
      const paymentStatus = req.body?.paymentStatus as PaymentStatus | undefined;
      const verificationNote = req.body?.verificationNote as string | null | undefined;

      const updated = kompakbimaRepo.adminUpdateVerification(req.params.id, {
        verificationStatus,
        paymentStatus,
        verificationNote,
      });
      if (!updated) {
        res.status(404).json({ error: 'Peserta tidak ditemukan.' });
        return;
      }
      res.json({ participant: updated });
    }
  );

  router.patch(
    '/admin/participants/:id',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const biodata = validateBiodata(req.body);
      if (!biodata) {
        res.status(400).json({
          error: 'Semua kolom biodata (termasuk Tempat & Tanggal Lahir) wajib diisi dengan benar.',
        });
        return;
      }

      const verificationStatus = req.body?.verificationStatus as VerificationStatus | undefined;
      const paymentStatus = req.body?.paymentStatus as PaymentStatus | undefined;
      const verificationNote = req.body?.verificationNote as string | null | undefined;

      const updated = kompakbimaRepo.adminUpdateParticipant(req.params.id, biodata, {
        verificationStatus,
        paymentStatus,
        verificationNote,
      });
      if (!updated) {
        res.status(404).json({ error: 'Peserta tidak ditemukan.' });
        return;
      }
      res.json({ participant: updated });
    }
  );

  router.delete(
    '/admin/participants/:id',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const deleted = kompakbimaRepo.adminDeleteParticipant(req.params.id);
      if (!deleted) {
        res.status(404).json({ error: 'Peserta tidak ditemukan.' });
        return;
      }
      res.json({ deleted: true });
    }
  );

  router.post(
    '/admin/participants/:id/reset-password',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const result = kompakbimaRepo.adminResetParticipantPassword(req.params.id);
      if (!result) {
        res.status(404).json({ error: 'Peserta tidak ditemukan.' });
        return;
      }
      res.json(result);
    }
  );

  router.post(
    '/admin/pdf-downloaded',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const participantIds = Array.isArray(req.body?.participantIds)
        ? req.body.participantIds.filter((id: unknown): id is string => typeof id === 'string')
        : [];
      const updated = kompakbimaRepo.markPdfDownloaded(participantIds);
      res.json({ updated });
    }
  );

  router.post(
    '/admin/coordinators/:id/reset-password',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const result = kompakbimaRepo.adminResetCoordinatorPassword(req.params.id);
      if (!result) {
        res.status(404).json({ error: 'Koordinator tidak ditemukan.' });
        return;
      }
      res.json(result);
    }
  );

  router.post(
    '/admin/import/test-credentials',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const rawRows = Array.isArray(req.body?.rows) ? req.body.rows : [];
      if (rawRows.length === 0 || rawRows.length > 2000) {
        res.status(400).json({ error: 'File harus berisi antara 1 hingga 2000 baris data.' });
        return;
      }

      const rows: TestCredentialRowInput[] = rawRows.map((r: Record<string, unknown>) => ({
        registrationCode: sanitizeText(r.registrationCode, 40),
        nomorTes: sanitizeText(r.nomorTes, 64),
        testUsername: sanitizeText(r.testUsername, 80),
        testPassword: sanitizeText(r.testPassword, 80),
      }));

      const result = kompakbimaRepo.adminImportTestCredentials(rows);
      res.json(result);
    }
  );

  router.post(
    '/admin/import/rankings',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const rawRows = Array.isArray(req.body?.rows) ? req.body.rows : [];
      if (rawRows.length === 0 || rawRows.length > 2000) {
        res.status(400).json({ error: 'File harus berisi antara 1 hingga 2000 baris peringkat.' });
        return;
      }

      const rows: RankingRowInput[] = rawRows.map((r: Record<string, unknown>) => ({
        registrationCode: sanitizeText(r.registrationCode, 40),
        peringkat: Number(r.peringkat),
        skorAkhir:
          r.skorAkhir !== undefined && r.skorAkhir !== null && r.skorAkhir !== ''
            ? Number(r.skorAkhir)
            : null,
        goldenTicket: Boolean(r.goldenTicket),
      }));

      const result = kompakbimaRepo.adminImportRankings(rows);
      res.json(result);
    }
  );

  router.patch(
    '/admin/settings',
    requireRole('admin'),
    (req: AuthenticatedRequest, res: Response) => {
      const examLink = typeof req.body?.examLink === 'string' ? req.body.examLink.trim() : undefined;
      if (examLink !== undefined && !validateSafeHttpUrl(examLink)) {
        res.status(400).json({ error: 'Link ujian harus diawali dengan https:// atau http://' });
        return;
      }

      const updated = kompakbimaRepo.adminUpdateSettings({
        registrationOpen:
          typeof req.body?.registrationOpen === 'boolean' ? req.body.registrationOpen : undefined,
        examLink,
        examLinkEnabled:
          typeof req.body?.examLinkEnabled === 'boolean' ? req.body.examLinkEnabled : undefined,
      });

      res.json({ settings: updated });
    }
  );

  return router;
}
