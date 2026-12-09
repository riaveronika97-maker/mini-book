<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class BookingDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ambil beberapa slot hari ini dan beberapa hari ke belakang/depan untuk demo laporan
        $slots = DB::table('slots')->where('status', 'available')->limit(10)->get();

        if ($slots->isEmpty()) {
            return;
        }

        $statuses = ['Menunggu Verifikasi', 'Disetujui/Lunas', 'Batal', 'Ditolak'];
        $teamNames = ['Garuda FC', 'Pelangi United', 'Merdeka Boys', 'Nusantara Sparing', 'Borneo Kickers'];
        $customerNames = ['Budi Santoso', 'Andi Pratama', 'Rahmat Hidayat', 'Siti Rahma', 'Joko Widodo'];

        // Pastikan direktori storage privat payment_proofs ada
        $privateProofDir = storage_path('app/private/payment_proofs');
        if (!file_exists($privateProofDir)) {
            mkdir($privateProofDir, 0755, true);
        }

        // Buat file gambar fisik valid (1x1 PNG transparan) untuk demo
        $transparentPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');

        foreach ($slots as $index => $slot) {
            $bookingCode = 'MB-' . date('Ymd') . '-' . rand(1000, 9999);
            $status = $statuses[$index % count($statuses)];
            $isStudent = ($index % 2 == 0);

            // Ambil harga dari tariff category
            $tariff = DB::table('tariff_categories')->where('id', $slot->tariff_category_id)->first();
            $price = $isStudent ? ($tariff->student_price ?? 80000) : ($tariff->regular_price ?? 100000);

            $proofFilename = 'demo_' . $index . '.png';
            $proofPath = 'payment_proofs/' . $proofFilename;
            
            // Tulis file fisik ke storage/app/private/payment_proofs/demo_X.png
            file_put_contents(storage_path('app/private/' . $proofPath), $transparentPng);

            $bookingId = DB::table('bookings')->insertGetId([
                'booking_code' => $bookingCode,
                'customer_name' => $customerNames[$index % count($customerNames)],
                'team_name' => $teamNames[$index % count($teamNames)],
                'whatsapp' => '0812345678' . $index,
                'is_student' => $isStudent,
                'total_amount' => $price,
                'status' => $status,
                'payment_proof' => $proofPath,
                'admin_notes' => $status === 'Ditolak' ? 'Bukti transfer tidak valid/kurang jelas.' : null,
                'expires_at' => Carbon::now()->addHours(24),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Hubungkan booking dengan slot pada tabel pivot booking_slots
            DB::table('booking_slots')->insert([
                'booking_id' => $bookingId,
                'slot_id' => $slot->id,
                'price_snapshot' => $price,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Jika status disetujui, ubah status slot menjadi booked
            if ($status === 'Disetujui/Lunas') {
                DB::table('slots')->where('id', $slot->id)->update(['status' => 'booked']);
            }

            // Catat history
            DB::table('booking_status_histories')->insert([
                'booking_id' => $bookingId,
                'user_id' => null,
                'from_status' => null,
                'to_status' => $status,
                'notes' => 'Demo initial status seeding',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
