# gatan-laravel

Kumpulan latihan dan tugas mata kuliah **Pemrograman Web 2** (Pertemuan 13 – 19) yang digabung menjadi satu proyek Laravel.

## Deskripsi Singkat

| Pertemuan | Topik | Latihan | Tugas |
|-----------|-------|---------|-------|
| 13 | Konsep MVC pada Laravel | Katalog Mata Kuliah (`/matakuliah`) | Direktori & Inventaris Laboratorium (`/laboratorium`) |
| 14 | Autentikasi & Otorisasi | Portal Akademik Multi-Role (`/register`, `/login`) | Login & Hak Akses E-Perpustakaan (`/perpus/register`, `/perpus/login`) |
| 15 | RESTful API | Portal Konsumen API Mahasiswa (`/client-mahasiswa`, `/api/mahasiswa`) | Katalog Buku E-Perpustakaan (`/perpus/katalog-api`, `/api/buku`) |
| 16 | Pengujian & Debugging | Kalkulator IP Mahasiswa (`/uji-nilai`) | Peminjaman Buku E-Perpustakaan (`/perpus/peminjaman`) |
| 17 | Laporan (PDF, Excel/CSV, Cetak) | Laporan Kas Himpunan Mahasiswa (`/laporan`) | Laporan Stok Buku E-Perpustakaan (`/perpus/laporan`) |
| 18 | Version Control (Git & GitHub) | Pengelolaan repositori ini | Branching, merging, dan push ke GitHub |
| 19 | Keamanan Web (XSS & SQL Injection) | Lab Keamanan (`/lab-keamanan`) | Audit keamanan proyek + pencarian aman (`/perpus/peminjaman?q=...`) |

Fitur utama: arsitektur MVC, registrasi & login dengan role (middleware `CekRole`), RESTful API CRUD berformat JSON, error handling (`try-catch`, `Log`, halaman 404 kustom), pengujian otomatis (`php artisan test`), laporan Export PDF (DomPDF), Excel/CSV, dan Cetak Langsung, serta perlindungan keamanan web (anti-XSS dan anti-SQL Injection).

## Pembuat

- **Nama:** Gatan
- **NIM:** 231011401832
- **Kelas / Prodi:** 07TPLP015 / Teknik Informatika

## Kebutuhan

- PHP 8.3 atau lebih baru
- Composer
- Laragon / XAMPP (opsional)
- Database bawaan: SQLite

## Cara Menjalankan Proyek

```bash
# 1. Clone repositori
git clone https://github.com/naiveexe/gatan-laravel.git
cd gatan-laravel

# 2. Install dependensi (folder vendor/ tidak ikut di repositori)
composer install

# 3. Salin konfigurasi environment & buat APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Buat file database SQLite lalu jalankan migrasi
#    (Windows: type nul > database\database.sqlite)
touch database/database.sqlite
php artisan migrate

# 5. Jalankan server
php artisan serve
```

Buka **http://127.0.0.1:8000** — halaman utama berisi menu ke seluruh latihan dan tugas.

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```

## Daftar URL Lengkap

Lihat file [`CARA_MENJALANKAN.txt`](CARA_MENJALANKAN.txt) atau jalankan:

```bash
php artisan route:list --except-vendor
```
