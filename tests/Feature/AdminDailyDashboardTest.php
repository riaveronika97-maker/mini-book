<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Slot;
use App\Models\TariffCategory;
use App\Models\Booking;
use App\Models\BookingSlot;
use Carbon\Carbon;

class AdminDailyDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_daily_dashboard_report()
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $today = Carbon::today()->toDateString();

        $slot = Slot::create([
            'date' => $today,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-' . str_replace('-', '', $today) . '-DAILY',
            'customer_name' => 'Admin Daily Test',
            'team_name' => 'Team Daily',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Disetujui/Lunas',
        ]);

        BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 100000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.daily', ['date' => $today]));

        $response->assertStatus(200);
        $response->assertViewIs('admin.daily');
        $response->assertSee('Dashboard Harian');
        $response->assertSee('Rp 100.000');
        $response->assertSee('Admin Daily Test');
    }
}
