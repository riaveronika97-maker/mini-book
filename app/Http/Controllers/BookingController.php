<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\BookingStatusHistory;
use App\Models\Setting;
use App\Services\BookingCodeService;
use App\Http\Requests\StoreBookingRequest;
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

        foreach ($slots as $slot) {
            if ($slot->status !== 'available') {
                return redirect()->route('schedule.index', ['date' => $slot->date])
                    ->with('error', 'Salah satu slot yang dipilih sudah tidak tersedia.');
            }
        }

        $regularTotal = 0;
        $studentTotal = 0;
        foreach ($slots as $slot) {
            $cat = $slot->tariffCategory;
            $regularTotal += $cat ? $cat->regular_price : 0;
            $studentTotal += $cat ? $cat->student_price : ($cat->regular_price ?? 0);
        }

        $bankName = Setting::getVal('bank_name', 'BCA');
        $bankAccount = Setting::getVal('bank_account', '1234567890');
        $bankHolder = Setting::getVal('bank_holder', 'Minisoccer Ngabang');

        return view('booking.create', compact('slots', 'slotIds', 'regularTotal', 'studentTotal', 'bankName', 'bankAccount', 'bankHolder'));
    }

    /**
     * Store a newly created booking with atomic lock and private storage for payment proof.
     */
    public function store(StoreBookingRequest $request)
    {
        $slotIds = $request->input('slot_ids');
        $isStudent = $request->has('is_student') ? true : false;

        DB::beginTransaction();
        try {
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

            $totalAmount = 0;
            foreach ($slots as $slot) {
                $cat = $slot->tariffCategory;
                $totalAmount += $isStudent ? ($cat->student_price ?? $cat->regular_price) : $cat->regular_price;
            }

            $proofPath = null;
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $filename = 'proof_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                // Store securely in private disk
                $proofPath = $file->storeAs('payment_proofs', $filename, 'private');
            }

            $bookingCode = BookingCodeService::generate();
            $holdHours = (int) Setting::getVal('hold_hours', 24);
            $expiresAt = Carbon::now()->addHours($holdHours);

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

            foreach ($slots as $slot) {
                $priceSnapshot = $isStudent ? ($slot->tariffCategory->student_price ?? $slot->tariffCategory->regular_price) : $slot->tariffCategory->regular_price;
                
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
     * Display payment proof image stored in the private disk for a booking.
     */
    public function showPaymentProof(string $code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();

        if (empty($booking->payment_proof)) {
            abort(404, 'Bukti transfer tidak ada.');
        }

        $path = $booking->payment_proof;

        if (Storage::disk('private')->exists($path)) {
            return Storage::disk('private')->response($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response($path);
        }

        // Fallback: check storage/app root or create a dummy image if demo proof file is missing physically
        $privateFullPath = storage_path('app/private/' . $path);
        if (file_exists($privateFullPath)) {
            return response()->file($privateFullPath);
        }

        $publicFullPath = storage_path('app/public/' . $path);
        if (file_exists($publicFullPath)) {
            return response()->file($publicFullPath);
        }

        // If demo proof file, create a dummy 1x1 transparent PNG or placeholder dynamically so it never 404s
        if (str_contains($path, 'demo_')) {
            $dummyDir = storage_path('app/private/payment_proofs');
            if (!file_exists($dummyDir)) {
                mkdir($dummyDir, 0755, true);
            }
            $dummyPath = storage_path('app/private/' . $path);
            // 1x1 transparent PNG base64 decoded
            $transparentPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            file_put_contents($dummyPath, $transparentPng);
            return response()->file($dummyPath);
        }

        abort(404, 'File bukti transfer tidak ditemukan di storage.');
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