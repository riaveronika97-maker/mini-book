<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPaymentProofController extends Controller
{
    /**
     * Securely stream payment proof image for authenticated admin/owner.
     */
    public function show(Request $request, $id): StreamedResponse
    {
        $booking = Booking::findOrFail($id);

        if (!$booking->payment_proof) {
            abort(404, 'Bukti transfer tidak ditemukan.');
        }

        $path = $booking->payment_proof;

        // Check both local and public disks
        if (Storage::disk('private')->exists($path)) {
            return Storage::disk('private')->response($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response($path);
        }

        $privateFullPath = storage_path('app/private/' . $path);
        if (file_exists($privateFullPath)) {
            return response()->file($privateFullPath);
        }

        $publicFullPath = storage_path('app/public/' . $path);
        if (file_exists($publicFullPath)) {
            return response()->file($publicFullPath);
        }

        // If demo proof file, create a dummy 1x1 transparent PNG dynamically so it never 404s
        if (str_contains($path, 'demo_')) {
            $dummyDir = storage_path('app/private/payment_proofs');
            if (!file_exists($dummyDir)) {
                mkdir($dummyDir, 0755, true);
            }
            $dummyPath = storage_path('app/private/' . $path);
            $transparentPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            file_put_contents($dummyPath, $transparentPng);
            return Storage::disk('private')->response($path);
        }

        abort(404, 'File bukti transfer tidak ditemukan pada storage.');
    }
}
