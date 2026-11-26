import crypto from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import type {
  AdminCoordinatorView,
  AdminParticipantView,
  KompakbimaAdminStats,
  KompakbimaCoordinatorPublic,
  KompakbimaParticipantPublic,
  KompakbimaSettingsPublic,
  ParticipantBiodataInput,
  PaymentProofPayload,
  PaymentStatus,
  RankingRowInput,
  RegisteredParticipantReceipt,
  TestCredentialRowInput,
  VerificationStatus,
} from '../../src/features/kompakbima/types.ts';
import {
  decryptPortalPassword,
  encryptPortalPassword,
  generateReadablePassword,
  hashPassword,
  isCredentialKeyConfigured,
  sanitizeText,
  verifyPassword,
} from './security.ts';

interface ParticipantRecord {
  id: string;
  registrationCode: string;
  registrationType: 'mandiri' | 'kolektif';
  coordinatorId: string | null;
  portalUsername: string;
  portalPasswordHash: string;
  portalPasswordEncrypted?: string | null;
  nama: string;
  alamat: string;
  tempatLahir: string;
  tanggalLahir: string;
  asalSekolah: string;
  namaPenanggungJawab: string;
  noHpPenanggungJawab: string;
  paymentProofFileName: string | null;
  paymentProofDataUrl: string | null;
  paymentUploadedAt: string | null;
  paymentStatus: PaymentStatus;
  verificationStatus: VerificationStatus;
  verificationNote: string | null;
  dataRevision: number;
  pdfDownloadedRevision: number;
  nomorTes: string | null;
  testUsername: string | null;
  testPassword: string | null;
  peringkat: number | null;
  skorAkhir: number | null;
  goldenTicket: boolean;
  createdAt: string;
  updatedAt: string;
}

interface CoordinatorRecord {
  id: string;
  portalUsername: string;
  portalPasswordHash: string;
  portalPasswordEncrypted?: string | null;
  namaGuru: string;
  asalSekolah: string;
  noHpGuru: string;
  createdAt: string;
}

interface SettingsRecord {
  registrationOpen: boolean;
  examLink: string;
  examLinkEnabled: boolean;
  updatedAt: string;
}

interface AdminRecord {
  username: string;
  claimedPasscodeHash: string | null;
  claimedAt: string | null;
}

interface KompakbimaDatabaseState {
  sequenceNumber: number;
  coordinators: CoordinatorRecord[];
  participants: ParticipantRecord[];
  settings: SettingsRecord;
  admin: AdminRecord;
}

const DATA_DIR = path.resolve(process.cwd(), '.data');
const DB_FILE = path.join(DATA_DIR, 'kompakbima-ppdb.json');

function createDefaultAdminRecord(): AdminRecord {
  return {
    username: 'admin',
    claimedPasscodeHash: hashPassword('admin123'),
    claimedAt: new Date().toISOString(),
  };
}

function createInitialState(): KompakbimaDatabaseState {
  return {
    sequenceNumber: 0,
    coordinators: [],
    participants: [],
    settings: {
      registrationOpen: true,
      examLink: '',
      examLinkEnabled: false,
      updatedAt: new Date().toISOString(),
    },
    admin: createDefaultAdminRecord(),
  };
}

function loadState(): KompakbimaDatabaseState {
  try {
    if (!fs.existsSync(DB_FILE)) {
      return createInitialState();
    }
    const raw = fs.readFileSync(DB_FILE, 'utf8');
    const parsed = JSON.parse(raw) as KompakbimaDatabaseState;
    if (!parsed || !Array.isArray(parsed.participants) || !Array.isArray(parsed.coordinators)) {
      return createInitialState();
    }
    if (!parsed.admin || !parsed.admin.claimedPasscodeHash) {
      parsed.admin = createDefaultAdminRecord();
    } else if (!parsed.admin.username) {
      parsed.admin.username = 'admin';
    }
    return parsed;
  } catch {
    return createInitialState();
  }
}

function saveState(state: KompakbimaDatabaseState): void {
  if (!fs.existsSync(DATA_DIR)) {
    fs.mkdirSync(DATA_DIR, { recursive: true });
  }
  const tempFile = `${DB_FILE}.${process.pid}.tmp`;
  fs.writeFileSync(tempFile, JSON.stringify(state, null, 2), 'utf8');
  fs.renameSync(tempFile, DB_FILE);
}

function toPublicParticipant(record: ParticipantRecord): KompakbimaParticipantPublic {
  return {
    id: record.id,
    registrationCode: record.registrationCode,
    registrationType: record.registrationType,
    coordinatorId: record.coordinatorId,
    portalUsername: record.portalUsername,
    nama: record.nama,
    alamat: record.alamat,
    tempatLahir: record.tempatLahir,
    tanggalLahir: record.tanggalLahir,
    asalSekolah: record.asalSekolah,
    namaPenanggungJawab: record.namaPenanggungJawab,
    noHpPenanggungJawab: record.noHpPenanggungJawab,
    hasPaymentProof: Boolean(record.paymentProofDataUrl),
    paymentProofFileName: record.paymentProofFileName,
    paymentProofDataUrl: record.paymentProofDataUrl,
    paymentUploadedAt: record.paymentUploadedAt,
    paymentStatus: record.paymentStatus,
    verificationStatus: record.verificationStatus,
    verificationNote: record.verificationNote,
    dataRevision: record.dataRevision,
    pdfDownloadedRevision: record.pdfDownloadedRevision,
    nomorTes: record.nomorTes,
    testUsername: record.testUsername,
    testPassword: record.testPassword,
    peringkat: record.peringkat,
    skorAkhir: record.skorAkhir,
    goldenTicket: record.goldenTicket,
    createdAt: record.createdAt,
    updatedAt: record.updatedAt,
  };
}

function toPublicCoordinator(record: CoordinatorRecord): KompakbimaCoordinatorPublic {
  return {
    id: record.id,
    portalUsername: record.portalUsername,
    namaGuru: record.namaGuru,
    asalSekolah: record.asalSekolah,
    noHpGuru: record.noHpGuru,
    createdAt: record.createdAt,
  };
}

function toParticipantWithCredential(record: ParticipantRecord): AdminParticipantView {
  return {
    ...toPublicParticipant(record),
    portalPassword: decryptPortalPassword(record.portalPasswordEncrypted),
  };
}

function toCoordinatorWithCredential(record: CoordinatorRecord): AdminCoordinatorView {
  return {
    ...toPublicCoordinator(record),
    portalPassword: decryptPortalPassword(record.portalPasswordEncrypted),
  };
}

function formatRegistrationCode(seq: number): string {
  return `KPB-2027-${String(seq).padStart(4, '0')}`;
}

function formatStudentUsername(seq: number): string {
  return `kpb27${String(seq).padStart(4, '0')}`;
}

/**
 * Data-First Repository KOMPAKBIMA.
 * Dirancang agar mudah diganti dari adapter file JSON ke adapter SQL DB PPDB
 * tanpa mengubah endpoint maupun komponen UI.
 */
class KompakbimaRepository {
  private state: KompakbimaDatabaseState;

  constructor() {
    this.state = loadState();
  }

  private persist(): void {
    saveState(this.state);
  }

  getSettings(): KompakbimaSettingsPublic {
    return {
      registrationOpen: this.state.settings.registrationOpen,
      registrationDeadlineLabel: '7 – 16 Januari 2027 (Pukul 12.00 WIB)',
      verificationPeriodLabel: '19 – 21 Januari 2027',
      testDateLabel: '24 Januari 2027',
      subjects: ['Bahasa Indonesia', 'IPA', 'Matematika', 'Pendidikan Agama'],
      feeAmount: 25000,
      goldenTicketQuota: 200,
      examLink: this.state.settings.examLink,
      examLinkEnabled: this.state.settings.examLinkEnabled,
    };
  }

  getPublicExamSettingsForStudent(): { examLink: string | null; examLinkEnabled: boolean } {
    return {
      examLink: this.state.settings.examLinkEnabled ? this.state.settings.examLink : null,
      examLinkEnabled: this.state.settings.examLinkEnabled,
    };
  }

  registerMandiri(
    biodata: ParticipantBiodataInput,
    paymentProof?: PaymentProofPayload | null
  ): RegisteredParticipantReceipt {
    this.state.sequenceNumber += 1;
    const seq = this.state.sequenceNumber;
    const registrationCode = formatRegistrationCode(seq);
    const portalUsername = formatStudentUsername(seq);
    const initialPortalPassword = generateReadablePassword(8);
    const now = new Date().toISOString();

    const record: ParticipantRecord = {
      id: crypto.randomUUID(),
      registrationCode,
      registrationType: 'mandiri',
      coordinatorId: null,
      portalUsername,
      portalPasswordHash: hashPassword(initialPortalPassword),
      portalPasswordEncrypted: encryptPortalPassword(initialPortalPassword),
      nama: sanitizeText(biodata.nama, 150),
      alamat: sanitizeText(biodata.alamat, 300),
      tempatLahir: sanitizeText(biodata.tempatLahir, 100),
      tanggalLahir: sanitizeText(biodata.tanggalLahir, 20),
      asalSekolah: sanitizeText(biodata.asalSekolah, 150),
      namaPenanggungJawab: sanitizeText(biodata.namaPenanggungJawab, 150),
      noHpPenanggungJawab: sanitizeText(biodata.noHpPenanggungJawab, 32),
      paymentProofFileName: paymentProof ? paymentProof.fileName : null,
      paymentProofDataUrl: paymentProof ? paymentProof.dataUrl : null,
      paymentUploadedAt: paymentProof ? now : null,
      paymentStatus: paymentProof ? 'menunggu_verifikasi' : 'belum_bayar',
      verificationStatus: 'menunggu',
      verificationNote: null,
      dataRevision: 1,
      pdfDownloadedRevision: 1,
      nomorTes: null,
      testUsername: null,
      testPassword: null,
      peringkat: null,
      skorAkhir: null,
      goldenTicket: false,
      createdAt: now,
      updatedAt: now,
    };

    this.state.participants.push(record);
    this.persist();

    return {
      participant: toPublicParticipant(record),
      initialPortalPassword,
    };
  }

  registerKolektif(input: {
    namaGuru: string;
    asalSekolah: string;
    noHpGuru: string;
    preferredUsername?: string;
    customPassword?: string;
    rows: ParticipantBiodataInput[];
  }): {
    coordinator: KompakbimaCoordinatorPublic;
    coordinatorUsername: string;
    coordinatorPassword: string;
    receipts: RegisteredParticipantReceipt[];
  } {
    const cleanUsernameBase = sanitizeText(input.preferredUsername || '', 40)
      .toLowerCase()
      .replace(/[^a-z0-9._-]/g, '');

    let coordinatorUsername = cleanUsernameBase || `koor_${crypto.randomBytes(3).toString('hex')}`;
    const usernameExists =
      this.state.coordinators.some((c) => c.portalUsername === coordinatorUsername) ||
      this.state.participants.some((p) => p.portalUsername === coordinatorUsername);

    if (usernameExists) {
      coordinatorUsername = `${coordinatorUsername}_${crypto.randomBytes(2).toString('hex')}`;
    }

    const coordinatorPassword =
      input.customPassword && input.customPassword.trim().length >= 6
        ? input.customPassword.trim()
        : generateReadablePassword(8);

    const now = new Date().toISOString();
    const coordinator: CoordinatorRecord = {
      id: crypto.randomUUID(),
      portalUsername: coordinatorUsername,
      portalPasswordHash: hashPassword(coordinatorPassword),
      portalPasswordEncrypted: encryptPortalPassword(coordinatorPassword),
      namaGuru: sanitizeText(input.namaGuru, 150),
      asalSekolah: sanitizeText(input.asalSekolah, 150),
      noHpGuru: sanitizeText(input.noHpGuru, 32),
      createdAt: now,
    };

    const receipts: RegisteredParticipantReceipt[] = [];
    for (const row of input.rows) {
      this.state.sequenceNumber += 1;
      const seq = this.state.sequenceNumber;
      const registrationCode = formatRegistrationCode(seq);
      const portalUsername = formatStudentUsername(seq);
      const initialPortalPassword = generateReadablePassword(8);

      const participant: ParticipantRecord = {
        id: crypto.randomUUID(),
        registrationCode,
        registrationType: 'kolektif',
        coordinatorId: coordinator.id,
        portalUsername,
        portalPasswordHash: hashPassword(initialPortalPassword),
        portalPasswordEncrypted: encryptPortalPassword(initialPortalPassword),
        nama: sanitizeText(row.nama, 150),
        alamat: sanitizeText(row.alamat, 300),
        tempatLahir: sanitizeText(row.tempatLahir, 100),
        tanggalLahir: sanitizeText(row.tanggalLahir, 20),
        asalSekolah: sanitizeText(row.asalSekolah || input.asalSekolah, 150),
        namaPenanggungJawab: sanitizeText(row.namaPenanggungJawab || input.namaGuru, 150),
        noHpPenanggungJawab: sanitizeText(row.noHpPenanggungJawab || input.noHpGuru, 32),
        paymentProofFileName: null,
        paymentProofDataUrl: null,
        paymentUploadedAt: null,
        paymentStatus: 'belum_bayar',
        verificationStatus: 'menunggu',
        verificationNote: null,
        dataRevision: 1,
        pdfDownloadedRevision: 1,
        nomorTes: null,
        testUsername: null,
        testPassword: null,
        peringkat: null,
        skorAkhir: null,
        goldenTicket: false,
        createdAt: now,
        updatedAt: now,
      };

      this.state.participants.push(participant);
      receipts.push({
        participant: toPublicParticipant(participant),
        initialPortalPassword,
      });
    }

    this.state.coordinators.push(coordinator);
    this.persist();

    return {
      coordinator: toPublicCoordinator(coordinator),
      coordinatorUsername,
      coordinatorPassword,
      receipts,
    };
  }

  addCollectiveParticipants(
    coordinatorId: string,
    rows: ParticipantBiodataInput[]
  ): RegisteredParticipantReceipt[] | null {
    const coordinator = this.state.coordinators.find((c) => c.id === coordinatorId);
    if (!coordinator) return null;

    const now = new Date().toISOString();
    const receipts: RegisteredParticipantReceipt[] = [];

    for (const row of rows) {
      this.state.sequenceNumber += 1;
      const seq = this.state.sequenceNumber;
      const initialPortalPassword = generateReadablePassword(8);
      const participant: ParticipantRecord = {
        id: crypto.randomUUID(),
        registrationCode: formatRegistrationCode(seq),
        registrationType: 'kolektif',
        coordinatorId: coordinator.id,
        portalUsername: formatStudentUsername(seq),
        portalPasswordHash: hashPassword(initialPortalPassword),
        portalPasswordEncrypted: encryptPortalPassword(initialPortalPassword),
        nama: sanitizeText(row.nama, 150),
        alamat: sanitizeText(row.alamat, 300),
        tempatLahir: sanitizeText(row.tempatLahir, 100),
        tanggalLahir: sanitizeText(row.tanggalLahir, 20),
        asalSekolah: sanitizeText(row.asalSekolah || coordinator.asalSekolah, 150),
        namaPenanggungJawab: sanitizeText(row.namaPenanggungJawab || coordinator.namaGuru, 150),
        noHpPenanggungJawab: sanitizeText(row.noHpPenanggungJawab || coordinator.noHpGuru, 32),
        paymentProofFileName: null,
        paymentProofDataUrl: null,
        paymentUploadedAt: null,
        paymentStatus: 'belum_bayar',
        verificationStatus: 'menunggu',
        verificationNote: null,
        dataRevision: 1,
        pdfDownloadedRevision: 1,
        nomorTes: null,
        testUsername: null,
        testPassword: null,
        peringkat: null,
        skorAkhir: null,
        goldenTicket: false,
        createdAt: now,
        updatedAt: now,
      };
      this.state.participants.push(participant);
      receipts.push({
        participant: toPublicParticipant(participant),
        initialPortalPassword,
      });
    }

    this.persist();
    return receipts;
  }

  authenticatePortal(
    username: string,
    password: string
  ):
    | { role: 'peserta'; participant: AdminParticipantView }
    | { role: 'koordinator'; coordinator: AdminCoordinatorView }
    | null {
    const cleanUser = sanitizeText(username, 80).toLowerCase();
    const coord = this.state.coordinators.find(
      (c) => c.portalUsername.toLowerCase() === cleanUser
    );
    if (coord && verifyPassword(password, coord.portalPasswordHash)) {
      if (decryptPortalPassword(coord.portalPasswordEncrypted) === null) {
        coord.portalPasswordEncrypted = encryptPortalPassword(password);
        this.persist();
      }
      return { role: 'koordinator', coordinator: toCoordinatorWithCredential(coord) };
    }

    const participant = this.state.participants.find(
      (p) =>
        p.portalUsername.toLowerCase() === cleanUser ||
        p.registrationCode.toLowerCase() === cleanUser
    );
    if (participant && verifyPassword(password, participant.portalPasswordHash)) {
      if (decryptPortalPassword(participant.portalPasswordEncrypted) === null) {
        participant.portalPasswordEncrypted = encryptPortalPassword(password);
        this.persist();
      }
      return { role: 'peserta', participant: toParticipantWithCredential(participant) };
    }

    return null;
  }

  getParticipantById(id: string): AdminParticipantView | null {
    const found = this.state.participants.find((p) => p.id === id);
    return found ? toParticipantWithCredential(found) : null;
  }

  getCoordinatorWorkspace(coordinatorId: string): {
    coordinator: AdminCoordinatorView;
    participants: AdminParticipantView[];
  } | null {
    const coordinator = this.state.coordinators.find((c) => c.id === coordinatorId);
    if (!coordinator) return null;
    const participants = this.state.participants
      .filter((p) => p.coordinatorId === coordinatorId)
      .map(toParticipantWithCredential);
    return {
      coordinator: toCoordinatorWithCredential(coordinator),
      participants,
    };
  }

  updateParticipantBiodata(
    participantId: string,
    biodata: ParticipantBiodataInput,
    ownerCoordinatorId?: string
  ): AdminParticipantView | null {
    const target = this.state.participants.find((p) => p.id === participantId);
    if (!target) return null;
    if (ownerCoordinatorId && target.coordinatorId !== ownerCoordinatorId) {
      return null;
    }

    target.nama = sanitizeText(biodata.nama, 150);
    target.alamat = sanitizeText(biodata.alamat, 300);
    target.tempatLahir = sanitizeText(biodata.tempatLahir, 100);
    target.tanggalLahir = sanitizeText(biodata.tanggalLahir, 20);
    target.asalSekolah = sanitizeText(biodata.asalSekolah, 150);
    target.namaPenanggungJawab = sanitizeText(biodata.namaPenanggungJawab, 150);
    target.noHpPenanggungJawab = sanitizeText(biodata.noHpPenanggungJawab, 32);
    target.dataRevision += 1;
    target.updatedAt = new Date().toISOString();

    this.persist();
    return toParticipantWithCredential(target);
  }

  markPdfDownloaded(
    participantIds: string[],
    ownerCoordinatorId?: string
  ): AdminParticipantView[] {
    const updated: AdminParticipantView[] = [];
    for (const id of participantIds) {
      const target = this.state.participants.find((p) => p.id === id);
      if (!target) continue;
      if (ownerCoordinatorId && target.coordinatorId !== ownerCoordinatorId) continue;
      target.pdfDownloadedRevision = target.dataRevision;
      updated.push(toParticipantWithCredential(target));
    }
    this.persist();
    return updated;
  }

  resetCollectiveParticipantPassword(
    participantId: string,
    ownerCoordinatorId: string
  ): { participantId: string; portalUsername: string; initialPortalPassword: string } | null {
    const target = this.state.participants.find((p) => p.id === participantId);
    if (!target || target.coordinatorId !== ownerCoordinatorId) {
      return null;
    }

    const newPassword = generateReadablePassword(8);
    target.portalPasswordHash = hashPassword(newPassword);
    target.portalPasswordEncrypted = encryptPortalPassword(newPassword);
    target.updatedAt = new Date().toISOString();
    this.persist();

    return {
      participantId: target.id,
      portalUsername: target.portalUsername,
      initialPortalPassword: newPassword,
    };
  }

  uploadPaymentProofForParticipants(
    participantIds: string[],
    proof: PaymentProofPayload,
    ownerCoordinatorId?: string
  ): AdminParticipantView[] {
    const now = new Date().toISOString();
    const updated: AdminParticipantView[] = [];

    for (const id of participantIds) {
      const target = this.state.participants.find((p) => p.id === id);
      if (!target) continue;
      if (ownerCoordinatorId && target.coordinatorId !== ownerCoordinatorId) continue;

      target.paymentProofFileName = proof.fileName;
      target.paymentProofDataUrl = proof.dataUrl;
      target.paymentUploadedAt = now;
      if (target.paymentStatus === 'belum_bayar') {
        target.paymentStatus = 'menunggu_verifikasi';
      }
      target.updatedAt = now;
      updated.push(toParticipantWithCredential(target));
    }

    this.persist();
    return updated;
  }

  // ---- ADMIN METHODS ----

  getAdminStatus(): { hasEnvPasscode: boolean; hasClaimedPasscode: boolean; needsSetup: boolean } {
    const hasEnvPasscode = Boolean(process.env.KOMPAKBIMA_ADMIN_PASSCODE?.trim());
    const hasClaimedPasscode = Boolean(this.state.admin.claimedPasscodeHash);
    return {
      hasEnvPasscode,
      hasClaimedPasscode,
      needsSetup: false,
    };
  }

  claimAdminPasscode(_passcode: string): boolean {
    return false;
  }

  verifyAdminCredentials(username: string, password: string): boolean {
    const expectedUsername =
      process.env.KOMPAKBIMA_ADMIN_USERNAME?.trim() || this.state.admin.username || 'admin';
    if (sanitizeText(username, 80).toLowerCase() !== expectedUsername.toLowerCase()) {
      return false;
    }

    const envPasscode = process.env.KOMPAKBIMA_ADMIN_PASSCODE?.trim();
    if (envPasscode) {
      const a = Buffer.from(password, 'utf8');
      const b = Buffer.from(envPasscode, 'utf8');
      return a.length === b.length && crypto.timingSafeEqual(a, b);
    }
    if (this.state.admin.claimedPasscodeHash) {
      return verifyPassword(password, this.state.admin.claimedPasscodeHash);
    }
    return false;
  }

  getAdminOverview(): {
    stats: KompakbimaAdminStats;
    participants: AdminParticipantView[];
    coordinators: AdminCoordinatorView[];
    settings: KompakbimaSettingsPublic;
    credentialKeyConfigured: boolean;
  } {
    const participants: AdminParticipantView[] = this.state.participants.map((record) => ({
      ...toPublicParticipant(record),
      portalPassword: decryptPortalPassword(record.portalPasswordEncrypted),
    }));
    const coordinators: AdminCoordinatorView[] = this.state.coordinators.map((record) => ({
      ...toPublicCoordinator(record),
      portalPassword: decryptPortalPassword(record.portalPasswordEncrypted),
    }));

    const stats: KompakbimaAdminStats = {
      totalPeserta: participants.length,
      mandiriCount: participants.filter((p) => p.registrationType === 'mandiri').length,
      kolektifCount: participants.filter((p) => p.registrationType === 'kolektif').length,
      paidUploadedCount: participants.filter((p) => p.hasPaymentProof).length,
      paymentVerifiedCount: participants.filter((p) => p.paymentStatus === 'lunas').length,
      dataVerifiedCount: participants.filter((p) => p.verificationStatus === 'terverifikasi').length,
      goldenTicketCount: participants.filter((p) => p.goldenTicket).length,
      coordinatorCount: coordinators.length,
    };

    return {
      stats,
      participants,
      coordinators,
      settings: this.getSettings(),
      credentialKeyConfigured: isCredentialKeyConfigured(),
    };
  }

  adminUpdateVerification(
    participantId: string,
    payload: {
      verificationStatus?: VerificationStatus;
      paymentStatus?: PaymentStatus;
      verificationNote?: string | null;
    }
  ): KompakbimaParticipantPublic | null {
    const target = this.state.participants.find((p) => p.id === participantId);
    if (!target) return null;

    if (payload.verificationStatus) {
      target.verificationStatus = payload.verificationStatus;
    }
    if (payload.paymentStatus) {
      target.paymentStatus = payload.paymentStatus;
    }
    if (payload.verificationNote !== undefined) {
      target.verificationNote = payload.verificationNote
        ? sanitizeText(payload.verificationNote, 300)
        : null;
    }
    target.updatedAt = new Date().toISOString();
    this.persist();
    return toPublicParticipant(target);
  }

  adminUpdateParticipant(
    participantId: string,
    biodata: ParticipantBiodataInput,
    options?: {
      verificationStatus?: VerificationStatus;
      paymentStatus?: PaymentStatus;
      verificationNote?: string | null;
    }
  ): KompakbimaParticipantPublic | null {
    const target = this.state.participants.find((p) => p.id === participantId);
    if (!target) return null;

    const cleanNama = sanitizeText(biodata.nama, 150);
    const cleanAlamat = sanitizeText(biodata.alamat, 300);
    const cleanTempat = sanitizeText(biodata.tempatLahir, 100);
    const cleanTanggal = sanitizeText(biodata.tanggalLahir, 20);
    const cleanSekolah = sanitizeText(biodata.asalSekolah, 150);
    const cleanPJ = sanitizeText(biodata.namaPenanggungJawab, 150);
    const cleanHp = sanitizeText(biodata.noHpPenanggungJawab, 32);

    const biodataChanged =
      target.nama !== cleanNama ||
      target.alamat !== cleanAlamat ||
      target.tempatLahir !== cleanTempat ||
      target.tanggalLahir !== cleanTanggal ||
      target.asalSekolah !== cleanSekolah ||
      target.namaPenanggungJawab !== cleanPJ ||
      target.noHpPenanggungJawab !== cleanHp;

    target.nama = cleanNama;
    target.alamat = cleanAlamat;
    target.tempatLahir = cleanTempat;
    target.tanggalLahir = cleanTanggal;
    target.asalSekolah = cleanSekolah;
    target.namaPenanggungJawab = cleanPJ;
    target.noHpPenanggungJawab = cleanHp;

    if (biodataChanged) {
      target.dataRevision += 1;
    }

    if (options?.verificationStatus) {
      target.verificationStatus = options.verificationStatus;
    }
    if (options?.paymentStatus) {
      target.paymentStatus = options.paymentStatus;
    }
    if (options?.verificationNote !== undefined) {
      target.verificationNote = options.verificationNote
        ? sanitizeText(options.verificationNote, 300)
        : null;
    }

    target.updatedAt = new Date().toISOString();
    this.persist();
    return toPublicParticipant(target);
  }

  adminDeleteParticipant(participantId: string): boolean {
    const idx = this.state.participants.findIndex((p) => p.id === participantId);
    if (idx === -1) return false;
    this.state.participants.splice(idx, 1);
    this.persist();
    return true;
  }

  adminResetCoordinatorPassword(
    coordinatorId: string
  ): { coordinatorId: string; portalUsername: string; initialPortalPassword: string } | null {
    const target = this.state.coordinators.find((c) => c.id === coordinatorId);
    if (!target) return null;
    const newPassword = generateReadablePassword(8);
    target.portalPasswordHash = hashPassword(newPassword);
    target.portalPasswordEncrypted = encryptPortalPassword(newPassword);
    this.persist();
    return {
      coordinatorId: target.id,
      portalUsername: target.portalUsername,
      initialPortalPassword: newPassword,
    };
  }

  adminResetParticipantPassword(
    participantId: string
  ): { participantId: string; portalUsername: string; initialPortalPassword: string } | null {
    const target = this.state.participants.find((p) => p.id === participantId);
    if (!target) return null;
    const newPassword = generateReadablePassword(8);
    target.portalPasswordHash = hashPassword(newPassword);
    target.portalPasswordEncrypted = encryptPortalPassword(newPassword);
    target.updatedAt = new Date().toISOString();
    this.persist();
    return {
      participantId: target.id,
      portalUsername: target.portalUsername,
      initialPortalPassword: newPassword,
    };
  }

  adminImportTestCredentials(rows: TestCredentialRowInput[]): {
    updatedCount: number;
    notFoundCodes: string[];
  } {
    let updatedCount = 0;
    const notFoundCodes: string[] = [];
    const now = new Date().toISOString();

    for (const row of rows) {
      const code = sanitizeText(row.registrationCode, 40).toUpperCase();
      const target = this.state.participants.find(
        (p) => p.registrationCode.toUpperCase() === code
      );
      if (!target) {
        if (code) notFoundCodes.push(code);
        continue;
      }
      target.nomorTes = sanitizeText(row.nomorTes, 64) || target.nomorTes;
      target.testUsername = sanitizeText(row.testUsername, 80) || target.testUsername;
      target.testPassword = sanitizeText(row.testPassword, 80) || target.testPassword;
      target.updatedAt = now;
      updatedCount += 1;
    }

    this.persist();
    return { updatedCount, notFoundCodes };
  }

  adminImportRankings(rows: RankingRowInput[]): {
    updatedCount: number;
    notFoundCodes: string[];
  } {
    let updatedCount = 0;
    const notFoundCodes: string[] = [];
    const now = new Date().toISOString();

    for (const row of rows) {
      const code = sanitizeText(row.registrationCode, 40).toUpperCase();
      const target = this.state.participants.find(
        (p) => p.registrationCode.toUpperCase() === code
      );
      if (!target) {
        if (code) notFoundCodes.push(code);
        continue;
      }
      target.peringkat = Number.isFinite(row.peringkat) && row.peringkat > 0 ? row.peringkat : null;
      target.skorAkhir =
        row.skorAkhir !== null && Number.isFinite(row.skorAkhir) ? row.skorAkhir : null;
      target.goldenTicket = Boolean(row.goldenTicket);
      target.updatedAt = now;
      updatedCount += 1;
    }

    this.persist();
    return { updatedCount, notFoundCodes };
  }

  adminUpdateSettings(payload: {
    registrationOpen?: boolean;
    examLink?: string;
    examLinkEnabled?: boolean;
  }): KompakbimaSettingsPublic {
    if (typeof payload.registrationOpen === 'boolean') {
      this.state.settings.registrationOpen = payload.registrationOpen;
    }
    if (typeof payload.examLink === 'string') {
      this.state.settings.examLink = payload.examLink.trim();
    }
    if (typeof payload.examLinkEnabled === 'boolean') {
      this.state.settings.examLinkEnabled = payload.examLinkEnabled;
    }
    this.state.settings.updatedAt = new Date().toISOString();
    this.persist();
    return this.getSettings();
  }
}

export const kompakbimaRepo = new KompakbimaRepository();
