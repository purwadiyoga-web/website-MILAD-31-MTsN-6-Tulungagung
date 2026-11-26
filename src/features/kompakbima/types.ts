export type RegistrationType = 'mandiri' | 'kolektif';

export type VerificationStatus = 'menunggu' | 'terverifikasi' | 'perbaikan';

export type PaymentStatus = 'belum_bayar' | 'menunggu_verifikasi' | 'lunas';

export type AuthRole = 'peserta' | 'koordinator' | 'admin';

export interface ParticipantBiodataInput {
  nama: string;
  alamat: string;
  tempatLahir: string;
  tanggalLahir: string;
  asalSekolah: string;
  namaPenanggungJawab: string;
  noHpPenanggungJawab: string;
}

export interface PaymentProofPayload {
  fileName: string;
  mimeType: 'image/jpeg' | 'image/png' | 'application/pdf';
  dataUrl: string;
}

export interface KompakbimaParticipantPublic {
  id: string;
  registrationCode: string;
  registrationType: RegistrationType;
  coordinatorId: string | null;
  portalUsername: string;
  nama: string;
  alamat: string;
  tempatLahir: string;
  tanggalLahir: string;
  asalSekolah: string;
  namaPenanggungJawab: string;
  noHpPenanggungJawab: string;
  hasPaymentProof: boolean;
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

export interface RegisteredParticipantReceipt {
  participant: KompakbimaParticipantPublic;
  initialPortalPassword: string;
}

export interface KompakbimaCoordinatorPublic {
  id: string;
  portalUsername: string;
  namaGuru: string;
  asalSekolah: string;
  noHpGuru: string;
  createdAt: string;
}

export interface AdminParticipantView extends KompakbimaParticipantPublic {
  portalPassword: string | null;
}

export interface AdminCoordinatorView extends KompakbimaCoordinatorPublic {
  portalPassword: string | null;
}

export interface KompakbimaSettingsPublic {
  registrationOpen: boolean;
  registrationDeadlineLabel: string;
  verificationPeriodLabel: string;
  testDateLabel: string;
  subjects: string[];
  feeAmount: number;
  goldenTicketQuota: number;
  examLink: string;
  examLinkEnabled: boolean;
}

export interface TestCredentialRowInput {
  registrationCode: string;
  nomorTes: string;
  testUsername: string;
  testPassword: string;
}

export interface RankingRowInput {
  registrationCode: string;
  peringkat: number;
  skorAkhir: number | null;
  goldenTicket: boolean;
}

export interface KompakbimaAdminStats {
  totalPeserta: number;
  mandiriCount: number;
  kolektifCount: number;
  paidUploadedCount: number;
  paymentVerifiedCount: number;
  dataVerifiedCount: number;
  goldenTicketCount: number;
  coordinatorCount: number;
}
