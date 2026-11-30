<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Booking;
use App\Models\Slot;
use App\Models\TariffCategory;
use Carbon\Carbon;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_scopes_and_accessors()
    {
        $bookingPending = Booking::create([
            'booking_code' => 'MB-20261130-1111',
            'customer_name' => 'Budi',
            'whatsapp' => '081234567890',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
            'expires_at' => Carbon::now()->addHours(24),
        ]);

        $bookingApproved = Booking::create([
            'booking_code' => 'MB-20261130-2222',
            'customer_name' => 'Andi',
            'whatsapp' => '081234567891',
            'total_amount' => 200000,
            'status' => 'Disetujui/Lunas',
            'expires_at' => Carbon::now()->addHours(24),
        ]);

        // Test Scopes
        $this->assertEquals(1, Booking::pending()->count());
        $this->assertEquals(1, Booking::approved()->count());
        $this->assertEquals(1, Booking::status('Menunggu Verifikasi')->count());

        // Test Accessor is_expired (not expired)
        $this->assertFalse($bookingPending->is_expired);

        // Test Accessor is_expired (expired)
        $bookingPending->update(['expires_at' => Carbon::now()->subHour()]);
        $this->assertTrue($bookingPending->fresh()->is_expired);
    }
}
