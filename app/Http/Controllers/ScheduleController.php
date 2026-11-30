<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use App\Models\TariffCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Display the schedule page with slots for the selected date.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        
        // Validate date format YYYY-MM-DD
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = Carbon::today()->toDateString();
        }

        $parsedDate = Carbon::parse($date);

        // Generate date strip for 5 days (today + 4 days ahead)
        $dateStrip = [];
        for ($i = 0; $i < 5; $i++) {
            $d = Carbon::today()->addDays($i);
            $dateStrip[] = [
                'date' => $d->toDateString(),
                'formatted' => $d->translatedFormat('D, d M Y'),
                'day_name' => $d->translatedFormat('l'),
                'day_short' => $d->translatedFormat('D'),
                'day_number' => $d->format('d'),
                'month_short' => $d->translatedFormat('M'),
                'is_today' => $d->isToday(),
            ];
        }

        // Fetch slots for the requested date, ordered by start_time
        $slots = Slot::with('tariffCategory')
            ->forDate($date)
            ->orderBy('start_time')
            ->get();

        // Fetch tariff categories for price reference panel
        $tariffCategories = TariffCategory::all();

        return view('schedule.index', compact('date', 'parsedDate', 'dateStrip', 'slots', 'tariffCategories'));
    }
}
