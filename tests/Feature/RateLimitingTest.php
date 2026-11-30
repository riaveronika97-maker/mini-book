<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Slot;
use App\Models\TariffCategory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_endpoint_has_rate_limiting()
    {
        Storage::fake('public');

        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $slot = Slot::create([
            'date' => '2026-12-05',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
        ]);

        $file = UploadedFile::fake()->create('proof.jpg', 100);

        // Exceed 10 requests per minute limit
        for ($i = 0; $i < 11; $i++) {
            $response = $this->post(route('booking.store'), [
                'slot_ids' => [$slot->id],
                'customer_name' => 'Rate Limit Test',
                'team_name' => 'Limit FC',
                'whatsapp' => '08123456789',
                'payment_proof' => $file,
                'agree_terms' => 1,
            ]);
        }

        $response->assertStatus(429); // Too Many Requests
    }
}
