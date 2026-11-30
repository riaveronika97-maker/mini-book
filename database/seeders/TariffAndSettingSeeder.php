<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TariffAndSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Kategori Tarif (Berdasarkan PRD & Desain)
        $tariffs = [
            [
                'name' => 'Siang',
                'slug' => 'siang',
                'start_time' => '08:00',
                'end_time' => '15:00',
                'regular_price' => 100000.00,
                'student_price' => 80000.00,
            ],
            [
                'name' => 'Sore',
                'slug' => 'sore',
                'start_time' => '15:00',
                'end_time' => '18:00',
                'regular_price' => 150000.00,
                'student_price' => 120000.00,
            ],
            [
                'name' => 'Malam',
                'slug' => 'malam',
                'start_time' => '18:00',
                'end_time' => '23:00',
                'regular_price' => 200000.00,
                'student_price' => 160000.00,
            ],
        ];

        foreach ($tariffs as $tariff) {
            DB::table('tariff_categories')->updateOrInsert(
                ['slug' => $tariff['slug']],
                array_merge($tariff, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        // 2. Pengaturan Awal (Settings)
        $settings = [
            [
                'key' => 'bank_account',
                'value' => 'BCA 1234567890 a.n. Minisoccer Ngabang',
            ],
            [
                'key' => 'cancellation_fee_percentage',
                'value' => '50',
            ],
            [
                'key' => 'pending_hold_hours',
                'value' => '24',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
