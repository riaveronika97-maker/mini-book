<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\BookingStatusHistory;
use App\Models\Setting;
use App\Http\Requests\CancelBookingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingCancellationController extends Controller
{
    /**
     * Cancel a booking with 50% penalty rule using FormRequest.
     */
    public function cancel(CancelBookingRequest $request, $code)
    {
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

            if ($oldStatus === 'Disetujui/Lunas') {
                $penaltyPercentage = (float) Setting::getVal('cancellation_penalty_percentage', 50);
                $penaltyAmount = $totalAmount * ($penaltyPercentage / 100);
                $refundAmount = $totalAmount - $penaltyAmount;
            }

            $booking->update([
                'status' => 'Batal',
                'admin_notes' => trim($booking->admin_notes . "\n[Dibatalkan Pemesan pada " . now()->format('d-m-Y H:i') . "] Alasan: " . $request->input('cancellation_reason') . " | Denda: Rp " . number_format($penaltyAmount, 0, ',', '.') . " | Refund: Rp " . number_format($refundAmount, 0, ',', '.')),
            ]);

            foreach ($booking->bookingSlots as $bs) {
                if ($bs->slot) {
                    $bs->slot->update(['status' => 'available']);
                }
            }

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
