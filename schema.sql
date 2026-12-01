-- ============================================================================
-- SKEMA MYSQL NATIVE PHP KOMPAKBIMA MILAD KE-31 MTsN 6 TULUNGAGUNG
-- Pendekatan Data-First: Siap digabungkan (numpang) ke Database PPDB / Web Sekolah
-- Seluruh nama tabel diawali prefix "kompakbima_" agar aman tanpa bentrok nama tabel lain:
--   1. kompakbima_coordinators
--   2. kompakbima_participants
--   3. kompakbima_settings
--   4. kompakbima_admins
--   5. kompakbima_webmaster_config
-- Kompatibel dengan MySQL 5.7+ / MySQL 8 / MariaDB 10.3+
-- ============================================================================

CREATE TABLE IF NOT EXISTS kompakbima_coordinators (
  id VARCHAR(64) NOT NULL PRIMARY KEY,
  portal_username VARCHAR(80) NOT NULL UNIQUE,
  portal_password_hash TEXT NOT NULL,
  portal_password_encrypted TEXT NULL,
  nama_guru VARCHAR(150) NOT NULL,
  asal_sekolah VARCHAR(150) NOT NULL,
  no_hp_guru VARCHAR(32) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kompakbima_participants (
  id VARCHAR(64) NOT NULL PRIMARY KEY,
  registration_code VARCHAR(32) NOT NULL UNIQUE,
  registration_type ENUM('mandiri', 'kolektif') NOT NULL,
  coordinator_id VARCHAR(64) NULL,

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
  payment_proof_data_url MEDIUMTEXT NULL,
  payment_uploaded_at DATETIME NULL,
  payment_status ENUM('belum_bayar', 'menunggu_verifikasi', 'lunas') NOT NULL DEFAULT 'belum_bayar',

  -- Verifikasi Panitia (19-21 Januari 2027) & Pelacakan Revisi Bukti Pendaftaran
  verification_status ENUM('menunggu', 'terverifikasi', 'perbaikan') NOT NULL DEFAULT 'menunggu',
  verification_note TEXT NULL,
  data_revision INT NOT NULL DEFAULT 1,
  pdf_downloaded_revision INT NOT NULL DEFAULT 1,

  -- Kredensial Tes (Diunggah terpisah oleh Admin via template .xlsx)
  nomor_tes VARCHAR(64) NULL,
  test_username VARCHAR(80) NULL,
  test_password VARCHAR(80) NULL,

  -- Hasil & Peringkat (Diunggah oleh Admin via template .xlsx)
  peringkat INT NULL,
  skor_akhir DECIMAL(6,2) NULL,
  golden_ticket TINYINT(1) NOT NULL DEFAULT 0,

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_kompakbima_participants_coord (coordinator_id),
  INDEX idx_kompakbima_participants_reg_code (registration_code),
  INDEX idx_kompakbima_participants_rank (peringkat),
  CONSTRAINT fk_kompakbima_participant_coord
    FOREIGN KEY (coordinator_id) REFERENCES kompakbima_coordinators(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kompakbima_settings (
  id VARCHAR(32) NOT NULL PRIMARY KEY,
  registration_open TINYINT(1) NOT NULL DEFAULT 1,
  exam_link TEXT NOT NULL,
  exam_link_enabled TINYINT(1) NOT NULL DEFAULT 0,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kompakbima_admins (
  id VARCHAR(32) NOT NULL PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  passcode_hash TEXT NOT NULL,
  claimed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kompakbima_webmaster_config (
  id VARCHAR(32) NOT NULL PRIMARY KEY,
  site_json LONGTEXT NOT NULL,
  events_json LONGTEXT NOT NULL,
  webmaster_username VARCHAR(80) NOT NULL DEFAULT 'ultraman',
  webmaster_passcode_hash TEXT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
