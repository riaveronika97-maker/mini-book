<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\BookingCodeService;
use App\Models\Booking;

class BookingCodeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_code_generation_format_and_uniqueness()
    {
        $code1 = BookingCodeService::generate();

        $this->assertStringStartsWith('MB-' . date('Ymd') . '-', $code1);
        $this->assertEquals(16, strlen($code1));

        // Test uniqueness & collision handling by pre-creating code
        Booking::create([
            'booking_code' => $code1,
            'customer_name' => 'Tester',
            'whatsapp' => '081234567890',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        $code2 = BookingCodeService::generate();
        $this->assertNotEquals($code1, $code2);
        $this->assertStringStartsWith('MB-' . date('Ymd') . '-', $code2);
    }
}
