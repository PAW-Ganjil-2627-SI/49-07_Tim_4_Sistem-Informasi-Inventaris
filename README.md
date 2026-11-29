# Inventaris Vendor — Laravel 12

Aplikasi direktori vendor dengan autentikasi dan pembatasan hak akses berdasarkan role.

## Fitur

- Registrasi akun baru dengan nama, email, password, dan konfirmasi password.
- Akun hasil registrasi otomatis mendapat role `staff`; role Admin tidak dapat dipilih melalui form publik.
- Login dan logout menggunakan autentikasi session Laravel.
- Guest diarahkan ke halaman login sebelum dapat membuka modul Vendor.
- Admin: melihat, menambah, mengubah, dan menghapus data Vendor.
- Staff: melihat, menambah, dan mengubah data Vendor; tidak dapat menghapus.
- Middleware `role` membatasi akses route.
- `VendorPolicy` mengatur authorization tindakan terhadap data Vendor.
- Tombol Hapus hanya dirender untuk Admin. Pembatasan juga diterapkan pada endpoint dan controller, bukan hanya pada tampilan.

## Persyaratan

- PHP 8.2 atau lebih baru.
- Composer 2.
- MySQL/MariaDB (contoh konfigurasi XAMPP menggunakan port 3307).
- Ekstensi PHP `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, dan `intl`.

## Instalasi lokal di XAMPP

1. Extract project ke `C:\xampp\htdocs\inventaris`.
2. Buka terminal pada folder project tersebut.
3. Install dependency:

   ```bash
   composer install
   ```

4. Buat file konfigurasi lokal dan application key:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. Atur konfigurasi database di `.env`. Contoh:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=db_inventaris
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Buat database `db_inventaris` melalui phpMyAdmin jika belum tersedia.
7. Jalankan migration:

   ```bash
   php artisan migrate
   ```

   Migration role hanya menambahkan kolom `role` ke tabel `users` bila kolom tersebut belum ada. Migration tabel `vendors` tidak membuat ulang tabel jika tabel legacy sudah tersedia. Jangan menggunakan `migrate:fresh` atau `db:wipe` pada database yang berisi data yang ingin dipertahankan.

8. Buat/refresh dua akun demo:

   ```bash
   php artisan db:seed
   ```

9. Bersihkan cache dan jalankan aplikasi:

   ```bash
   php artisan optimize:clear
   php artisan serve
   ```

10. Buka `http://127.0.0.1:8000`.

## Akun demo untuk pengujian tugas

| Role | Email | Password |
|---|---|---|
| Admin | `admin@inventaris.test` | `Admin123!` |
| Staff | `staff@inventaris.test` | `Staff123!` |

Akun dibuat oleh `DatabaseSeeder` dengan `updateOrCreate`, sehingga perintah `php artisan db:seed` aman dijalankan kembali untuk akun demo tersebut. Password ini hanya untuk pengujian tugas/lokal. Ganti password sebelum aplikasi dipublikasikan untuk penggunaan nyata.

## Registrasi akun

1. Buka `http://127.0.0.1:8000/register` atau klik tautan **Daftar sekarang** pada halaman login.
2. Isi nama lengkap, email, password minimal 8 karakter, dan konfirmasi password.
3. Email yang sudah digunakan akan ditolak. Password disimpan dengan hashing Laravel.
4. Setelah registrasi berhasil, pengguna otomatis login dengan role `staff`. Role tidak disediakan sebagai pilihan pada form dan ditetapkan di server.

## Pengujian manual

1. Buka `/vendors` tanpa login. Hasil yang diharapkan: redirect ke `/login`.
2. Login sebagai Admin. Navbar menampilkan nama dan role ADMIN; tombol Tambah, Edit, dan Hapus terlihat.
3. Login sebagai Staff. Navbar menampilkan nama dan role STAFF; tombol Tambah dan Edit terlihat, tombol Hapus tidak dirender.
4. Saat login sebagai Staff, kirim request `DELETE /vendors/{id}` secara langsung. Hasil yang diharapkan: HTTP 403 dan data tetap ada.
5. Saat login sebagai Admin, request Delete diperbolehkan.

## Pengujian otomatis

Feature test tersedia pada `tests/Feature/VendorRoleAccessTest.php` dan `tests/Feature/RegistrationTest.php`. Test suite menggunakan SQLite in-memory, sehingga tidak menyentuh database MySQL lokal:

```bash
php artisan test
```

Pastikan ekstensi PDO SQLite aktif pada PHP CLI yang digunakan untuk menjalankan test.

## File penting untuk dokumentasi tugas

- Tabel user: phpMyAdmin → `db_inventaris` → `users`.
- Alias middleware: `bootstrap/app.php`.
- Middleware role: `app/Http/Middleware/RoleMiddleware.php`.
- Routes: `routes/web.php`.
- Authorization: `app/Policies/VendorPolicy.php` dan `VendorController::destroy()`.
- Tombol berdasarkan role: `resources/views/vendors/index.blade.php` dan `show.blade.php`.
- Navbar nama dan role: `resources/views/layouts/app.blade.php`.

## GitHub

File `.env`, folder `vendor`, cache, log, dan database SQLite lokal dikecualikan oleh `.gitignore`. Commit source code dan file konfigurasi contoh (`.env.example`), bukan konfigurasi rahasia lokal.

## REST API Vendor (Postman)

Proyek ini juga menyediakan lima endpoint REST API untuk pengujian CRUD melalui Postman. Implementasi menggunakan Model `Vendor` dan aturan validasi yang sama dengan CRUD web.

| Method | Endpoint | Fungsi | Status sukses |
|---|---|---|---:|
| GET | `/api/vendors` | Menampilkan seluruh vendor | 200 |
| GET | `/api/vendors/{vendor}` | Menampilkan detail vendor | 200 |
| POST | `/api/vendors` | Menambahkan vendor | 201 |
| PUT | `/api/vendors/{vendor}` | Memperbarui seluruh field vendor | 200 |
| DELETE | `/api/vendors/{vendor}` | Menghapus vendor | 204 |

### Menjalankan dan menguji API

```bash
php artisan optimize:clear
php artisan route:list --path=api
php artisan serve
```

Import `Inventaris Vendor - REST API.postman_collection.json` ke Postman. Untuk POST dan PUT, pilih Body → raw → JSON dan kirim seluruh sepuluh field vendor. Header `Accept: application/json` sudah disertakan dalam setiap request di collection. Panduan screenshot dan langkah pengujian tersedia pada `POSTMAN_API_SETUP.md`.

**Catatan keamanan:** lima endpoint tugas ini mengikuti API CRUD dasar tanpa autentikasi token. Endpoint API dapat dipanggil siapa pun yang dapat mengakses server. Jangan publikasikan konfigurasi ini untuk penggunaan produksi sebelum menambahkan autentikasi dan otorisasi API. Autentikasi session dan pembatasan role pada route web tetap dipertahankan.
