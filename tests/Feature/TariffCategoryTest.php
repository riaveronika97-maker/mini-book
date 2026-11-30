<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\TariffCategory;
use Illuminate\Support\Facades\DB;

class TariffCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_tariff_category_creation_and_casts()
    {
        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $this->assertDatabaseHas('tariff_categories', ['slug' => 'siang']);
        $this->assertEquals('100000.00', $tariff->regular_price);
        $this->assertEquals('80000.00', $tariff->student_price);
    }

    public function test_tariff_category_slots_relationship()
    {
        $tariff = TariffCategory::create([
            'name' => 'Malam',
            'slug' => 'malam',
            'start_time' => '18:00',
            'end_time' => '23:00',
            'regular_price' => 200000,
            'student_price' => 160000,
        ]);

        $slotId = DB::table('slots')->insertGetId([
            'date' => '2026-12-01',
            'start_time' => '18:00',
            'end_time' => '19:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertEquals(1, $tariff->slots()->count());
        $this->assertEquals($slotId, $tariff->slots->first()->id);
    }
}
