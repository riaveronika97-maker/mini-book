<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Slot;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Display the daily admin dashboard report.
     */
    public function daily(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = Carbon::today()->toDateString();
        }

        $parsedDate = Carbon::parse($date);

        // Fetch all slots for this date with booking relations
        $slots = Slot::with(['tariffCategory', 'bookings'])
            ->forDate($date)
            ->orderBy('start_time')
            ->get();

        $totalSlots = $slots->count();
        $occupiedSlots = $slots->where('status', 'booked')->count();
        $maintenanceSlots = $slots->where('status', 'maintenance')->count();
        $occupancyRate = $totalSlots > 0 ? round(($occupiedSlots / $totalSlots) * 100, 1) : 0;

        // Fetch bookings associated with slots on this date (approved/paid revenue)
        $dayBookings = Booking::with(['bookingSlots.slot.tariffCategory'])
            ->whereHas('bookingSlots.slot', function ($q) use ($date) {
                $q->where('date', $date);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Daily revenue (only approved/paid bookings)
        $dailyRevenue = $dayBookings->where('status', 'Disetujui/Lunas')->sum('total_amount');

        // Pending verifications count across system
        $pendingVerifications = Booking::pending()->count();

        // Revenue by category (Siang, Sore, Malam) for approved bookings on this date
        $categoryRevenue = [
            'Siang' => 0,
            'Sore' => 0,
            'Malam' => 0,
        ];

        foreach ($dayBookings->where('status', 'Disetujui/Lunas') as $b) {
            foreach ($b->bookingSlots as $bs) {
                if ($bs->slot && $bs->slot->date === $date) {
                    $catName = $bs->slot->tariffCategory->name ?? 'Reguler';
                    if (isset($categoryRevenue[$catName])) {
                        $categoryRevenue[$catName] += (float) $bs->price_snapshot;
                    } else {
                        $categoryRevenue[$catName] = (float) $bs->price_snapshot;
                    }
                }
            }
        }

        return view('admin.daily', compact(
            'date',
            'parsedDate',
            'slots',
            'totalSlots',
            'occupiedSlots',
            'maintenanceSlots',
            'occupancyRate',
            'dayBookings',
            'dailyRevenue',
            'pendingVerifications',
            'categoryRevenue'
        ));
    }
}
