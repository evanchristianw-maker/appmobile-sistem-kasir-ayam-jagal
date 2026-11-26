# Sistem Kasir Ayam Jagal

Aplikasi kasir berbasis Laravel, Inertia, dan Vue. Backend Laravel dan frontend Vue berada di folder terpisah.

## Struktur

- `backend/` — aplikasi Laravel, routes, database, storage, dan tes.
- `frontend/` — halaman Vue, komponen, CSS, dan konfigurasi Vite.

## Menjalankan aplikasi

Pasang dependensi backend dari folder `backend/`:

```powershell
cd backend
composer install
```

Siapkan `backend/.env` dari `backend/.env.example` bila belum ada, lalu atur koneksi database dan jalankan migrasi:

```powershell
php artisan key:generate
php artisan migrate --seed
```

Pasang dependensi frontend dan buat aset:

```powershell
cd ..\frontend
npm install
npm run build
```

Untuk pengembangan, jalankan Laravel (`php artisan serve`) dari `backend/` dan Vite (`npm run dev`) dari `frontend/` di terminal terpisah.
