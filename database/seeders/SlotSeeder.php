<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ambil data kategori tarif untuk pemetaan jam
        $tariffs = DB::table('tariff_categories')->get();

        // Jam operasional 08:00 - 23:00 (15 slot per hari)
        // 08:00-09:00, 09:00-10:00, ..., 22:00-23:00
        $startDate = Carbon::today();
        $daysToGenerate = 60;

        for ($i = 0; $i < $daysToGenerate; $i++) {
            $currentDate = $startDate->copy()->addDays($i)->format('Y-m-d');

            for ($hour = 8; $hour < 23; $hour++) {
                $startTime = sprintf('%02d:00', $hour);
                $endTime = sprintf('%02d:00', $hour + 1);

                // Tentukan kategori tarif berdasarkan jam
                // Siang: 08:00 - 15:00
                // Sore: 15:00 - 18:00
                // Malam: 18:00 - 23:00
                $tariffCategoryId = null;
                if ($hour >= 8 && $hour < 15) {
                    $tariffCategoryId = $tariffs->where('slug', 'siang')->first()->id ?? 1;
                } elseif ($hour >= 15 && $hour < 18) {
                    $tariffCategoryId = $tariffs->where('slug', 'sore')->first()->id ?? 2;
                } else {
                    $tariffCategoryId = $tariffs->where('slug', 'malam')->first()->id ?? 3;
                }

                DB::table('slots')->updateOrInsert(
                    [
                        'date' => $currentDate,
                        'start_time' => $startTime,
                    ],
                    [
                        'end_time' => $endTime,
                        'tariff_category_id' => $tariffCategoryId,
                        'status' => 'available',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
