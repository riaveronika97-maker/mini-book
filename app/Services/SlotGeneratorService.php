<?php

namespace App\Services;

use App\Models\Slot;
use App\Models\TariffCategory;
use Carbon\Carbon;

class SlotGeneratorService
{
    /**
     * Generate operational slots for specified number of days ahead.
     *
     * @param int $days
     * @return int Count of created slots
     */
    public function generate(int $days = 60): int
    {
        // Ensure default tariff categories exist if database is empty
        if (TariffCategory::count() === 0) {
            TariffCategory::create([
                'name' => 'Siang',
                'slug' => 'siang',
                'start_time' => '08:00',
                'end_time' => '15:00',
                'regular_price' => 100000.00,
                'student_price' => 80000.00,
            ]);
            TariffCategory::create([
                'name' => 'Sore',
                'slug' => 'sore',
                'start_time' => '15:00',
                'end_time' => '18:00',
                'regular_price' => 150000.00,
                'student_price' => 120000.00,
            ]);
            TariffCategory::create([
                'name' => 'Malam',
                'slug' => 'malam',
                'start_time' => '08:00',
                'end_time' => '23:00',
                'regular_price' => 200000.00,
                'student_price' => 160000.00,
            ]);
        }

        $tariffs = TariffCategory::all();
        if ($tariffs->isEmpty()) {
            return 0;
        }

        $createdCount = 0;
        $startDate = Carbon::today();

        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->toDateString();

            // 15 hourly slots from 08:00 to 23:00
            for ($hour = 8; $hour < 23; $hour++) {
                $startTime = sprintf('%02d:00:00', $hour);
                $endTime = sprintf('%02d:00:00', $hour + 1);

                // Find matching tariff category based on start time
                $matchedTariff = $tariffs->first(function ($t) use ($startTime) {
                    $tStart = strlen($t->start_time) === 5 ? $t->start_time . ':00' : $t->start_time;
                    $tEnd = strlen($t->end_time) === 5 ? $t->end_time . ':00' : $t->end_time;
                    return $startTime >= $tStart && $startTime < $tEnd;
                });

                // Default to first tariff if not strictly matched
                $tariffId = $matchedTariff ? $matchedTariff->id : $tariffs->first()->id;

                $slot = Slot::firstOrCreate(
                    [
                        'date' => $date,
                        'start_time' => $startTime,
                    ],
                    [
                        'end_time' => $endTime,
                        'tariff_category_id' => $tariffId,
                        'status' => 'available',
                    ]
                );

                if ($slot->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        }

        return $createdCount;
    }
}
