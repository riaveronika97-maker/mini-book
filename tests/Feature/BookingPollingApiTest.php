<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Booking;

class BookingPollingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_poll_pending_count()
    {
        $admin = User::create([
            'name' => 'Admin Polling',
            'email' => 'admin_polling@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        Booking::create([
            'booking_code' => 'MB-POLL-1',
            'customer_name' => 'Poll User',
            'team_name' => 'Poll FC',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        $response = $this->actingAs($admin)->getJson(route('api.booking.pending-count'));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'pending_count' => 1,
        ]);
    }

    public function test_customer_can_poll_booking_status()
    {
        $booking = Booking::create([
            'booking_code' => 'MB-POLL-2',
            'customer_name' => 'Poll User 2',
            'team_name' => 'Poll FC 2',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Disetujui/Lunas',
        ]);

        $response = $this->getJson(route('api.booking.status', ['code' => 'MB-POLL-2']));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'booking_code' => 'MB-POLL-2',
            'status' => 'Disetujui/Lunas',
        ]);
    }
}
