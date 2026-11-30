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
                    return $startTime >= $t->start_time && $startTime < $t->end_time;
                });

                // Default to first tariff if not strictly matched
                $tariffId = $matchedTariff ? $matchedTariff->id : $tariffs->first()->id;

                Slot::firstOrCreate(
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

                $createdCount++;
            }
        }

        return $createdCount;
    }
}
