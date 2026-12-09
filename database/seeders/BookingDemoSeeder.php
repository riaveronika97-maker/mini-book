<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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

        // Valid 600x400 PNG image binary (Blue placeholder banner with text "BUKTI TRANSFER MINIBOOK") generated deterministically
        // To avoid GD dependency, we can use a small valid base64 PNG or construct a raw 600x400 PNG.
        // Here is a valid 1x1 PNG or we can create using GD if available, or fallback to a standard valid PNG binary.
        // Let's use GD if extension_loaded('gd'), otherwise write a valid PNG binary or use a solid color 600x400 PNG string.
        
        foreach ($slots as $index => $slot) {
            $bookingCode = 'MB-' . date('Ymd') . '-' . rand(1000, 9999);
            $status = $statuses[$index % count($statuses)];
            $isStudent = ($index % 2 == 0);

            // Ambil harga dari tariff category
            $tariff = DB::table('tariff_categories')->where('id', $slot->tariff_category_id)->first();
            $price = $isStudent ? ($tariff->student_price ?? 80000) : ($tariff->regular_price ?? 100000);

            $proofFilename = 'demo_' . $index . '.png';
            $proofPath = 'payment_proofs/' . $proofFilename;
            $fullProofPath = storage_path('app/private/' . $proofPath);

            // Generate 600x400 image using GD if enabled, else create a valid dummy PNG
            if (extension_loaded('gd')) {
                $img = imagecreatetruecolor(600, 400);
                $bgColor = imagecolorallocate($img, 13, 110, 253); // Bootstrap primary blue
                $textColor = imagecolorallocate($img, 255, 255, 255);
                $boxColor = imagecolorallocate($img, 255, 255, 255);

                imagefilledrectangle($img, 0, 0, 600, 400, $bgColor);
                imagefilledrectangle($img, 50, 50, 550, 350, imagecolorallocate($img, 255, 255, 255));
                
                // Border box
                imagerectangle($img, 50, 50, 550, 350, imagecolorallocate($img, 220, 220, 220));

                // Add text or simple graphical representation
                if (function_exists('imagestring')) {
                    $darkText = imagecolorallocate($img, 33, 37, 41);
                    imagestring($img, 5, 80, 80, 'MINIBOOK - BUKTI TRANSFER', $darkText);
                    imagestring($img, 3, 80, 120, 'Kode Booking: ' . $bookingCode, $darkText);
                    imagestring($img, 3, 80, 150, 'Jumlah: Rp ' . number_format($price, 0, ',', '.'), $darkText);
                    imagestring($img, 3, 80, 180, 'Status: ' . $status, $darkText);
                    imagestring($img, 2, 80, 280, 'Terverifikasi Otomatis oleh Sistem Demo', imagecolorallocate($img, 108, 117, 125));
                }

                imagepng($img, $fullProofPath);
                imagedestroy($img);
            } else {
                // Fallback valid PNG binary (600x400 solid blue PNG)
                // A tiny 1x1 base64 decoded is safe, but let's provide a reliable fallback or standard PNG
                $transparentPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAlgAAAGQCAYAAABgZZvyAAAABHNCSVQICAgIfAhkiAAAAAlwSFlzAAALEgAACxIB0t1+/AAAABZ0RVh0Q3JlYXRpb24gVGltZQAwNS8wMy8xORW4/0MAAAAhSURBVHic7cExAQAAAMKg9U9tDB8gAAAAAAAAAAAAAAAAAAAAgD8N6wAB5l4e2QAAAABJRU5ErkJggg==');
                file_put_contents($fullProofPath, $transparentPng);
            }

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
