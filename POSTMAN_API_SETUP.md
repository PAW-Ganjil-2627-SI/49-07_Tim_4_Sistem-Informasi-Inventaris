# Panduan Pengujian REST API Vendor dengan Postman

Panduan ini menyiapkan lima pengujian CRUD sesuai urutan tugas: GET semua data, GET berdasarkan ID, POST, PUT, dan DELETE.

## 1. Aktifkan API di proyek lokal

ZIP ini sudah menyertakan `routes/api.php`, API controller, API resource, dan pendaftaran route API pada `bootstrap/app.php`. Tidak perlu membuat proyek Laravel baru atau memasang Sanctum untuk lima pengujian CRUD dasar ini.

Buka terminal pada folder proyek, lalu jalankan:

```bash
composer install
php artisan optimize:clear
php artisan route:list --path=api
php artisan serve
```

Route yang diharapkan:

| Method | URI | Tujuan |
|---|---|---|
| GET | `api/vendors` | Menampilkan semua vendor |
| POST | `api/vendors` | Menambahkan vendor |
| GET | `api/vendors/{vendor}` | Menampilkan satu vendor |
| PUT | `api/vendors/{vendor}` | Mengubah vendor |
| DELETE | `api/vendors/{vendor}` | Menghapus vendor |

Pastikan `.env` menunjuk ke database yang sama dengan aplikasi web dan tabel `vendors` sudah tersedia. Jangan jalankan `migrate:fresh` atau `db:wipe` pada database yang berisi data penting.

## 2. Import koleksi Postman

Import file `Inventaris Vendor - REST API.postman_collection.json` melalui Postman → Import.

Koleksi menggunakan base URL `http://127.0.0.1:8000`. Jalankan server dengan `php artisan serve` selama pengujian.

Setiap request sudah membawa header:

```http
Accept: application/json
Content-Type: application/json
```

## 3. Urutan pengujian

1. **GET – List Vendors**: status yang diharapkan `200`. Request ini otomatis menyimpan ID vendor pertama ke collection variable `vendor_id` jika ditemukan.
2. **GET – Vendor by ID**: status yang diharapkan `200`. Jika database kosong, buat/masukkan satu vendor terlebih dahulu melalui aplikasi web atau database, kemudian isi collection variable `vendor_id` dengan ID tersebut.
3. **POST – Create Vendor**: gunakan Body → raw → JSON. Status yang diharapkan `201`. Email menggunakan timestamp agar tidak bentrok. ID data yang baru dibuat disimpan otomatis sebagai `vendor_id` untuk PUT dan DELETE.
4. **PUT – Update Vendor**: gunakan Body → raw → JSON dan kirim seluruh sepuluh field yang diwajibkan. Status yang diharapkan `200`.
5. **DELETE – Delete Vendor**: menghapus vendor yang dibuat saat POST. Status yang diharapkan `204` (response tanpa body).

## 4. Body JSON

Field yang wajib dikirim untuk POST dan PUT:

```json
{
  "company_name": "Vendor API Postman",
  "supplier_type": "Supplier Umum",
  "status": "Aktif",
  "address": "Jl. Contoh Nomor 10",
  "city": "Bandung",
  "legal_status": "Terdaftar",
  "documents_status": "Sudah Lengkap",
  "pic_name": "Nama PIC",
  "pic_position": "Procurement Staff",
  "email": "vendor@example.test"
}
```

Nilai `status` hanya menerima `Aktif` atau `Tidak Aktif`.

## 5. Screenshot yang dikumpulkan

Ambil screenshot fullscreen Postman setelah setiap request selesai. Pastikan screenshot memperlihatkan method, URL, response body (jika ada), dan status code. Untuk POST dan PUT, tampilkan tab Body yang berisi JSON request. Untuk DELETE, tampilkan `204 No Content`; response body kosong adalah kondisi yang benar.

## Catatan akses

Endpoint API pada tahap ini tidak memakai autentikasi token, sesuai cakupan lima pengujian CRUD dasar. Ini berarti siapa pun yang dapat mengakses server dapat memanggil endpoint tersebut. Jangan publikasikan API seperti ini ke internet atau gunakan untuk data produksi tanpa menambahkan autentikasi dan otorisasi. Pembatasan role pada halaman web yang sudah ada tetap dipertahankan dan tidak diubah oleh penambahan endpoint ini.
