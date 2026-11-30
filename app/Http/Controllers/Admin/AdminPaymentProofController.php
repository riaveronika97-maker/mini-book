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

        abort(404, 'File bukti transfer tidak ditemukan pada storage.');
    }
}
