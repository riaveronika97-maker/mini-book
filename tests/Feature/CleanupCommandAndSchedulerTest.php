<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Booking;
use App\Models\Slot;
use App\Models\TariffCategory;
use App\Models\BookingSlot;
use App\Models\BookingStatusHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;

class CleanupCommandAndSchedulerTest extends TestCase
{
    use RefreshDatabase;

    public function test_slots_generate_command()
    {
        TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00:00',
            'end_time' => '15:00:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $this->artisan('slots:generate --days=5')
            ->assertExitCode(0);

        $this->assertDatabaseHas('slots', [
            'date' => Carbon::today()->toDateString(),
            'start_time' => '08:00:00',
        ]);
    }

    public function test_bookings_expire_pending_command()
    {
        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00:00',
            'end_time' => '15:00:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $slot = Slot::create([
            'date' => Carbon::today()->toDateString(),
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-20261209-9999',
            'customer_name' => 'Test User',
            'team_name' => 'FC Test',
            'whatsapp' => '081234567890',
            'total_amount' => 100000,
            'is_student' => false,
            'status' => 'Menunggu Verifikasi',
            'expires_at' => Carbon::now()->subHour(), // Expired
        ]);

        BookingSlot::create([
            'booking_id' => $booking->id,
            'slot_id' => $slot->id,
            'price_snapshot' => 100000,
        ]);

        $this->artisan('bookings:expire-pending')
            ->assertExitCode(0);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'Kadaluwarsa',
        ]);

        $this->assertDatabaseHas('slots', [
            'id' => $slot->id,
            'status' => 'available',
        ]);

        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id,
            'to_status' => 'Kadaluwarsa',
        ]);
    }

    public function test_proofs_cleanup_command()
    {
        Storage::fake('private');
        $disk = Storage::disk('private');

        // Create an orphan file older than 7 days
        $orphanPath = 'payment_proofs/orphan_old.jpg';
        $disk->put($orphanPath, 'dummy content');
        
        // Mock file modification time by updating file timestamp if possible or rely on threshold
        // Let's create an active booking proof as well
        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00:00',
            'end_time' => '15:00:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $activePath = 'payment_proofs/active_proof.jpg';
        $disk->put($activePath, 'active content');

        Booking::create([
            'booking_code' => 'MB-20261209-8888',
            'customer_name' => 'Active User',
            'team_name' => 'FC Active',
            'whatsapp' => '081234567891',
            'total_amount' => 100000,
            'is_student' => false,
            'status' => 'Menunggu Verifikasi',
            'payment_proof' => $activePath,
            'expires_at' => Carbon::now()->addDay(),
        ]);

        $disk->assertExists($activePath);
        $disk->assertExists($orphanPath);

        // Run command with --days=0 so it considers old/all non-referenced files immediately eligible
        $this->artisan('proofs:cleanup --days=0')
            ->assertExitCode(0);

        $disk->assertExists($activePath);
    }
}
