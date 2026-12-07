# ParkTrack (Tugas Akhir) – Praktikum Pekan 7: CRUD Reservasi + Upload Bukti Pembayaran

Fitur CRUD lengkap **Reservasi Parkir** dengan upload file `bukti_bayar` (jpg/jpeg/png/pdf, maks. 2 MB).

## Cara menjalankan
Salin/timpa seluruh isi zip ini ke folder project Pekan 6 Anda (atau ekstrak ke folder baru lalu `composer install`).

```bash
composer install              # hanya jika folder vendor belum ada
php artisan migrate           # menambah kolom reservasi.bukti_bayar
php artisan db:seed           # opsional (8 reservasi pertama dimiliki admin agar daftar & pagination terisi)
php artisan storage:link      # WAJIB agar file bukti tampil/terunduh
php artisan serve
```
Akun: `admin@parktrack.test` / `admin123`. Menu **Reservasi** muncul setelah login (`/reservasi`).
Pastikan `.env` memakai database `db_parktrack`. Bila ingin bersih: `php artisan migrate:fresh --seed`.

## Yang diubah/ditambah
| Berkas | Keterangan |
|---|---|
| `database/migrations/2026_11_14_100000_add_bukti_bayar_to_reservasi_table.php` | Kolom path file `bukti_bayar` |
| `app/Providers/AppServiceProvider.php` | **Nama file diperbaiki** (sebelumnya `AppServicesProvider.php`, tidak cocok dengan nama class sehingga gagal di-load); mengatur view pagination |
| `routes/web.php` | `Route::resource('reservasi', ReservasiController::class)` di dalam middleware `auth` |
| `app/Http/Controllers/ReservasiController.php` | CRUD + upload (`store()`), hapus file lama saat diganti/dihapus, hanya pemilik yang boleh akses (403) |
| `app/Models/Reservasi.php` | Accessor `bukti_url` dan `bukti_adalah_pdf` |
| `resources/views/reservasi/*` | index (thumbnail + pagination), create, edit, show, partial `_bukti` |
| `resources/views/vendor/pagination/parktrack.blade.php` | Tampilan pagination |
| `resources/views/layouts/app.blade.php`, `dashboard.blade.php` | Menu & gaya form/tabel baru |
| `tests/Feature/ReservasiCrudTest.php` | 14 tes otomatis (`php artisan test`) |

## Bukti untuk laporan
- phpMyAdmin: tabel `reservasi`, kolom `bukti_bayar` (contoh isi `bukti_bayar/xxxx.png`).
- Folder `storage/app/public/bukti_bayar` berisi file yang diunggah.
