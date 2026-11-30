<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cancellation_reason' => 'required|string|max:500',
            'agree_penalty' => 'required|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
            'agree_penalty.required' => 'Anda harus menyetujui ketentuan denda pembatalan.',
            'agree_penalty.accepted' => 'Anda harus menyetujui ketentuan denda pembatalan.',
        ];
    }
}
