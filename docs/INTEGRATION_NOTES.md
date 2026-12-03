# Catatan Integrasi Empat Modul

## Sumber

- Main (Rak) — fondasi Laravel 13.38.0.
- Vendor (hasil upgrade Laravel 13) — modul Direktori Vendor.
- Armada Operasional — modul dashboard dan jadwal perawatan.
- Katalog — modul master data barang.

## Perubahan integrasi

1. Mempertahankan `composer.json`, `composer.lock`, `bootstrap/app.php`, konfigurasi inti, autentikasi, dan middleware dari Main.
2. Menyatukan seluruh route web dengan middleware `auth` dan `role:admin,staff`; route DELETE web berada pada `role:admin`.
3. Menyatukan route API dengan prefix nama `api.`.
4. Mendaftarkan `VendorPolicy` pada `AppServiceProvider` Main.
5. Menambahkan helper `isAdmin()` dan `isStaff()` ke model `User` Main.
6. Membuat seeder demo idempotent menggunakan `firstOrCreate()` agar proses seed tidak menimpa password akun yang sudah ada.
7. Memperbaiki migrasi Armada agar membuat `nomor_seri` dan `tanggal_perawatan` yang digunakan model/controller.
8. Menulis ulang tampilan Armada dan Katalog supaya menggunakan layout serta stylesheet Main; menyempurnakan kartu Armada agar media gambar terisolasi dan tidak menimpa konten.
9. Menambahkan `spesifikasi_teknis` pada tabel `barang`, model, validasi web/API, resource, dan form Katalog sesuai cakupan Studi Kasus 04.
10. Mengunci kode barang Katalog sebagai primary key yang tidak dapat diubah melalui form update.
11. Menghapus referensi endpoint uji koneksi terbuka dari route hasil akhir.
12. Menambahkan pilihan role Staff/Admin pada halaman Register. Registrasi Admin dilindungi kode undangan dari `ADMIN_REGISTRATION_CODE` di `.env`; kode diverifikasi di server dan tidak dipercaya langsung dari input role.

## Hal yang masih perlu diverifikasi saat runtime

- Jalankan Composer install dan migrasi pada PHP 8.3+ dengan MySQL.
- Uji seluruh CRUD empat modul, route model binding, pagination, dan API di Postman.
- Uji registrasi Staff, registrasi Admin dengan kode undangan benar/salah, lalu uji role staff dan admin pada route web.
- API belum memakai autentikasi token; endpoint API harus diproteksi sebelum deployment publik.
- Skema perawatan Armada saat ini merekam nomor seri dan tanggal perawatan, tetapi belum memiliki tabel master kendaraan terpisah.
- Field spesifikasi teknis ditambahkan ke skema Katalog karena diwajibkan oleh deskripsi Studi Kasus 04, tetapi tidak tersedia pada struktur sumber awal.
- Akun demo hanya untuk kebutuhan lokal/penilaian dan wajib diganti sebelum deployment.

## Hasil pemeriksaan statis pada paket hasil integrasi

- 72 file PHP lolos `php -l`.
- `composer.json` valid sebagai JSON dan mempertahankan dependency/lockfile Laravel 13.38.0 dari Main.
- Referensi view controller dan Blade include yang diperiksa tidak mengarah ke view yang hilang.
- Tidak ditemukan duplikasi deklarasi tabel `Schema::create` pada migrasi yang digabungkan.
- Tidak ditemukan duplikasi pasangan metode/URI route web eksplisit.
- Tidak ada pemanggilan `@vite`, Bootstrap CDN, `el-dialog`, atau route `home` pada view aktif.
- `php artisan route:list` belum dapat dijalankan di lingkungan pembentukan paket karena folder `vendor/` belum dipasang dan Composer tidak tersedia. Jalankan `composer install` pada laptop anggota sebelum pengujian runtime.
- Sumber yang diunggah berupa ZIP tanpa direktori `.git`; paket ini adalah hasil integrasi kode, bukan merge commit GitHub dan belum dipush ke repository.
