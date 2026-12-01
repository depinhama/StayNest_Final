<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVerifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->role === 'pemilik';
    }

    public function rules(): array
    {
        return [
            'verification_ktp_url' => ['required', 'image', 'mimes:jpg,jpeg,png'],
            'verification_certificate_url' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        ];
    }
}
