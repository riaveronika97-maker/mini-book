# MiniBook — Scheduler & Cron Documentation

Panduan ini menjelaskan konfigurasi, penjadwalan, dan pengelolaan command maintenance/cleanup otomatis (Task 9.1 sampai Task 9.5) pada aplikasi **MiniBook**.

---

## 1. Daftar Artisan Command

MiniBook menyediakan 3 Artisan command utama untuk pemeliharaan sistem otomatis:

1. **`slots:generate`**
   - **Deskripsi**: Menghasilkan slot jadwal operasional secara aman (idempotent) untuk beberapa hari ke depan (default 60 hari). Mencegah duplikasi slot dengan pemeriksaan tanggal dan jam.
   - **Opsi**: `--days=N` (Menentukan jumlah hari ke depan yang akan digenerate, default: `60`).
   - **Contoh Penggunaan**:
     ```bash
     php artisan slots:generate --days=30
     ```

2. **`bookings:expire-pending`**
   - **Deskripsi**: Memeriksa pesanan dengan status `Menunggu Verifikasi` yang telah melewati batas waktu verifikasi 24 jam (`expires_at`), mengubah statusnya menjadi `Kadaluwarsa`, mengembalikan status slot terkait kembali menjadi `available`, serta mencatat riwayat perubahan status (`booking_status_histories`).
   - **Contoh Penggunaan**:
     ```bash
     php artisan bookings:expire-pending
     ```

3. **`proofs:cleanup`**
   - **Deskripsi**: Membersihkan file bukti transfer pada disk `private` (`storage/app/private/payment_proofs`) yang sudah tidak tertaut ke pesanan aktif manapun di database (yatim) dan telah melewati batas umur file (default 7 hari).
   - **Opsi**: `--days=N` (Batas umur minimal dalam hari untuk file yatim yang dihapus, default: `7`).
   - **Contoh Penggunaan**:
     ```bash
     php artisan proofs:cleanup --days=7
     ```

---

## 2. Konfigurasi Penjadwalan (Scheduler)

Seluruh command di atas telah didaftarkan di dalam `app/Console/Kernel.php` dengan jadwal eksekusi berikut:

| Command | Frekuensi | Deskripsi Jadwal |
| :--- | :--- | :--- |
| `slots:generate --days=60` | Setiap hari (`dailyAt('00:00')`) | Memastikan ketersediaan slot selalu tersedia hingga 60 hari ke depan setiap pukul 00:00 WIB. |
| `bookings:expire-pending` | Setiap jam (`hourly()`) | Otomatis membatalkan pesanan pending yang kedaluwarsa tiap 1 jam. |
| `proofs:cleanup --days=7` | Setiap minggu (`weeklyOn(0, '02:00')`) | Membersihkan file sampah bukti transfer setiap Hari Minggu pukul 02:00 WIB. |

---

## 3. Instalasi Cron Job pada Server Produksi

Agar scheduler Laravel dapat berjalan secara otomatis di server produksi (Linux/VPS), Anda perlu menambahkan satu entri crontab pada server Anda.

1. Buka konfigurasi crontab server:
   ```bash
   crontab -e
   ```
2. Tambahkan baris berikut (sesuaikan path `/path/to/mini-book` dengan direktori aktual proyek Anda dan path PHP Anda):
   ```cron
   * * * * * cd /path/to/mini-book && php artisan schedule:run >> /dev/null 2>&1
   ```

---

## 4. Pengujian Manual Scheduler

Anda dapat menguji eksekusi scheduler secara manual melalui perintah Artisan:

- Menjalankan scheduler sekali:
  ```bash
  php artisan schedule:run
  ```
- Melihat daftar task yang terjadwal:
  ```bash
  php artisan schedule:list
  ```
