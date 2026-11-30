<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\BookingStatusHistory;
use App\Models\Slot;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingService
{
    protected PricingService $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    /**
     * Create a new booking securely with concurrency locking.
     *
     * @param array $data
     * @param array $slotIds
     * @return Booking
     * @throws \Exception
     */
    public function createBooking(array $data, array $slotIds): Booking
    {
        return DB::transaction(function () use ($data, $slotIds) {
            $slots = Slot::with('tariffCategory')
                ->whereIn('id', $slotIds)
                ->lockForUpdate()
                ->get();

            if ($slots->count() !== count($slotIds)) {
                throw new \Exception('Beberapa slot yang dipilih tidak valid.');
            }

            foreach ($slots as $slot) {
                if ($slot->status !== 'available') {
                    throw new \Exception('Slot jam ' . substr($slot->start_time, 0, 5) . ' pada tanggal ' . $slot->date . ' sudah dipesan.');
                }
            }

            $isStudent = isset($data['is_student']) && $data['is_student'];
            
            $totalAmount = $this->pricingService->calculateTotal($slots, $isStudent);

            $bookingCode = BookingCodeService::generate();
            $holdHours = (int) Setting::getVal('hold_hours', 24);
            $expiresAt = Carbon::now()->addHours($holdHours);

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'customer_name' => $data['customer_name'],
                'team_name' => $data['team_name'],
                'whatsapp' => $data['whatsapp'],
                'is_student' => $isStudent,
                'total_amount' => $totalAmount,
                'status' => 'Menunggu Verifikasi',
                'payment_proof' => $data['payment_proof'] ?? null,
                'expires_at' => $expiresAt,
            ]);

            foreach ($slots as $slot) {
                $priceSnapshot = $this->pricingService->getSlotPrice($slot, $isStudent);

                BookingSlot::create([
                    'booking_id' => $booking->id,
                    'slot_id' => $slot->id,
                    'price_snapshot' => $priceSnapshot,
                ]);

                $slot->update(['status' => 'booked']);
            }

            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'user_id' => null,
                'from_status' => null,
                'to_status' => 'Menunggu Verifikasi',
                'notes' => 'Pemesanan dibuat melalui BookingService.',
            ]);

            return $booking;
        });
    }

    /**
     * Cancel a booking with penalty calculation.
     *
     * @param Booking $booking
     * @param string $reason
     * @return Booking
     */
    public function cancelBooking(Booking $booking, string $reason): Booking
    {
        return DB::transaction(function () use ($booking, $reason) {
            $booking = Booking::with('bookingSlots.slot')->lockForUpdate()->findOrFail($booking->id);

            if (in_array($booking->status, ['Batal', 'Ditolak'])) {
                return $booking;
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
                'admin_notes' => trim($booking->admin_notes . "\n[Dibatalkan pada " . now()->format('d-m-Y H:i') . "] Alasan: " . $reason . " | Denda: Rp " . number_format($penaltyAmount, 0, ',', '.') . " | Refund: Rp " . number_format($refundAmount, 0, ',', '.')),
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
                'notes' => 'Pembatalan via BookingService. Alasan: ' . $reason,
            ]);

            return $booking;
        });
    }
}
