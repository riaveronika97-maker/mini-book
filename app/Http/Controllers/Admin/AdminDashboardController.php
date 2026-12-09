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

        // Ensure category keys match tariff categories seeded
        $tariffCategories = \App\Models\TariffCategory::all();
        foreach ($tariffCategories as $cat) {
            $categoryRevenue[$cat->name] = 0;
        }

        foreach ($slots as $slot) {
            if ($slot->status === 'booked' && $slot->tariffCategory) {
                // Find approved booking for this slot
                foreach ($slot->bookings as $b) {
                    if ($b->status === 'Disetujui/Lunas') {
                        $catName = $slot->tariffCategory->name;
                        // Find the price snapshot for this specific slot in booking
                        $bsRecord = $b->bookingSlots->where('slot_id', $slot->id)->first();
                        $amount = $bsRecord ? (float) $bsRecord->price_snapshot : (float) $b->total_amount;
                        if (!isset($categoryRevenue[$catName])) {
                            $categoryRevenue[$catName] = 0;
                        }
                        $categoryRevenue[$catName] += $amount;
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

    /**
     * Display the monthly admin dashboard report.
     */
    public function monthly(Request $request)
    {
        $month = $request->input('month', Carbon::now()->format('Y-m'));

        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = Carbon::now()->format('Y-m');
        }

        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth();
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth();

        $startDateStr = $startOfMonth->toDateString();
        $endDateStr = $endOfMonth->toDateString();

        // Total slots in this month
        $monthSlots = Slot::whereBetween('date', [$startDateStr, $endDateStr])->get();
        $totalSlotsCount = $monthSlots->count();
        $rentedSlotsCount = $monthSlots->where('status', 'booked')->count();
        $utilizationRate = $totalSlotsCount > 0 ? round(($rentedSlotsCount / $totalSlotsCount) * 100, 1) : 0;

        // Bookings in this month via slots
        $monthBookings = Booking::with(['bookingSlots.slot.tariffCategory'])
            ->whereHas('bookingSlots.slot', function ($q) use ($startDateStr, $endDateStr) {
                $q->whereBetween('date', [$startDateStr, $endDateStr]);
            })
            ->get();

        // Monthly revenue (approved/paid)
        $monthlyRevenue = $monthBookings->where('status', 'Disetujui/Lunas')->sum('total_amount');
        $rentedHours = 0;

        foreach ($monthBookings->where('status', 'Disetujui/Lunas') as $b) {
            foreach ($b->bookingSlots as $bs) {
                if ($bs->slot && $bs->slot->date >= $startDateStr && $bs->slot->date <= $endDateStr) {
                    $rentedHours++;
                }
            }
        }

        // Weekly breakdown (Week 1, 2, 3, 4, 5)
        $weeklyBreakdown = [];
        $current = $startOfMonth->copy();
        $weekNum = 1;

        while ($current <= $endOfMonth) {
            $weekStart = $current->copy()->startOfWeek(Carbon::MONDAY);
            if ($weekStart < $startOfMonth) {
                $weekStart = $startOfMonth->copy();
            }
            $weekEnd = $current->copy()->endOfWeek(Carbon::SUNDAY);
            if ($weekEnd > $endOfMonth) {
                $weekEnd = $endOfMonth->copy();
            }

            $wStartStr = $weekStart->toDateString();
            $wEndStr = $weekEnd->toDateString();

            // Calculate revenue and hours for this week
            $weekRev = 0;
            $weekHours = 0;

            foreach ($monthBookings->where('status', 'Disetujui/Lunas') as $b) {
                foreach ($b->bookingSlots as $bs) {
                    if ($bs->slot && $bs->slot->date >= $wStartStr && $bs->slot->date <= $wEndStr) {
                        $weekRev += (float) $bs->price_snapshot;
                        $weekHours++;
                    }
                }
            }

            $weeklyBreakdown[] = [
                'week' => 'Minggu ' . $weekNum,
                'period' => $weekStart->format('d M') . ' - ' . $weekEnd->format('d M Y'),
                'revenue' => $weekRev,
                'hours' => $weekHours,
            ];

            $weekNum++;
            $current->addWeek();
            if ($current > $endOfMonth && $weekStart->isSameDay($endOfMonth)) {
                break;
            }
            // Prevent infinite loop if week boundary doesn't advance
            if ($weekStart->gte($endOfMonth)) {
                break;
            }
        }

        $pendingVerifications = Booking::pending()->count();

        return view('admin.monthly', compact(
            'month',
            'startOfMonth',
            'monthlyRevenue',
            'rentedHours',
            'utilizationRate',
            'totalSlotsCount',
            'rentedSlotsCount',
            'weeklyBreakdown',
            'pendingVerifications'
        ));
    }
}
