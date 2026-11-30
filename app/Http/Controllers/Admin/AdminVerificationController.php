<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminVerificationController extends Controller
{
    /**
     * Display list of pending bookings for verification.
     */
    public function index(Request $request)
    {
        $bookings = Booking::with(['bookingSlots.slot.tariffCategory'])
            ->pending()
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('admin.verification.index', compact('bookings'));
    }

    /**
     * Approve a pending booking payment.
     */
    public function approve(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $booking = Booking::with('bookingSlots.slot')->lockForUpdate()->findOrFail($id);

            if ($booking->status !== 'Menunggu Verifikasi') {
                DB::rollBack();
                return back()->with('error', 'Pesanan ini tidak dalam status Menunggu Verifikasi.');
            }

            $oldStatus = $booking->status;
            $booking->update([
                'status' => 'Disetujui/Lunas',
                'admin_notes' => trim($booking->admin_notes . "\n[Disetujui oleh " . (auth()->user()->name ?? 'Admin') . " pada " . now()->format('d-m-Y H:i') . "]"),
            ]);

            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'from_status' => $oldStatus,
                'to_status' => 'Disetujui/Lunas',
                'notes' => 'Pembayaran diverifikasi dan disetujui oleh admin.',
            ]);

            DB::commit();

            return back()->with('success', 'Pesanan ' . $booking->booking_code . ' berhasil disetujui (Lunas).');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject a pending booking payment and release slots.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ], [
            'admin_notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::beginTransaction();
        try {
            $booking = Booking::with('bookingSlots.slot')->lockForUpdate()->findOrFail($id);

            if ($booking->status !== 'Menunggu Verifikasi') {
                DB::rollBack();
                return back()->with('error', 'Pesanan ini tidak dalam status Menunggu Verifikasi.');
            }

            $oldStatus = $booking->status;
            $reason = $request->input('admin_notes');

            $booking->update([
                'status' => 'Ditolak',
                'admin_notes' => trim($booking->admin_notes . "\n[Ditolak oleh " . (auth()->user()->name ?? 'Admin') . " pada " . now()->format('d-m-Y H:i') . "] Alasan: " . $reason),
            ]);

            // Release booked slots back to available
            foreach ($booking->bookingSlots as $bs) {
                if ($bs->slot) {
                    $bs->slot->update(['status' => 'available']);
                }
            }

            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'from_status' => $oldStatus,
                'to_status' => 'Ditolak',
                'notes' => 'Pembayaran ditolak oleh admin. Alasan: ' . $reason,
            ]);

            DB::commit();

            return back()->with('success', 'Pesanan ' . $booking->booking_code . ' telah ditolak dan slot dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
