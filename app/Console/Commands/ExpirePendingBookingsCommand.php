<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Slot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExpirePendingBookingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:expire-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire pending bookings that have passed the 24-hour verification limit and release their slots.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Checking for expired pending bookings...');

        $expiredBookings = Booking::where('status', 'Menunggu Verifikasi')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', Carbon::now())
            ->with('bookingSlots.slot')
            ->get();

        if ($expiredBookings->isEmpty()) {
            $this->info('No expired pending bookings found.');
            return Command::SUCCESS;
        }

        $count = 0;

        foreach ($expiredBookings as $booking) {
            DB::transaction(function () use ($booking) {
                // Update booking status to Kadaluwarsa / Dibatalkan Otomatis
                $oldStatus = $booking->status;
                $booking->status = 'Kadaluwarsa';
                $booking->save();

                // Release slots back to available if they were booked by this booking
                foreach ($booking->bookingSlots as $bookingSlot) {
                    $slot = $bookingSlot->slot;
                    if ($slot && $slot->status === 'booked') {
                        $slot->status = 'available';
                        $slot->save();
                    }
                }

                // Record status history
                BookingStatusHistory::create([
                    'booking_id' => $booking->id,
                    'user_id' => null, // System automated
                    'from_status' => $oldStatus,
                    'to_status' => 'Kadaluwarsa',
                    'notes' => 'Otomatis kedaluwarsa oleh sistem setelah melewati batas waktu verifikasi 24 jam.',
                ]);
            });

            $count++;
            $this->line("Expired booking: {$booking->booking_code}");
        }

        $this->info("Successfully expired {$count} pending booking(s) and released their slots.");

        return Command::SUCCESS;
    }
}
