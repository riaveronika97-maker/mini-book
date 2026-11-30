<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\TariffCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerSettingController extends Controller
{
    /**
     * Display owner settings page (tariffs, bank account, penalties, hold hours).
     */
    public function index(Request $request)
    {
        $tariffs = TariffCategory::all();

        $bankName = Setting::getVal('bank_name', 'BCA');
        $bankAccount = Setting::getVal('bank_account', '1234567890');
        $bankHolder = Setting::getVal('bank_holder', 'Minisoccer Ngabang');
        $cancellationPenalty = Setting::getVal('cancellation_penalty_percentage', 50);
        $holdHours = Setting::getVal('hold_hours', 24);

        return view('owner.settings.index', compact(
            'tariffs',
            'bankName',
            'bankAccount',
            'bankHolder',
            'cancellationPenalty',
            'holdHours'
        ));
    }

    /**
     * Update owner settings and tariffs.
     */
    public function update(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:100',
            'bank_account' => 'required|string|max:50',
            'bank_holder' => 'required|string|max:150',
            'cancellation_penalty_percentage' => 'required|numeric|min:0|max:100',
            'hold_hours' => 'required|integer|min:1|max:168',
            'tariffs' => 'required|array',
            'tariffs.*.id' => 'required|exists:tariff_categories,id',
            'tariffs.*.regular_price' => 'required|numeric|min:0',
            'tariffs.*.student_price' => 'required|numeric|min:0',
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'bank_account.required' => 'Nomor rekening wajib diisi.',
            'bank_holder.required' => 'Atas nama rekening wajib diisi.',
            'cancellation_penalty_percentage.required' => 'Persentase denda pembatalan wajib diisi.',
            'hold_hours.required' => 'Batas waktu hold pending wajib diisi.',
            'tariffs.required' => 'Data tarif wajib diisi.',
        ]);

        DB::beginTransaction();
        try {
            // Update general settings
            Setting::setVal('bank_name', $request->input('bank_name'));
            Setting::setVal('bank_account', $request->input('bank_account'));
            Setting::setVal('bank_holder', $request->input('bank_holder'));
            Setting::setVal('cancellation_penalty_percentage', $request->input('cancellation_penalty_percentage'));
            Setting::setVal('hold_hours', $request->input('hold_hours'));

            // Update tariffs
            foreach ($request->input('tariffs') as $tariffData) {
                $tariff = TariffCategory::findOrFail($tariffData['id']);
                $tariff->update([
                    'regular_price' => $tariffData['regular_price'],
                    'student_price' => $tariffData['student_price'],
                ]);
            }

            DB::commit();

            return redirect()->route('owner.settings.index')
                ->with('success', 'Pengaturan aplikasi dan tarif berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
