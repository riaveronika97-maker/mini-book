<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Slot;
use Carbon\Carbon;

class ReportService
{
    /**
     * Get daily report metrics.
     *
     * @param string $date
     * @return array
     */
    public function getDailyReport(string $date): array
    {
        $slots = Slot::with(['tariffCategory', 'bookings'])
            ->forDate($date)
            ->get();

        $totalSlots = $slots->count();
        $occupiedSlots = $slots->where('status', 'booked')->count();
        $maintenanceSlots = $slots->where('status', 'maintenance')->count();
        $occupancyRate = $totalSlots > 0 ? round(($occupiedSlots / $totalSlots) * 100, 1) : 0;

        $dayBookings = Booking::with(['bookingSlots.slot.tariffCategory'])
            ->whereHas('bookingSlots.slot', function ($q) use ($date) {
                $q->where('date', $date);
            })
            ->get();

        $dailyRevenue = $dayBookings->where('status', 'Disetujui/Lunas')->sum('total_amount');

        return [
            'date' => $date,
            'total_slots' => $totalSlots,
            'occupied_slots' => $occupiedSlots,
            'maintenance_slots' => $maintenanceSlots,
            'occupancy_rate' => $occupancyRate,
            'daily_revenue' => $dailyRevenue,
            'bookings' => $dayBookings,
        ];
    }

    /**
     * Get monthly report metrics.
     *
     * @param string $month (YYYY-MM)
     * @return array
     */
    public function getMonthlyReport(string $month): array
    {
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

        return [
            'month' => $month,
            'monthly_revenue' => $monthlyRevenue,
            'rented_hours' => $rentedHours,
            'utilization_rate' => $utilizationRate,
            'total_slots_count' => $totalSlotsCount,
            'rented_slots_count' => $rentedSlotsCount,
            'bookings' => $monthBookings,
        ];
    }
}
