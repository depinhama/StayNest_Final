<?php

namespace App\Http\Requests;

use App\Models\Pengeluaran;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StorePengeluaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('create', Pengeluaran::class);
    }

    public function rules(): array
    {
        return [
            'properti_id' => ['nullable', Rule::exists('properti', 'id')->where(fn ($query) => $query->where('owner_id', $this->user()->id))],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
