<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Carbon\Carbon;

class AdminReportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_daily_pdf_report()
    {
        $admin = User::create([
            'name' => 'Admin PDF',
            'email' => 'admin_pdf@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $today = Carbon::today()->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.reports.pdf', ['type' => 'daily', 'date' => $today]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_download_monthly_pdf_report()
    {
        $admin = User::create([
            'name' => 'Admin PDF2',
            'email' => 'admin_pdf2@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $currentMonth = Carbon::now()->format('Y-m');

        $response = $this->actingAs($admin)->get(route('admin.reports.pdf', ['type' => 'monthly', 'month' => $currentMonth]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }
}
