<?php

namespace App\Http\Requests;

use App\Models\PengajuanSewa;
use Illuminate\Foundation\Http\FormRequest;

class StorePengajuanSewaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('create', PengajuanSewa::class);
    }

    public function rules(): array
    {
        return [
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
