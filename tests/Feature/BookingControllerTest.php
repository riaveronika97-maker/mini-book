<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Slot;
use App\Models\TariffCategory;
use App\Models\Booking;

class BookingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_create_requires_valid_slots()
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
            'status' => 'booked', // Booked slot should fail create validation
        ]);

        $response = $this->get(route('booking.create', ['slots' => [$slot->id]]));
        $response->assertRedirect(route('schedule.index'));
    }

    public function test_booking_store_creates_booking_and_updates_slot_status()
    {
        Storage::fake('private');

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

        $file = UploadedFile::fake()->create('proof.jpg', 100, 'image/jpeg');

        $response = $this->post(route('booking.store'), [
            'slot_ids' => [$slot->id],
            'customer_name' => 'Budi Testing',
            'team_name' => 'Garuda Test FC',
            'whatsapp' => '08123456789',
            'payment_proof' => $file,
            'agree_terms' => '1',
        ]);

        $booking = Booking::first();

        $response->assertRedirect(route('booking.success', ['code' => $booking->booking_code]));
        
        $this->assertDatabaseHas('bookings', [
            'customer_name' => 'Budi Testing',
            'status' => 'Menunggu Verifikasi',
        ]);

        $this->assertEquals('booked', $slot->fresh()->status);
        Storage::disk('private')->assertExists($booking->payment_proof);
    }
}
