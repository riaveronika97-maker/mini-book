<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Slot;
use App\Models\TariffCategory;

class AdminSlotMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_toggle_slot_maintenance_status()
    {
        $admin = User::create([
            'name' => 'Admin Slot',
            'email' => 'admin_slot@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $slot = Slot::create([
            'date' => '2026-12-01',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'tariff_category_id' => $tariff->id,
            'status' => 'available',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.slots.update', $slot->id), [
            'status' => 'maintenance',
        ]);

        $response->assertRedirect();
        $this->assertEquals('maintenance', $slot->fresh()->status);

        // Toggle back to available
        $response2 = $this->actingAs($admin)->post(route('admin.slots.update', $slot->id), [
            'status' => 'available',
        ]);

        $response2->assertRedirect();
        $this->assertEquals('available', $slot->fresh()->status);
    }
}
