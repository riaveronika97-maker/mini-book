<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Slot;
use App\Models\TariffCategory;
use Carbon\Carbon;

class ScheduleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_index_displays_slots_and_date_strip()
    {
        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $today = Carbon::today()->toDateString();

        Slot::create([
            'date' => $today,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
        ]);

        Slot::create([
            'date' => $today,
            'start_time' => '09:00',
            'end_time' => '10:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        $response = $this->get(route('schedule.index', ['date' => $today]));

        $response->assertStatus(200);
        $response->assertViewIs('schedule.index');
        $response->assertSee('08:00');
        $response->assertSee('09:00');
        $response->assertSee('Tersedia');
        $response->assertSee('Terisi');
        $response->assertSee('Siang');
    }
}
