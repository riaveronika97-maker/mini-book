<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packag/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://opensource.org/licenses/MIT"><img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License"></a>
</p>

# MiniBook — Aplikasi Penyewaan Lapangan Minisoccer

MiniBook adalah aplikasi web modern berbasis Laravel 9 & Bootstrap 5 untuk sistem penyewaan lapangan minisoccer, manajemen jadwal, verifikasi pembayaran, laporan pendapatan harian/bulanan, dan pemeliharaan otomatis.

---

## Fitur Utama

- **Pemesanan Mandiri (Guest Booking)**: Pelanggan dapat memesan slot waktu secara real-time tanpa perlu mendaftar akun, dengan pengecekan riwayat menggunakan kode booking dan nomor WhatsApp.
- **Kategori Tarif Dinamis**: Tarif berdasarkan jam operasional (Siang: 08–15, Sore: 15–18, Malam: 18–23) dengan opsi diskon pelajar 20%.
- **Pencegahan Double Booking**: Dilindungi secara atomik menggunakan transaksi database `lockForUpdate()`.
- **Verifikasi & Manajemen Pembayaran**: Admin memverifikasi bukti transfer (disimpan aman di disk private) dengan alur persetujuan atau penolakan.
- **Pembatalan & Denda**: Pembatalan pesanan `Menunggu Verifikasi` gratis, sedangkan pesanan `Disetujui/Lunas` dikenakan denda 50%.
- **Dashboard & Laporan PDF**: Dashboard harian & bulanan untuk Admin & Owner, dilengkapi unduhan laporan PDF via `barryvdh/laravel-dompdf`.
- **Scheduler & Cleanup Otomatis**: Generator slot harian, kedaluwarsa pesanan pending 24 jam, dan pembersihan file bukti transfer yatim.

---

## Panduan Instalasi & Setup

1. **Clone repository dan masuk ke direktori proyek**:
   ```bash
   cd mini-book
   ```
2. **Install dependensi PHP (Composer)**:
   ```bash
   composer install
   ```
3. **Install dependensi Node.js & Compile Asset (Laravel Mix)**:
   ```bash
   npm install
   npm run dev
   ```
4. **Konfigurasi Lingkungan (`.env`)**:
   Salin file `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan konfigurasi database MySQL:
   ```env
   APP_NAME=MiniBook
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mini-book
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```
6. **Jalankan Migrasi & Seeder Database**:
   Pastikan database MySQL `mini-book` sudah dibuat, lalu jalankan:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser pada alamat: `http://127.0.0.1:8000`.

---

## Akun Demo (Login Admin & Owner)

Login hanya diperlukan untuk peran **Admin** dan **Owner**:

1. **Owner (Pengaturan & Manajemen Penuh)**:
   - Email: `owner@minibook.test`
   - Password: `password`

2. **Admin (Verifikasi Pembayaran & Slot Maintenance)**:
   - Email: `admin@minibook.test`
   - Password: `password`

---

## Pengujian (Testing)

Untuk menjalankan seluruh rangkaian unit dan feature test (45 test), gunakan perintah:
```bash
php artisan test
```

---

## Lisensi

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
