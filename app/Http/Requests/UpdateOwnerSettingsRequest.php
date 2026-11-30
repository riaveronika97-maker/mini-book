<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOwnerSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isOwner();
    }

    public function rules(): array
    {
        return [
            'bank_name' => 'required|string|max:100',
            'bank_account' => 'required|string|max:50',
            'bank_holder' => 'required|string|max:150',
            'cancellation_penalty_percentage' => 'required|numeric|min:0|max:100',
            'hold_hours' => 'required|integer|min:1|max:168',
            'tariffs' => 'required|array',
            'tariffs.*.id' => 'required|exists:tariff_categories,id',
            'tariffs.*.regular_price' => 'required|numeric|min:0',
            'tariffs.*.student_price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'bank_account.required' => 'Nomor rekening wajib diisi.',
            'bank_holder.required' => 'Atas nama rekening wajib diisi.',
            'cancellation_penalty_percentage.required' => 'Persentase denda pembatalan wajib diisi.',
            'hold_hours.required' => 'Batas waktu hold pending wajib diisi.',
            'tariffs.required' => 'Data tarif wajib diisi.',
        ];
    }
}
