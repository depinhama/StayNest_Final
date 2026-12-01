<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isPemilik();
    }

    public function rules(): array
    {
        return [
            'nama_aplikasi' => ['required', 'string', 'max:255'],
            'whatsapp_kontak' => ['nullable', 'string', 'max:20'],
            'alamat_kontak' => ['nullable', 'string', 'max:500'],
            'biaya_admin_default' => ['nullable', 'numeric', 'min:0'],
            'deposit_default' => ['nullable', 'numeric', 'min:0'],
            'nama_bank' => ['nullable', 'string', 'max:100'],
            'nomor_rekening' => ['nullable', 'string', 'max:100'],
            'nama_pemilik_rekening' => ['nullable', 'string', 'max:150'],
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
