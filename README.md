# Maison Lavé - Website & Sistem Pesanan Laundry

Tema mewah dan elegan (navy tengah malam, emas champagne, tipografi Cormorant Garamond + Jost).
Laravel 11, tanpa Node/Vite (CSS sudah siap di `public/css/app.css`), database default SQLite.

## Fitur
- Website publik: hero, daftar layanan & harga (dinamis dari database), proses kerja, formulir pesan jemput.
- Lacak pesanan dengan kode nota (`/lacak`), lengkap dengan timeline status.
- Panel admin (`/admin`): ringkasan pendapatan & status, CRUD layanan/harga, kelola pesanan, ubah status, tandai lunas, cetak nota, tombol WhatsApp pelanggan.

## Instalasi (butuh PHP 8.2+ dan Composer)
```bash
composer install
composer run setup      # salin .env, key:generate, migrate --seed, storage:link
php artisan serve
```
Buka http://localhost:8000

Login admin: `admin@maisonlave.test` / `password` (ubah di `.env` lewat ADMIN_EMAIL dan ADMIN_PASSWORD sebelum `migrate --seed`, atau ganti password setelah masuk).

## Kustomisasi cepat
- Nama brand: `APP_NAME` di `.env`
- Nomor WhatsApp, alamat, jam buka: `BUSINESS_PHONE`, `BUSINESS_ADDRESS`, `BUSINESS_HOURS`
- Warna: variabel di bagian atas `public/css/app.css`
- MySQL: ubah `DB_CONNECTION=mysql` dan isi kredensial di `.env`, lalu `php artisan migrate --seed`

## Deploy
Arahkan document root ke folder `public/`. Set `APP_ENV=production`, `APP_DEBUG=false`, lalu `php artisan config:cache`.

Update 1: setup proyek

Update 2: fitur service

Update 3: validasi data

Update 4: dokumentasi akhir
