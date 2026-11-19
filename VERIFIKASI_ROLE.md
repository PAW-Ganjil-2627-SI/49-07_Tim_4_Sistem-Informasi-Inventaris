# Hasil Verifikasi Implementasi Role

## Pemeriksaan yang dijalankan saat paket disiapkan

| Pemeriksaan | Hasil |
|---|---:|
| Pemeriksaan sintaks PHP (`php -l`) pada seluruh file PHP | LULUS |
| Migration role aman terhadap kolom yang sudah ada | LULUS |
| Alias middleware `role` terdaftar di `bootstrap/app.php` | LULUS |
| Routes modul Vendor berada di belakang `auth` | LULUS |
| Admin dan Staff diizinkan mengakses modul | LULUS |
| Endpoint DELETE dibatasi untuk Admin | LULUS |
| `VendorPolicy` hanya mengizinkan Admin menghapus | LULUS |
| Controller menjalankan `Gate::authorize()` untuk tindakan | LULUS |
| Blade index dan detail menyembunyikan Delete via `@can` | LULUS |
| Navbar menampilkan nama dan role pengguna | LULUS |
| Seeder menyediakan akun demo Admin dan Staff | LULUS |
| Route dan halaman login tersedia | LULUS |
| Route dan halaman registrasi tersedia | LULUS |
| Registrasi hanya membuat akun Staff | LULUS |
| Email unik dan konfirmasi password divalidasi | LULUS |
| Test registrasi mencakup role tampering dan validasi | TERSEDIA |
| `.env` dan `vendor` dikecualikan dari Git | LULUS |
| Skrip pemeriksaan statis `tools/verify-role-setup.php` | 18/18 LULUS |

## Batasan verifikasi

HTTP integration tests Laravel belum dieksekusi di lingkungan pembuat paket ini karena folder `vendor` sengaja tidak disertakan dalam ZIP GitHub-ready dan Composer/PDO database driver tidak tersedia pada lingkungan tersebut. Feature tests tersedia di `tests/Feature/VendorRoleAccessTest.php` dan `tests/Feature/RegistrationTest.php` untuk dijalankan setelah project dipasang pada XAMPP.

## Registrasi akun

Halaman registrasi tersedia di `/register`. Pengguna mengisi nama, email, password, dan konfirmasi password. Sistem memberi role `staff` secara otomatis dan tidak menyediakan opsi untuk membuat akun Admin. Setelah registrasi berhasil, pengguna langsung login. Pengujian tersedia di `tests/Feature/RegistrationTest.php`.

## Menjalankan pemeriksaan pada komputer lokal

Setelah menyalin source code ke project lokal dan memastikan `vendor` sudah terpasang:

```powershell
composer dump-autoload
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php tools/verify-role-setup.php
php artisan route:list
php artisan test
```

`php artisan migrate` hanya menjalankan migration yang belum tercatat. Jangan gunakan `php artisan migrate:fresh` atau `php artisan db:wipe` karena database lokal berisi data yang perlu dipertahankan.

Jika feature tests melaporkan driver SQLite tidak tersedia, aktifkan ekstensi `pdo_sqlite` dan `sqlite3` pada `php.ini` yang digunakan PHP CLI, lalu ulangi `php artisan test`.

## Akun demo lokal

- Admin: `admin@inventaris.test` / `Admin123!`
- Staff: `staff@inventaris.test` / `Staff123!`

Akun demo hanya untuk pengujian tugas. Ganti password sebelum penggunaan nyata.
