<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Slot;
use App\Models\TariffCategory;
use App\Models\Booking;
use App\Models\BookingSlot;

class BookingCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_cancellation_pending_is_free()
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
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-20261201-TEST',
            'customer_name' => 'Batal Testing',
            'team_name' => 'Test FC',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 100000,
        ]);

        $response = $this->post(route('booking.cancel', ['code' => $booking->booking_code]), [
            'cancellation_reason' => 'Ada halangan mendadak',
            'agree_penalty' => '1',
        ]);

        $response->assertRedirect(route('booking.success', ['code' => $booking->booking_code]));
        
        $this->assertEquals('Batal', $booking->fresh()->status);
        $this->assertEquals('available', $slot->fresh()->status);
    }

    public function test_booking_cancellation_approved_incurs_50_percent_penalty()
    {
        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 200000,
            'student_price' => 160000,
        ]);

        $slot = Slot::create([
            'date' => '2026-12-01',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-20261201-APPV',
            'customer_name' => 'Approved Cancel',
            'team_name' => 'Appv FC',
            'whatsapp' => '08123456789',
            'total_amount' => 200000,
            'status' => 'Disetujui/Lunas',
        ]);

        BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 200000,
        ]);

        $response = $this->post(route('booking.cancel', ['code' => $booking->booking_code]), [
            'cancellation_reason' => 'Jadwal ulang turnamen',
            'agree_penalty' => '1',
        ]);

        $response->assertRedirect(route('booking.success', ['code' => $booking->booking_code]));
        
        $updated = $booking->fresh();
        $this->assertEquals('Batal', $updated->status);
        $this->assertEquals('available', $slot->fresh()->status);
        $this->assertStringContainsString('Denda: Rp 100.000', $updated->admin_notes);
        $this->assertStringContainsString('Refund: Rp 100.000', $updated->admin_notes);
    }
}
