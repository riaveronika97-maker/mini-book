<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Str;

class BookingCodeService
{
    /**
     * Generate unique booking code with format MB-YYYYMMDD-XXXX.
     *
     * @return string
     */
    public static function generate(): string
    {
        $prefix = 'MB-' . date('Ymd') . '-';

        do {
            $randomString = strtoupper(Str::random(4));
            $code = $prefix . $randomString;
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }
}
