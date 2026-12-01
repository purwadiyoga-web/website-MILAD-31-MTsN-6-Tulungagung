# Portal MILAD MTsN 6 Tulungagung & KOMPAKBIMA (Pure Native PHP MVC)

Seluruh kode aplikasi ini berjalan langsung di folder **root (`/`)** berbasis **Native PHP 8.1+ MVC** dengan pola routing sederhana ala CodeIgniter, tanpa Composer, tanpa Node.js, dan tanpa build step tambahan.

## Struktur Folder (Ala CodeIgniter Sederhana)
- `index.php` — Front-controller utama seluruh rute website (`/` , `/event/{slug}`, `/kompakbima/*`, `/ultraman`, `/api/kompakbima/*`).
- `ultraman.php` — Pintu masuk langsung **Admin Webmaster Dashboard** (`/ultraman.php`) untuk manajemen menyeluruh website.
- `.htaccess` — URL rewrite Apache dan proteksi folder `app/` serta `storage/`.
- `app/Bootstrap.php` — Inisialisasi aplikasi, autoload kelas Controller/Model/Core, helper, serta `.env`.
- `app/Config/` — Konfigurasi dasar (`App.php`), daftar rute ala CodeIgniter (`Routes.php`), dan data awal lomba (`DefaultEvents.php`).
- `app/Core/` — Engine inti (`Router.php` & `Controller.php`).
- `app/Helpers/` — Fungsi pembantu keamanan/AES-256-GCM/CSRF (`security_helper.php`), tampilan/WA/status (`site_helper.php`), dan API REST (`kompakbima_api.php`).
- `app/Models/` — Layer data JSON / MySQL PDO (`WebmasterModel.php` & `KompakbimaModel.php`).
- `app/Controllers/` — Logika permintaan per modul (`HomeController`, `EventController`, `KompakbimaController`, `UltramanController`).
- `app/Views/` — Tampilan HTML modular (`layouts/`, `home/`, `events/`, `kompakbima/`, `ultraman/`, `errors/`).
- `assets/` — Aset publik (logo, gambar brosur, dokumen PDF Juknis, serta skrip `jsPDF` & `SheetJS`).
- `schema.sql` — Skema MySQL/MariaDB dengan prefix `kompakbima_` agar aman digabung ke database PPDB/sekolah:
  1. `kompakbima_coordinators`
  2. `kompakbima_participants`
  3. `kompakbima_settings`
  4. `kompakbima_admins`
  5. `kompakbima_webmaster_config`
- `storage/` — Penyimpanan file JSON & kunci enkripsi lokal (diproteksi `.htaccess`).

## Fitur Admin Webmaster (`ultraman.php`)
1. **Set ke Milad Tahun Selanjutnya** — Naikkan otomatis nomor Milad (`Milad Ke-31` → `Ke-32`), tahun ajaran (`2026/2027` → `2027/2028`), label event, dan atur ulang status pelaksanaan.
2. **Tambah & Kurangi Event** — Tambah cabang lomba baru, edit lengkap, atur urutan tampil, sembunyikan sementara, atau hapus event.
3. **Start & Stop Pendaftaran & Pelaksanaan** — Buka/tutup pendaftaran (individu maupun massal) serta ubah status pelaksanaan (`Terjadwal`, `Berlangsung`, `Dijeda`, `Selesai`).
4. **Update Link Juknis, Google Form & Brosur** — Tempel link eksternal atau unggah langsung file PDF Juknis & gambar brosur baru.
5. **Update CP & Grup WhatsApp** — Atur nama/nomor CP (otomatis terformat ke `https://wa.me/62...`) serta link Grup WA Sekretariat dan per cabang lomba.
6. **Sistem & Backup** — Atur link ujian CBT KOMPAKBIMA, ubah kredensial Admin/Webmaster, ekspor/impor backup JSON, serta reset konfigurasi web.

## Cara Menjalankan
### 1. PHP Built-in Server (Lokal)
```bash
cp .env.example .env
php -S localhost:8000 index.php
```
- Website utama: `http://localhost:8000/`
- Webmaster Admin: `http://localhost:8000/ultraman.php` (atau `/ultraman`)

### 2. Hosting Apache / XAMPP / Laragon / cPanel
1. Salin seluruh isi folder root proyek ini ke `htdocs/milad/` atau `public_html/`.
2. Aktifkan `mod_rewrite` dan izinkan `.htaccess` (`AllowOverride All`).
3. Salin `.env.example` menjadi `.env`, isi `KOMPAKBIMA_CREDENTIAL_KEY`, lalu buka `/ultraman.php` untuk membuat akun Webmaster pertama (atau isi `ULTRAMAN_ADMIN_PASSCODE` di `.env`).
4. Untuk menggunakan MySQL/MariaDB, impor `schema.sql` dan atur `KOMPAKBIMA_DB_DRIVER=mysql` di `.env`.
