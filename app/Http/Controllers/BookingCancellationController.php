<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\BookingStatusHistory;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingCancellationController extends Controller
{
    /**
     * Cancel a booking with 50% penalty rule for approved bookings or free for pending.
     */
    public function cancel(Request $request, $code)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
            'agree_penalty' => 'required|accepted',
        ], [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
            'agree_penalty.required' => 'Anda harus menyetujui ketentuan denda pembatalan.',
            'agree_penalty.accepted' => 'Anda harus menyetujui ketentuan denda pembatalan.',
        ]);

        DB::beginTransaction();
        try {
            $booking = Booking::with('bookingSlots.slot')
                ->where('booking_code', $code)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                DB::rollBack();
                return back()->with('error', 'Data pemesanan tidak ditemukan.');
            }

            if (in_array($booking->status, ['Batal', 'Ditolak'])) {
                DB::rollBack();
                return back()->with('error', 'Pesanan ini sudah dibatalkan atau ditolak sebelumnya.');
            }

            $oldStatus = $booking->status;
            $totalAmount = (float) $booking->total_amount;
            $penaltyAmount = 0;
            $refundAmount = $totalAmount;

            // Business rule: approved bookings incur 50% penalty and 50% refund note
            if ($oldStatus === 'Disetujui/Lunas') {
                $penaltyPercentage = (float) Setting::getVal('cancellation_penalty_percentage', 50);
                $penaltyAmount = $totalAmount * ($penaltyPercentage / 100);
                $refundAmount = $totalAmount - $penaltyAmount;
            }

            // Update booking status to Batal
            $booking->update([
                'status' => 'Batal',
                'admin_notes' => trim($booking->admin_notes . "\n[Dibatalkan Pemesan pada " . now()->format('d-m-Y H:i') . "] Alasan: " . $request->input('cancellation_reason') . " | Denda: Rp " . number_format($penaltyAmount, 0, ',', '.') . " | Refund: Rp " . number_format($refundAmount, 0, ',', '.')),
            ]);

            // Release booked slots back to available status
            foreach ($booking->bookingSlots as $bs) {
                if ($bs->slot) {
                    $bs->slot->update(['status' => 'available']);
                }
            }

            // Record status history
            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'user_id' => null,
                'from_status' => $oldStatus,
                'to_status' => 'Batal',
                'notes' => 'Pembatalan oleh pemesan. Alasan: ' . $request->input('cancellation_reason') . '. Denda: Rp ' . number_format($penaltyAmount, 0, ',', '.') . ', Refund: Rp ' . number_format($refundAmount, 0, ',', '.'),
            ]);

            DB::commit();

            return redirect()->route('booking.success', ['code' => $booking->booking_code])
                ->with('success', 'Pesanan berhasil dibatalkan. ' . ($oldStatus === 'Disetujui/Lunas' ? 'Denda pembatalan 50% (Rp ' . number_format($penaltyAmount, 0, ',', '.') . '), sisa refund Rp ' . number_format($refundAmount, 0, ',', '.') . ' dicatat untuk pengembalian manual.' : ''));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membatalkan pesanan: ' . $e->getMessage());
        }
    }
}
