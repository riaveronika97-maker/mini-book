<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingPollingController extends Controller
{
    /**
     * Get pending verification count and recent status for polling.
     */
    public function pendingCount(Request $request): JsonResponse
    {
        $pendingCount = Booking::pending()->count();

        return response()->json([
            'success' => true,
            'pending_count' => $pendingCount,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Check booking status by code for customer polling.
     */
    public function checkStatus(Request $request, string $code): JsonResponse
    {
        $booking = Booking::where('booking_code', $code)->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'booking_code' => $booking->booking_code,
            'status' => $booking->status,
            'updated_at' => $booking->updated_at->toIso8601String(),
        ]);
    }
}
