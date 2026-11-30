<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Slot;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    /**
     * Download daily or monthly report as PDF.
     */
    public function downloadPdf(Request $request)
    {
        $type = $request->input('type', 'daily'); // daily or monthly

        if ($type === 'monthly') {
            $month = $request->input('month', Carbon::now()->format('Y-m'));
            if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
                $month = Carbon::now()->format('Y-m');
            }

            $startOfMonth = Carbon::parse($month . '-01')->startOfMonth();
            $endOfMonth = Carbon::parse($month . '-01')->endOfMonth();
            $startDateStr = $startOfMonth->toDateString();
            $endDateStr = $endOfMonth->toDateString();

            $monthSlots = Slot::whereBetween('date', [$startDateStr, $endDateStr])->get();
            $totalSlotsCount = $monthSlots->count();
            $rentedSlotsCount = $monthSlots->where('status', 'booked')->count();
            $utilizationRate = $totalSlotsCount > 0 ? round(($rentedSlotsCount / $totalSlotsCount) * 100, 1) : 0;

            $monthBookings = Booking::with(['bookingSlots.slot.tariffCategory'])
                ->whereHas('bookingSlots.slot', function ($q) use ($startDateStr, $endDateStr) {
                    $q->whereBetween('date', [$startDateStr, $endDateStr]);
                })
                ->get();

            $monthlyRevenue = $monthBookings->where('status', 'Disetujui/Lunas')->sum('total_amount');
            $rentedHours = 0;
            foreach ($monthBookings->where('status', 'Disetujui/Lunas') as $b) {
                foreach ($b->bookingSlots as $bs) {
                    if ($bs->slot && $bs->slot->date >= $startDateStr && $bs->slot->date <= $endDateStr) {
                        $rentedHours++;
                    }
                }
            }

            $pdf = Pdf::loadView('admin.reports.pdf-monthly', compact(
                'month',
                'monthlyRevenue',
                'rentedHours',
                'utilizationRate',
                'totalSlotsCount',
                'rentedSlotsCount',
                'monthBookings'
            ));

            return $pdf->download('laporan-bulanan-minibook-' . $month . '.pdf');

        } else {
            $date = $request->input('date', Carbon::today()->toDateString());
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $date = Carbon::today()->toDateString();
            }

            $parsedDate = Carbon::parse($date);
            $slots = Slot::with(['tariffCategory', 'bookings'])
                ->forDate($date)
                ->orderBy('start_time')
                ->get();

            $totalSlots = $slots->count();
            $occupiedSlots = $slots->where('status', 'booked')->count();
            $occupancyRate = $totalSlots > 0 ? round(($occupiedSlots / $totalSlots) * 100, 1) : 0;

            $dayBookings = Booking::with(['bookingSlots.slot.tariffCategory'])
                ->whereHas('bookingSlots.slot', function ($q) use ($date) {
                    $q->where('date', $date);
                })
                ->get();

            $dailyRevenue = $dayBookings->where('status', 'Disetujui/Lunas')->sum('total_amount');

            $pdf = Pdf::loadView('admin.reports.pdf-daily', compact(
                'date',
                'parsedDate',
                'slots',
                'totalSlots',
                'occupiedSlots',
                'occupancyRate',
                'dayBookings',
                'dailyRevenue'
            ));

            return $pdf->download('laporan-harian-minibook-' . $date . '.pdf');
        }
    }
}
