<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\TariffCategory;
use App\Models\Slot;
use App\Services\PricingService;
use App\Services\SlotGeneratorService;
use App\Services\BookingService;
use App\Services\ReportService;

class ServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_pricing_service_calculates_correctly()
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

        $pricing = new PricingService();
        $this->assertEquals(100000, $pricing->calculateTotal([$slot], false));
        $this->assertEquals(80000, $pricing->calculateTotal([$slot], true));
    }

    public function test_slot_generator_service_creates_slots()
    {
        TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '23:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $generator = new SlotGeneratorService();
        $count = $generator->generate(2); // 2 days

        $this->assertEquals(30, $count); // 2 days * 15 slots
        $this->assertEquals(30, Slot::count());
    }

    public function test_booking_and_report_services()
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

        $bookingService = new BookingService(new PricingService());
        $booking = $bookingService->createBooking([
            'customer_name' => 'Service Test',
            'team_name' => 'Service FC',
            'whatsapp' => '08123456789',
            'is_student' => false,
            'payment_proof' => 'proofs/test.jpg',
        ], [$slot->id]);

        $this->assertNotNull($booking);
        $this->assertEquals('Menunggu Verifikasi', $booking->status);

        $reportService = new ReportService();
        $daily = $reportService->getDailyReport('2026-12-01');
        $this->assertEquals(1, $daily['occupied_slots']);

        $monthly = $reportService->getMonthlyReport('2026-12');
        $this->assertEquals(1, $monthly['rented_slots_count']);

        $cancelled = $bookingService->cancelBooking($booking, 'Test cancel service');
        $this->assertEquals('Batal', $cancelled->status);
        $this->assertEquals('available', $slot->fresh()->status);
    }
}
