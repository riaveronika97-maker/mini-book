<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Booking;

class BookingPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_owner_can_view_bookings()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = User::factory()->create(['role' => 'customer']);

        $booking = Booking::create([
            'booking_code' => 'MB-20261130-0001',
            'customer_name' => 'Faris',
            'whatsapp' => '081234567800',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        $this->assertTrue($admin->can('view', $booking));
        $this->assertTrue($owner->can('view', $booking));
        $this->assertFalse($customer->can('view', $booking));
    }

    public function test_only_owner_can_delete_booking()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = User::factory()->create(['role' => 'customer']);

        $booking = Booking::create([
            'booking_code' => 'MB-20261130-0002',
            'customer_name' => 'Siti',
            'whatsapp' => '081234567801',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        $this->assertFalse($admin->can('delete', $booking));
        $this->assertTrue($owner->can('delete', $booking));
        $this->assertFalse($customer->can('delete', $booking));
    }
}
