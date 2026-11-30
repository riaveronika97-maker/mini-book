<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Slot;
use App\Models\TariffCategory;

class SlotTest extends TestCase
{
    use RefreshDatabase;

    public function test_slot_scopes_and_relationships()
    {
        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        // Slot tersedia pada tanggal tertentu
        $slot1 = Slot::create([
            'date' => '2026-12-01',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
        ]);

        // Slot status booked pada tanggal yang sama
        $slot2 = Slot::create([
            'date' => '2026-12-01',
            'start_time' => '09:00',
            'end_time' => '10:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'booked',
        ]);

        // Slot tersedia pada tanggal berbeda
        $slot3 = Slot::create([
            'date' => '2026-12-02',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
        ]);

        // Uji scopeForDate
        $slotsDec1 = Slot::forDate('2026-12-01')->get();
        $this->assertEquals(2, $slotsDec1->count());

        // Uji scopeAvailable
        $availableSlots = Slot::available()->get();
        $this->assertEquals(2, $availableSlots->count());
        $this->assertTrue($availableSlots->contains($slot1));
        $this->assertTrue($availableSlots->contains($slot3));
        $this->assertFalse($availableSlots->contains($slot2));

        // Uji kombinasi scopeForDate dan available
        $availableDec1 = Slot::forDate('2026-12-01')->available()->get();
        $this->assertEquals(1, $availableDec1->count());
        $this->assertTrue($availableDec1->contains($slot1));

        // Uji relasi ke TariffCategory
        $this->assertEquals($tariff->id, $slot1->tariffCategory->id);
    }
}
