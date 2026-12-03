# Sistem Informasi Inventaris — Tim 4

Aplikasi Laravel 13 yang menggabungkan empat modul: Rak Gudang, Direktori Vendor, Armada Operasional, dan Katalog Barang.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- MySQL 8.x (atau MariaDB yang kompatibel)
- Ekstensi PHP Laravel yang diwajibkan oleh `composer.json`

## Instalasi lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `db_inventaris`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`. Untuk XAMPP yang memakai port `3307`, nilai `DB_PORT` pada `.env.example` sudah disesuaikan.

Jalankan migration dan seeder tanpa menghapus tabel atau data yang sudah ada:

```bash
php artisan migrate --seed
php artisan serve
```

`migrate:fresh --seed` hanya boleh digunakan pada database pengembangan yang memang siap dihapus seluruh tabel dan datanya.

Buka `http://127.0.0.1:8000`.

## Akun demo

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `adminpaw` |
| Staff | `petugas` | `password` |

Ganti password demo sebelum aplikasi dipublikasikan atau digunakan dengan data nyata.

Kode undangan Admin untuk konfigurasi contoh: `SIIG-Admin-Register-2026!`. Nilai ini dibaca dari `ADMIN_REGISTRATION_CODE` di `.env`; ganti dengan kode pribadi sebelum aplikasi dibagikan atau dijalankan di jaringan bersama.

## Modul

- **Rak:** data zona, lorong, level, kapasitas, dan isi rak.
- **Vendor:** profil supplier, alamat kantor, legalitas, status dokumen, serta kontak PIC.
- **Armada:** dashboard Forklift, Troli, dan Pick-up serta jadwal perawatan berdasarkan nomor seri.
- **Katalog:** kode, nama, kategori, spesifikasi teknis, satuan, dan stok barang.

## API endpoints

Semua route API otomatis memiliki prefix `/api` dan nama route `api.*`:

- `/api/rak`
- `/api/vendors`
- `/api/perawatan-armada`
- `/api/katalog`

Setiap resource mendukung operasi API Resource Laravel (GET index/show, POST store, PUT/PATCH update, DELETE destroy).

**Catatan keamanan API:** versi integrasi ini mempertahankan API Resource dari proyek sumber untuk pengujian Postman dan belum menambahkan mekanisme autentikasi token. Karena itu endpoint API belum menerapkan pembatasan role admin/staff yang sama dengan route web. Jangan mengekspos API ini ke jaringan publik sebelum menambahkan autentikasi dan otorisasi API.

## Aturan akses web

- Admin dan Staff dapat melihat, menambah, dan mengubah data.
- Hanya Admin yang dapat menghapus data.
- Halaman Register menyediakan pilihan role `Staff` atau `Admin`.
- Pendaftaran role `Admin` wajib memakai kode undangan yang diatur melalui `ADMIN_REGISTRATION_CODE` di `.env`; role tidak diberikan hanya berdasarkan nilai form.
- Ganti kode undangan contoh sebelum aplikasi dipublikasikan atau digunakan di jaringan bersama.
- Semua halaman modul memerlukan login.

## Catatan integrasi

- Proyek Main dipakai sebagai fondasi Laravel dan dependency.
- Model User, autentikasi username, middleware `CheckRole`, konfigurasi inti, dan lockfile Composer berasal dari Main.
- File inti/authentication dari proyek Vendor, Armada, dan Katalog tidak digabungkan.
- Tampilan memakai `public/css/style.css` milik Main; view Katalog ditulis ulang dan view Armada dipindahkan ke direktori modul.
