<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Slot;
use App\Models\TariffCategory;
use App\Models\Booking;

class DoubleBookingPreventionTest extends TestCase
{
    use RefreshDatabase;

    public function test_concurrent_booking_attempts_prevent_double_booking()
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
            'date' => '2026-12-10',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
        ]);

        $file = UploadedFile::fake()->create('proof.jpg', 100, 'image/jpeg');

        // First booking request succeeds
        $response1 = $this->post(route('booking.store'), [
            'slot_ids' => [$slot->id],
            'customer_name' => 'User Pertama',
            'team_name' => 'Team A',
            'whatsapp' => '08111111111',
            'payment_proof' => $file,
            'agree_terms' => '1',
        ]);

        $response1->assertRedirect();
        $this->assertEquals('booked', $slot->fresh()->status);

        // Second booking request for the same slot should fail because slot is already booked
        $response2 = $this->post(route('booking.store'), [
            'slot_ids' => [$slot->id],
            'customer_name' => 'User Kedua',
            'team_name' => 'Team B',
            'whatsapp' => '08222222222',
            'payment_proof' => $file,
            'agree_terms' => '1',
        ]);

        $response2->assertSessionHas('error');
        $this->assertEquals(1, Booking::count()); // Only one booking created
    }
}
