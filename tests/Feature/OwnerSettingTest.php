<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\TariffCategory;
use App\Models\Setting;

class OwnerSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_and_update_settings_and_tariffs()
    {
        $owner = User::create([
            'name' => 'Owner Test',
            'email' => 'owner_setting@test.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);

        $tariff = TariffCategory::create([
            'name' => 'Siang',
            'slug' => 'siang',
            'start_time' => '08:00',
            'end_time' => '15:00',
            'regular_price' => 100000,
            'student_price' => 80000,
        ]);

        $response = $this->actingAs($owner)->get(route('owner.settings.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Sistem');

        $responseUpdate = $this->actingAs($owner)->post(route('owner.settings.update'), [
            'bank_name' => 'Mandiri',
            'bank_account' => '987654321',
            'bank_holder' => 'Minisoccer Owner',
            'cancellation_penalty_percentage' => 60,
            'hold_hours' => 12,
            'tariffs' => [
                [
                    'id' => $tariff->id,
                    'regular_price' => 120000,
                    'student_price' => 95000,
                ],
            ],
        ]);

        $responseUpdate->assertRedirect(route('owner.settings.index'));
        $this->assertEquals('Mandiri', Setting::getVal('bank_name'));
        $this->assertEquals('60', Setting::getVal('cancellation_penalty_percentage'));
        $this->assertEquals(120000, $tariff->fresh()->regular_price);
    }

    public function test_admin_cannot_access_owner_settings()
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_unauthorized@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('owner.settings.index'));
        $response->assertStatus(403);
    }
}
