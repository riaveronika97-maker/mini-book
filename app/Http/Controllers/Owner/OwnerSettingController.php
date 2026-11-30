<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\TariffCategory;
use App\Http\Requests\UpdateOwnerSettingsRequest;
use Illuminate\Support\Facades\DB;

class OwnerSettingController extends Controller
{
    /**
     * Display owner settings page.
     */
    public function index()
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
     * Update owner settings and tariffs using UpdateOwnerSettingsRequest.
     */
    public function update(UpdateOwnerSettingsRequest $request)
    {
        DB::beginTransaction();
        try {
            Setting::setVal('bank_name', $request->input('bank_name'));
            Setting::setVal('bank_account', $request->input('bank_account'));
            Setting::setVal('bank_holder', $request->input('bank_holder'));
            Setting::setVal('cancellation_penalty_percentage', $request->input('cancellation_penalty_percentage'));
            Setting::setVal('hold_hours', $request->input('hold_hours'));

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
