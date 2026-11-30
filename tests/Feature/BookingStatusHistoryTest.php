<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Booking;
use App\Models\User;
use App\Models\BookingStatusHistory;

class BookingStatusHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_status_history_relationships()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $booking = Booking::create([
            'booking_code' => 'MB-20261130-7777',
            'customer_name' => 'Dewi',
            'whatsapp' => '081234567888',
            'total_amount' => 150000,
            'status' => 'Disetujui/Lunas',
        ]);

        $history = BookingStatusHistory::create([
            'booking_id' => $booking->id,
            'user_id' => $admin->id,
            'from_status' => 'Menunggu Verifikasi',
            'to_status' => 'Disetujui/Lunas',
            'notes' => 'Pembayaran diverifikasi melalui mutasi bank.',
        ]);

        $this->assertEquals($booking->id, $history->booking->id);
        $this->assertEquals($admin->id, $history->user->id);
        $this->assertEquals('Menunggu Verifikasi', $history->from_status);
        $this->assertEquals('Disetujui/Lunas', $history->to_status);
    }
}
