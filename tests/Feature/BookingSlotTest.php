<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Booking;
use App\Models\Slot;
use App\Models\TariffCategory;
use App\Models\BookingSlot;
use Carbon\Carbon;

class BookingSlotTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_slot_relationship_and_casts()
    {
        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $slot = Slot::create([
            'date' => '2026-12-01',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-20261130-9999',
            'customer_name' => 'Rian',
            'whatsapp' => '081234567899',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        $bookingSlot = BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 100000,
        ]);

        $this->assertEquals('100000.00', $bookingSlot->price_snapshot);
        $this->assertEquals($booking->id, $bookingSlot->booking->id);
        $this->assertEquals($slot->id, $bookingSlot->slot->id);
    }
}
