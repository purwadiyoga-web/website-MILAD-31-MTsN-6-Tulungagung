# Portal MILAD Ke-31 MTsN 6 Tulungagung & KOMPAKBIMA 2027 (Native PHP)

Folder `/native-php/` berisi versi **Native PHP 8.1+** dengan sistem routing sederhana (`index.php` + `.htaccess`), tanpa perlu Composer, Node.js, atau build step tambahan.

## Struktur Folder
- `index.php` — Front-controller routing halaman (`/`, `/event/{slug}`, `/kompakbima`, `/kompakbima/peserta`, `/kompakbima/koordinator`, `/kompakbima/admin`, dan `/api/kompakbima/*`) + fallback `?route=...`.
- `.htaccess` — URL rewrite Apache agar URL bersih langsung menuju `index.php`.
- `app/` — Konfigurasi (`.env` loader & `BASE_URL`), keamanan sesi & AES-256-GCM (`security.php`), data perlombaan (`data.php`), repository JSON & MySQL PDO (`repository.php`), serta endpoint REST API (`api.php`).
- `templates/` — Header, navbar responsif, dan footer.
- `pages/` — Seluruh halaman web dan portal KOMPAKBIMA (Peserta, Koordinator Sekolah, Admin Panitia).
- `assets/` — Script JavaScript utilitas PDF (`jsPDF`), Excel (`SheetJS`), dan gambar brosur Hadroh.
- `schema.sql` — Skema MySQL/MariaDB apabila ingin menumpang ke database PPDB yang sudah ada.
- `storage/` — Penyimpanan file JSON & kunci enkripsi lokal (diproteksi `.htaccess` agar tidak bisa diakses langsung).

## Cara Menjalankan

### 1. Uji Lokal (PHP Built-in Server)
```bash
cd native-php
cp .env.example .env
php -S localhost:8000 index.php
```
Buka `http://localhost:8000`.

### 2. Hosting Apache / XAMPP / Laragon / cPanel
1. Salin seluruh isi folder `native-php/` ke `htdocs/milad/` (atau `public_html/`).
2. Pastikan modul Apache `mod_rewrite` aktif dan izinkan `.htaccess` (`AllowOverride All`).
3. Salin `.env.example` menjadi `.env`, lalu isi `KOMPAKBIMA_CREDENTIAL_KEY` (minimal 16 karakter acak) serta `KOMPAKBIMA_ADMIN_PASSCODE` baru agar aman.
4. Secara default (`KOMPAKBIMA_DB_DRIVER=json`), aplikasi langsung berjalan tanpa setup database apa pun (pastikan folder `storage/` memiliki izin tulis PHP).

### 3. Mode MySQL / MariaDB (Menumpang DB PPDB)
1. Impor `schema.sql` ke database PPDB Anda (`ppdb_mtsn6ta`).
2. Ubah pengaturan di `.env`:
   - `KOMPAKBIMA_DB_DRIVER=mysql`
   - Isi `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
3. Pastikan ekstensi PHP `pdo_mysql` dan `openssl` aktif.
