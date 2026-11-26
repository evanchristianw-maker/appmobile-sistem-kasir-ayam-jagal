# Sistem Kasir Ayam Jagal

Sistem kasir berbasis website untuk UMKM Ayam Jagal (Jl. Gotong Royong No. 14, Jagalan, Jebres, Surakarta).
Dikembangkan oleh **CTRL Z TEAM (Kelompok 1)**, D3 Teknik Informatika, Sekolah Vokasi, Universitas Sebelas Maret.

## Fitur

**Admin (pemilik)**
- Dashboard ringkasan penjualan dan grafik
- Kelola menu dan harga: kategori, deskripsi, foto, status aktif/nonaktif, hapus (soft delete)
- Kelola rekening bank untuk pembayaran transfer
- Laporan penjualan dan laporan keuangan (rekap pemasukan) berdasarkan periode
- Notifikasi transaksi

**Kasir**
- Mencatat pesanan (keranjang, jumlah, total otomatis)
- Pembayaran tunai (kembalian otomatis), QRIS, dan transfer bank (status Menunggu Konfirmasi, Selesai, Dibatalkan)
- Struk transaksi (pencetakan opsional)

Di luar cakupan: stok bahan, pengantaran, integrasi GoFood/GrabFood/ShopeeFood, payment gateway, aplikasi mobile native, akuntansi menyeluruh, dan pencatatan pengeluaran.

## Teknologi

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.3 |
| Laravel | + Laravel Breeze (Inertia + Vue) |
| Frontend | Vue 3, Inertia.js, Tailwind CSS v3, Vite |
| Database | MySQL |
| Node.js | LTS |
| Composer | 2.x |
| Laporan PDF | barryvdh/laravel-dompdf |

> Seluruh anggota tim memakai **PHP 8.3** dan **Tailwind CSS v3**. Jangan menjalankan upgrade versi sendiri-sendiri.

## Menjalankan di Lokal

Prasyarat: PHP 8.3, Composer, Node.js LTS, MySQL (Laragon atau XAMPP), dan Git.

```powershell
git clone <url-repo>
cd kasir-ayam-jagal
git checkout develop

composer install
npm install

copy .env.example .env
php artisan key:generate
```

Buat database `kasir_ayam_jagal` (HeidiSQL atau phpMyAdmin), lalu sesuaikan `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasir_ayam_jagal
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Di terminal kedua:

```powershell
npm run dev
```

Buka `http://127.0.0.1:8000`.

### Akun awal

Akun Admin dan Kasir dibuat oleh seeder (`database/seeders/DatabaseSeeder.php`).
**Ganti password bawaan sebelum serah terima**, dan jangan menyimpan password asli di repositori.

## Struktur Proyek

```
app/
  Http/Controllers/    MenuController, TransaksiController, LaporanPenjualanController, dst.
  Http/Middleware/     RoleMiddleware (pembatasan akses per peran)
  Models/              User, Menu, Transaksi, DetailTransaksi, dst.
database/
  migrations/          struktur tabel
  seeders/             akun dan data awal
resources/js/
  Pages/               Admin/, Auth/, Cashier/
  Components/          komponen per halaman (Admin, Cashier)
  Composables/         logika tampilan (menu, transaksi kasir, laporan)
routes/web.php         daftar rute
tests/Feature/         pengujian (pembayaran, menu nonaktif, autentikasi)
```

## Pengujian

```powershell
php artisan test
```

## Alur Kerja Git

- Branch: `main` (stabil), `develop` (integrasi), `feature/...` atau `fix/...` (pekerjaan).
- Satu fitur satu branch, digabung lewat Pull Request ke `develop` dan ditinjau satu anggota lain.
- Jalankan `git pull origin develop` sebelum mulai bekerja.
- Format commit: `feat:`, `fix:`, `docs:`, `chore:`.
- Jangan commit `.env`, `vendor/`, `node_modules/`, dan `package-lock.json` yang berubah karena `npm install` saja.

Setelah `git pull`, jalankan hanya yang diperlukan:

| Jika berubah | Jalankan |
|---|---|
| `composer.json` / `composer.lock` | `composer install` |
| `package.json` / `package-lock.json` | `npm install` |
| `database/migrations/` | `php artisan migrate` |
| `.env.example` | tambahkan variabel baru ke `.env` |

## Masalah Umum

| Gejala | Penyebab dan solusi |
|---|---|
| `Access denied for user 'root'` | Periksa `DB_USERNAME` dan `DB_PASSWORD` di `.env`, pastikan MySQL menyala. Coba `DB_HOST=localhost` bila `127.0.0.1` ditolak, lalu `php artisan config:clear`. |
| Perintah `php artisan` gagal di terminal WSL | Gunakan **PowerShell** atau Git Bash (Windows), bukan terminal WSL. |
| `Table '...' doesn't exist` | Migration baru belum dijalankan: `php artisan migrate`. |
| Foto menu tidak tampil | Jalankan `php artisan storage:link`. |
| `Unable to locate file in Vite manifest` | Jalankan `npm run dev` atau `npm run build`. |
| Versi PHP tidak sesuai | Pilih PHP 8.3 di Laragon, lalu buka terminal baru dan cek `php -v`. |

## Deploy (garis besar, shared hosting PHP/MySQL)

1. `composer install --no-dev --optimize-autoloader`
2. `npm run build`, lalu unggah folder `public/build`.
3. Atur `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan koneksi database.
4. `php artisan key:generate` (jika belum), `php artisan migrate --force`, `php artisan storage:link`.
5. Arahkan document root domain ke folder `public/`.
6. Ganti password akun Admin dan Kasir di server.

## Dokumentasi Lain

- Statement of Work, Project Charter, dan WBS
- Software Requirements Specification (SRS)
- Panduan Penggunaan Sistem (untuk Admin dan Kasir)

## Tim

| Nama | Peran |
|---|---|
| Evan Christian Widodo | Project Manager |
| Devora Sherly Christa Aurelia | UI/UX Designer |
| Faizin Anindito Senoputro | Backend Developer |
| Daffa Harashta Rizky Pratama | Frontend Developer |
