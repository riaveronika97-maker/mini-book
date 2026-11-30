<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'slot_ids' => 'required|array|min:1',
            'slot_ids.*' => 'exists:slots,id',
            'customer_name' => 'required|string|max:255',
            'team_name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:30',
            'is_student' => 'nullable|boolean',
            'payment_proof' => 'required|image|mimes:jpeg,jpg,png|max:5120', // max 5 MB and specific image formats
            'agree_terms' => 'required|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'slot_ids.required' => 'Pilih minimal satu slot lapangan.',
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'team_name.required' => 'Nama tim/komunitas wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'payment_proof.required' => 'Bukti transfer wajib diunggah.',
            'payment_proof.image' => 'Bukti transfer harus berupa file gambar (JPG/PNG).',
            'payment_proof.mimes' => 'Format bukti transfer harus JPG, JPEG, atau PNG.',
            'payment_proof.max' => 'Ukuran bukti transfer maksimal 5 MB.',
            'agree_terms.required' => 'Anda harus menyetujui ketentuan pembatalan.',
            'agree_terms.accepted' => 'Anda harus menyetujui ketentuan pembatalan.',
        ];
    }
}
