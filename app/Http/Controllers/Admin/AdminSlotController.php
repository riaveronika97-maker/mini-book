<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminSlotController extends Controller
{
    /**
     * Display slot maintenance management page.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = Carbon::today()->toDateString();
        }

        $slots = Slot::with(['tariffCategory', 'bookings'])
            ->forDate($date)
            ->orderBy('start_time')
            ->get();

        return view('admin.slots.index', compact('date', 'slots'));
    }

    /**
     * Toggle or update slot status (maintenance / available).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:available,maintenance',
        ], [
            'status.required' => 'Status slot wajib dipilih.',
            'status.in' => 'Status slot tidak valid.',
        ]);

        DB::beginTransaction();
        try {
            $slot = Slot::lockForUpdate()->findOrFail($id);

            if ($slot->status === 'booked') {
                DB::rollBack();
                return back()->with('error', 'Slot yang sudah terpesan (booked) tidak dapat diubah ke maintenance secara langsung.');
            }

            $newStatus = $request->input('status');
            $slot->update(['status' => $newStatus]);

            DB::commit();

            $statusText = $newStatus === 'maintenance' ? 'Maintenance (Ditutup)' : 'Tersedia (Dibuka)';
            return back()->with('success', 'Status slot jam ' . substr($slot->start_time, 0, 5) . ' tanggal ' . $slot->date . ' berhasil diubah menjadi ' . $statusText . '.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
