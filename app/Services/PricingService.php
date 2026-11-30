<?php

namespace App\Services;

use App\Models\TariffCategory;

class PricingService
{
    /**
     * Calculate total price for given slots and student status.
     *
     * @param \Illuminate\Support\Collection|array $slots
     * @param bool $isStudent
     * @return float
     */
    public function calculateTotal($slots, bool $isStudent = false): float
    {
        $total = 0;
        foreach ($slots as $slot) {
            $cat = $slot->tariffCategory ?? null;
            if (!$cat && isset($slot->tariff_category_id)) {
                $cat = TariffCategory::find($slot->tariff_category_id);
            }

            if ($cat) {
                $total += $isStudent ? (float) $cat->student_price : (float) $cat->regular_price;
            }
        }

        return $total;
    }

    /**
     * Get price snapshot for a single slot.
     *
     * @param mixed $slot
     * @param bool $isStudent
     * @return float
     */
    public function getSlotPrice($slot, bool $isStudent = false): float
    {
        $cat = $slot->tariffCategory ?? null;
        if (!$cat && isset($slot->tariff_category_id)) {
            $cat = TariffCategory::find($slot->tariff_category_id);
        }

        if (!$cat) {
            return 0.0;
        }

        return $isStudent ? (float) $cat->student_price : (float) $cat->regular_price;
    }
}
