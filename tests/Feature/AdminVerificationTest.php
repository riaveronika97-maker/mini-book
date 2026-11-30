<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Slot;
use App\Models\TariffCategory;
use App\Models\Booking;
use App\Models\BookingSlot;

class AdminVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_pending_booking()
    {
        $admin = User::create([
            'name' => 'Admin Verif',
            'email' => 'admin_verif@test.com',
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

        $slot = Slot::create([
            'date' => '2026-12-01',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-VERIF-APPR',
            'customer_name' => 'Verify Me',
            'team_name' => 'Verif FC',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 100000,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.verification.approve', $booking->id));

        $response->assertRedirect();
        $this->assertEquals('Disetujui/Lunas', $booking->fresh()->status);
    }

    public function test_admin_can_reject_pending_booking_and_release_slot()
    {
        $admin = User::create([
            'name' => 'Admin Verif',
            'email' => 'admin_verif2@test.com',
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

        $slot = Slot::create([
            'date' => '2026-12-01',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-VERIF-REJ',
            'customer_name' => 'Reject Me',
            'team_name' => 'Rej FC',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
        ]);

        BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 100000,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.verification.reject', $booking->id), [
            'admin_notes' => 'Bukti transfer buram dan tidak valid.',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Ditolak', $booking->fresh()->status);
        $this->assertEquals('available', $slot->fresh()->status);
    }
}
