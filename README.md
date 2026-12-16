# OrgSpace – Student Organization Management

Aplikasi web untuk mengelola organisasi mahasiswa: anggota, departemen, program kerja, rapat dan presensi, serta anggaran kegiatan. Dibangun dengan **CodeIgniter 4**, **MySQL**, **Bootstrap 5**, dan **Dompdf**.

## Pemenuhan fitur wajib

| Fitur wajib | Implementasi |
|---|---|
| Authentication (login & logout) | `Auth` controller, password di-hash (`password_hash`), session, filter `auth` |
| CRUD (min. 2 modul) | Anggota, Departemen, Program Kerja, Rapat, Presensi, Anggaran |
| Multi role (min. 2 role) | Admin, Pengurus, Anggota (filter `role:...` + pembatasan per departemen) |
| Laporan PDF (generate & download) | Menu *Laporan PDF* (pilih jenis, departemen, periode → Lihat/Download), tombol **Download PDF** di halaman Program Kerja, Rapat, dan Anggaran (mengikuti filter aktif), serta PDF daftar hadir per rapat |
| Dashboard (statistik) | Kartu ringkasan, grafik status proker, grafik anggaran rencana vs realisasi, kehadiran pribadi |
| Pencarian & filter | Kata kunci, departemen, status, role, jenis, dan rentang tanggal di setiap daftar |
| Responsif | Bootstrap 5, sidebar berubah menjadi menu offcanvas di layar kecil |
| Validasi input | Validation rules CI4 + aturan kustom (`tanggal_setelah`, `required_unless_hadir`), pesan error berbahasa Indonesia |

Keamanan & fitur pendukung: proteksi CSRF, pembatasan percobaan login (5x/menit), cek ulang status akun di setiap request (akun nonaktif langsung keluar), security headers, pagination, konfirmasi sebelum hapus, ganti password, buka/tutup presensi mandiri.

## Hak akses

| Menu | Admin | Pengurus | Anggota |
|---|:-:|:-:|:-:|
| Dashboard, Profil | ✔ | ✔ | ✔ |
| Program Kerja, Rapat (lihat) | ✔ | ✔ | ✔ |
| Isi presensi sendiri (saat dibuka) | ✔ | ✔ | ✔ |
| Kelola Program Kerja, Rapat, Presensi, Anggaran | semua departemen | departemen sendiri | – |
| Laporan PDF | ✔ | ✔ | – |
| Lihat daftar anggota | ✔ | ✔ | – |
| Kelola anggota & departemen | ✔ | – | – |

## Struktur database

`departemen` → `users` (anggota & akun) → `program_kerja` → `rapat` → `presensi`, serta `anggaran` (transaksi per program kerja). Relasi memakai foreign key.

## Cara menjalankan

Kebutuhan: PHP 8.2+ (ekstensi `intl`, `mbstring`, `mysqli`, `gd`), MySQL/MariaDB (mis. XAMPP).

1. Ekstrak folder `orgspace`.
2. Buat database **`orgspace`** di phpMyAdmin, lalu **import** `database/orgspace.sql`.
   *Alternatif:* `php spark migrate` lalu `php spark db:seed OrgspaceSeeder`.
3. Sesuaikan koneksi database di file `.env` bila perlu (default: user `root`, password kosong).
4. Jalankan server:
   ```
   php spark serve
   ```
5. Buka `http://localhost:8080`.

Folder `vendor/` sudah disertakan sehingga aplikasi bisa langsung dijalankan. Jika ingin memasang ulang dependensi: hapus `vendor/` lalu jalankan `composer install`.

> Di XAMPP, aktifkan `extension=intl` dan `extension=gd` di `php.ini` jika muncul error terkait intl/gd.

## Deploy publik (Railway)

Proyek sudah dilengkapi `Dockerfile`, jadi bisa di-deploy ke Railway (atau platform Docker lain seperti Render). Saat container berjalan, migrasi dan data contoh dijalankan otomatis (`php spark app:setup`).

1. **Upload ke GitHub.** Buat repo baru, lalu dari folder `orgspace`:
   ```
   git init
   git add .
   git commit -m "OrgSpace"
   git branch -M main
   git remote add origin https://github.com/<username>/orgspace.git
   git push -u origin main
   ```
   Folder `vendor/` dan file `.env` otomatis tidak ikut ter-upload (diatur `.gitignore`); `vendor` dipasang ulang saat build.
2. **Buat project di Railway** (railway.com → login dengan GitHub) → *New Project* → *Deploy from GitHub repo* → pilih repo `orgspace`.
3. **Tambah database**: di project yang sama klik *Create* → *Database* → *MySQL*.
4. **Isi variabel** di service aplikasi (tab *Variables*):

   | Nama | Nilai |
   |---|---|
   | `MYSQLHOST` | `${{MySQL.MYSQLHOST}}` |
   | `MYSQLPORT` | `${{MySQL.MYSQLPORT}}` |
   | `MYSQLUSER` | `${{MySQL.MYSQLUSER}}` |
   | `MYSQLPASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |
   | `MYSQLDATABASE` | `${{MySQL.MYSQLDATABASE}}` |
   | `APP_URL` | alamat publik dari langkah 5, mis. `https://orgspace-production.up.railway.app` |

5. **Buat domain publik**: tab *Settings* → *Networking* → *Generate Domain*. Salin alamatnya ke variabel `APP_URL`, lalu tunggu redeploy selesai.
6. Buka alamat tersebut dan login dengan akun demo.

Konfigurasi yang dibaca dari environment: `MYSQL*` (koneksi database, lihat `app/Config/Database.php`), `APP_URL` (base URL, lihat `app/Config/App.php`), dan `CI_ENVIRONMENT` (otomatis `production` di Docker sehingga pesan error dan debug toolbar tidak tampil ke publik).

### Alternatif: shared hosting (cPanel)

Hosting harus mendukung PHP 8.2+ dengan ekstensi **intl**. Upload seluruh isi folder `orgspace` (termasuk `vendor/`) ke `public_html`; file `.htaccess` di root meneruskan request ke folder `public/`. Import `database/orgspace.sql` lewat phpMyAdmin, lalu ubah `.env`: `CI_ENVIRONMENT = production`, `app.baseURL` = domain hosting, dan data koneksi database.

## Akun demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@orgspace.test | admin123 |
| Pengurus (PSDM) | pengurus@orgspace.test | pengurus123 |
| Pengurus (RISTEK) | bagas@orgspace.test | pengurus123 |
| Anggota | anggota@orgspace.test | anggota123 |

## Struktur kode utama

```
app/
├── Config/Routes.php          # Routing + filter per role
├── Controllers/               # Auth, Dashboard, Anggota, Departemen, ProgramKerja, Rapat, Anggaran, Laporan, Profil
├── Filters/                   # AuthFilter, RoleFilter
├── Models/                    # Model + query pencarian/filter
├── Validation/CustomRules.php # Aturan validasi tambahan
├── Helpers/orgspace_helper.php
├── Language/en/Validation.php # Pesan validasi bahasa Indonesia
├── Database/Migrations, Seeds
└── Views/                     # Layout, halaman, dan template PDF (laporan/pdf_*.php)
public/assets/                 # Bootstrap 5, Bootstrap Icons, Chart.js (lokal, tanpa CDN)
database/orgspace.sql          # Skema + data contoh
Dockerfile, docker/start.sh    # Konfigurasi deploy (Apache + PHP 8.3)
app/Commands/Setup.php         # php spark app:setup (migrasi + seed otomatis)
```
