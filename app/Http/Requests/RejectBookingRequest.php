<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'admin_notes' => 'required|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'admin_notes.required' => 'Alasan penolakan wajib diisi.',
        ];
    }
}
