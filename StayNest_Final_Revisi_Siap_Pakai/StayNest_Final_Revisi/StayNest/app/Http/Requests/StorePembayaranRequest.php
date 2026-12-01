<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
use Illuminate\Foundation\Http\FormRequest;

class StorePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('create', Pembayaran::class);
    }

    public function rules(): array
    {
        return [
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'tanggal_bayar' => ['required', 'date'],
            'metode_pembayaran' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
