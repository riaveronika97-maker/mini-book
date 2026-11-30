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

class AdminMonthlyDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_monthly_dashboard_report()
    {
        $admin = User::create([
            'name' => 'Admin Monthly Test',
            'email' => 'admin_monthly@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 150000,
            'student_price' => 120000,
        ]);

        $currentMonth = Carbon::now()->format('Y-m');
        $testDate = $currentMonth . '-15';

        $slot = Slot::create([
            'date' => $testDate,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-MONTHLY-TEST',
            'customer_name' => 'Monthly Test User',
            'team_name' => 'Month FC',
            'whatsapp' => '08123456789',
            'total_amount' => 150000,
            'status' => 'Disetujui/Lunas',
        ]);

        BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 150000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.monthly', ['month' => $currentMonth]));

        $response->assertStatus(200);
        $response->assertViewIs('admin.monthly');
        $response->assertSee('Dashboard Bulanan');
        $response->assertSee('Rp 150.000');
        $response->assertSee('Minggu');
    }
}
