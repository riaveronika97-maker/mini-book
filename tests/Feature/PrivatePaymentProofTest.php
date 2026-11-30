<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PrivatePaymentProofTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_private_payment_proof()
    {
        Storage::fake('private');
        $file = UploadedFile::fake()->create('secret_proof.jpg', 100);
        $path = $file->storeAs('payment_proofs', 'secret_proof.jpg', 'private');

        $booking = Booking::create([
            'booking_code' => 'MB-PROOF-1',
            'customer_name' => 'Proof User',
            'team_name' => 'Proof FC',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
            'payment_proof' => $path,
        ]);

        $response = $this->get(route('admin.booking.proof', ['id' => $booking->id]));
        $response->assertStatus(302); // Redirect to login
    }

    public function test_admin_can_access_private_payment_proof()
    {
        Storage::fake('private');
        $file = UploadedFile::fake()->create('secret_proof.jpg', 100);
        $path = $file->storeAs('payment_proofs', 'secret_proof.jpg', 'private');

        $admin = User::create([
            'name' => 'Admin Proof',
            'email' => 'admin_proof@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $booking = Booking::create([
            'booking_code' => 'MB-PROOF-2',
            'customer_name' => 'Proof User 2',
            'team_name' => 'Proof FC 2',
            'whatsapp' => '08123456789',
            'total_amount' => 100000,
            'status' => 'Menunggu Verifikasi',
            'payment_proof' => $path,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.booking.proof', ['id' => $booking->id]));
        $response->assertStatus(200);
    }
}
