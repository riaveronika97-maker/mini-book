<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\BookingStatusHistory;
use App\Models\Setting;
use App\Services\BookingCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Show the booking form for selected slots and date.
     */
    public function create(Request $request)
    {
        $slotIds = $request->input('slots', []);
        if (is_string($slotIds)) {
            $slotIds = explode(',', $slotIds);
        }
        $slotIds = array_filter(array_map('intval', $slotIds));

        if (empty($slotIds)) {
            return redirect()->route('schedule.index')
                ->with('error', 'Silakan pilih minimal satu slot yang tersedia terlebih dahulu.');
        }

        $slots = Slot::with('tariffCategory')->whereIn('id', $slotIds)->get();

        // Ensure all slots are available
        foreach ($slots as $slot) {
            if ($slot->status !== 'available') {
                return redirect()->route('schedule.index', ['date' => $slot->date])
                    ->with('error', 'Salah satu slot yang dipilih sudah tidak tersedia.');
            }
        }

        // Calculate pricing
        $regularTotal = 0;
        $studentTotal = 0;
        foreach ($slots as $slot) {
            $cat = $slot->tariffCategory;
            $regularTotal += $cat ? $cat->regular_price : 0;
            $studentTotal += $cat ? $cat->student_price : ($cat->regular_price ?? 0);
        }

        // Bank account settings
        $bankName = Setting::getVal('bank_name', 'BCA');
        $bankAccount = Setting::getVal('bank_account', '1234567890');
        $bankHolder = Setting::getVal('bank_holder', 'Minisoccer Ngabang');

        return view('booking.create', compact('slots', 'slotIds', 'regularTotal', 'studentTotal', 'bankName', 'bankAccount', 'bankHolder'));
    }

    /**
     * Store a newly created booking with atomic lock and validations.
     */
    public function store(Request $request)
    {
        $request->validate([
            'slot_ids' => 'required|array|min:1',
            'slot_ids.*' => 'exists:slots,id',
            'customer_name' => 'required|string|max:255',
            'team_name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:30',
            'is_student' => 'nullable|boolean',
            'payment_proof' => 'required|image|mimes:jpeg,jpg,png|max:5120', // max 5MB
            'agree_terms' => 'required|accepted',
        ], [
            'slot_ids.required' => 'Pilih minimal satu slot lapangan.',
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'team_name.required' => 'Nama tim/komunitas wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'payment_proof.required' => 'Bukti transfer wajib diunggah.',
            'payment_proof.image' => 'Bukti transfer harus berupa file gambar (JPG/PNG).',
            'payment_proof.max' => 'Ukuran bukti transfer maksimal 5 MB.',
            'agree_terms.required' => 'Anda harus menyetujui ketentuan pembatalan.',
            'agree_terms.accepted' => 'Anda harus menyetujui ketentuan pembatalan.',
        ]);

        $slotIds = $request->input('slot_ids');
        $isStudent = $request->has('is_student') ? true : false;

        DB::beginTransaction();
        try {
            // Pessimistic locking to prevent double booking atomically
            $slots = Slot::with('tariffCategory')
                ->whereIn('id', $slotIds)
                ->lockForUpdate()
                ->get();

            if ($slots->count() !== count($slotIds)) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Beberapa slot yang dipilih tidak valid.');
            }

            foreach ($slots as $slot) {
                if ($slot->status !== 'available') {
                    DB::rollBack();
                    return back()->withInput()->with('error', 'Slot jam ' . substr($slot->start_time, 0, 5) . ' pada tanggal ' . $slot->date . ' sudah dipesan oleh pengguna lain.');
                }
            }

            // Calculate total price
            $totalAmount = 0;
            foreach ($slots as $slot) {
                $cat = $slot->tariffCategory;
                $totalAmount += $isStudent ? ($cat->student_price ?? $cat->regular_price) : $cat->regular_price;
            }

            // Upload payment proof
            $proofPath = null;
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $filename = 'proof_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $proofPath = $file->storeAs('payment_proofs', $filename, 'public');
            }

            $bookingCode = BookingCodeService::generate();
            $holdHours = (int) Setting::getVal('hold_hours', 24);
            $expiresAt = Carbon::now()->addHours($holdHours);

            // Create booking
            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'customer_name' => $request->input('customer_name'),
                'team_name' => $request->input('team_name'),
                'whatsapp' => $request->input('whatsapp'),
                'is_student' => $isStudent,
                'total_amount' => $totalAmount,
                'status' => 'Menunggu Verifikasi',
                'payment_proof' => $proofPath,
                'expires_at' => $expiresAt,
            ]);

            // Attach slots and update status to booked
            foreach ($slots as $slot) {
                $priceSnapshot = $isStudent ? ($slot->tariffCategory->student_price ?? $slot->tariffCategory->regular_price) : $slot->tariffCategory->regular_price;
                
                BookingSlot::create([
                    'booking_id' => $booking->id,
                    'slot_id' => $slot->id,
                    'price_snapshot' => $priceSnapshot,
                ]);

                $slot->update(['status' => 'booked']);
            }

            // Record status history
            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'user_id' => null, // guest booking
                'from_status' => null,
                'to_status' => 'Menunggu Verifikasi',
                'notes' => 'Pemesanan dibuat oleh tamu, menunggu verifikasi bukti transfer.',
            ]);

            DB::commit();

            return redirect()->route('booking.success', ['code' => $booking->booking_code])
                ->with('success', 'Pemesanan berhasil dikirim dan sedang menunggu verifikasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Show booking success page.
     */
    public function success(Request $request)
    {
        $code = $request->input('code');
        $booking = null;

        if ($code) {
            $booking = Booking::with(['bookingSlots.slot.tariffCategory', 'statusHistories'])
                ->where('booking_code', $code)
                ->first();
        }

        return view('booking.success', compact('booking', 'code'));
    }

    /**
     * Lookup booking by code or WhatsApp number.
     */
    public function lookup(Request $request)
    {
        $keyword = trim($request->input('keyword', ''));
        $bookings = collect();

        if (!empty($keyword)) {
            $bookings = Booking::with(['bookingSlots.slot.tariffCategory', 'statusHistories'])
                ->where('booking_code', 'LIKE', "%{$keyword}%")
                ->orWhere('whatsapp', 'LIKE', "%{$keyword}%")
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('booking.lookup', compact('bookings', 'keyword'));
    }
}
