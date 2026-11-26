-- ============================================================================
-- SKEMA DATABASE KOMPAKBIMA MILAD KE-31 MTsN 6 TULUNGAGUNG
-- Pendekatan Data-First: Siap digabungkan (numpang) ke Database PPDB MTsN 6 TA
-- Kompatibel dengan PostgreSQL / MySQL (sesuaikan tipe BOOLEAN / TIMESTAMPTZ)
-- ============================================================================

CREATE TABLE IF NOT EXISTS kompakbima_coordinators (
  id VARCHAR(64) PRIMARY KEY,
  portal_username VARCHAR(80) NOT NULL UNIQUE,
  portal_password_hash TEXT NOT NULL,
  portal_password_encrypted TEXT NULL,
  nama_guru VARCHAR(150) NOT NULL,
  asal_sekolah VARCHAR(150) NOT NULL,
  no_hp_guru VARCHAR(32) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kompakbima_participants (
  id VARCHAR(64) PRIMARY KEY,
  registration_code VARCHAR(32) NOT NULL UNIQUE,
  registration_type VARCHAR(16) NOT NULL CHECK (registration_type IN ('mandiri', 'kolektif')),
  coordinator_id VARCHAR(64) NULL REFERENCES kompakbima_coordinators(id) ON DELETE SET NULL,

  -- Kredensial Login Portal (Mandiri / Akses Siswa)
  portal_username VARCHAR(80) NOT NULL UNIQUE,
  portal_password_hash TEXT NOT NULL,
  portal_password_encrypted TEXT NULL,

  -- Biodata Peserta
  nama VARCHAR(150) NOT NULL,
  alamat TEXT NOT NULL,
  tempat_lahir VARCHAR(100) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  asal_sekolah VARCHAR(150) NOT NULL,
  nama_penanggung_jawab VARCHAR(150) NOT NULL,
  no_hp_penanggung_jawab VARCHAR(32) NOT NULL,

  -- Pembayaran & Syarat Unduh Nomor Tes
  payment_proof_file_name VARCHAR(255) NULL,
  payment_proof_data_url TEXT NULL,
  payment_uploaded_at TIMESTAMP NULL,
  payment_status VARCHAR(24) NOT NULL DEFAULT 'belum_bayar'
    CHECK (payment_status IN ('belum_bayar', 'menunggu_verifikasi', 'lunas')),

  -- Verifikasi Panitia (19-21 Januari 2027) & Pelacakan Revisi Bukti Pendaftaran
  verification_status VARCHAR(24) NOT NULL DEFAULT 'menunggu'
    CHECK (verification_status IN ('menunggu', 'terverifikasi', 'perbaikan')),
  verification_note TEXT NULL,
  data_revision INTEGER NOT NULL DEFAULT 1,
  pdf_downloaded_revision INTEGER NOT NULL DEFAULT 1,

  -- Kredensial Tes (Diunggah terpisah oleh Admin via template .xlsx)
  nomor_tes VARCHAR(64) NULL,
  test_username VARCHAR(80) NULL,
  test_password VARCHAR(80) NULL,

  -- Hasil & Peringkat (Diunggah oleh Admin via template .xlsx)
  peringkat INTEGER NULL,
  skor_akhir NUMERIC(6,2) NULL,
  golden_ticket BOOLEAN NOT NULL DEFAULT FALSE,

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_kpb_participants_coord ON kompakbima_participants(coordinator_id);
CREATE INDEX IF NOT EXISTS idx_kpb_participants_reg_code ON kompakbima_participants(registration_code);
CREATE INDEX IF NOT EXISTS idx_kpb_participants_rank ON kompakbima_participants(peringkat);

CREATE TABLE IF NOT EXISTS kompakbima_settings (
  id VARCHAR(32) PRIMARY KEY,
  registration_open BOOLEAN NOT NULL DEFAULT TRUE,
  exam_link TEXT NOT NULL DEFAULT '',
  exam_link_enabled BOOLEAN NOT NULL DEFAULT FALSE,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kompakbima_admins (
  id VARCHAR(32) PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  passcode_hash TEXT NOT NULL,
  claimed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
