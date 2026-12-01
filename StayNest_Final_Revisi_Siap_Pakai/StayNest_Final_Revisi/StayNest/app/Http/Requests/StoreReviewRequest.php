<?php

namespace App\Http\Requests;

use App\Models\PengajuanSewa;
use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $unit = $this->route('unit');

        if (! $user || ! $unit instanceof Unit) {
            return false;
        }

        return $user->can('create', [\App\Models\Review::class, $unit]);
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:2000'],
            'pengajuan_sewa_id' => ['required', 'integer', 'exists:pengajuan_sewa,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $user = $this->user();
            $unit = $this->route('unit');
            $pengajuanSewaId = $this->input('pengajuan_sewa_id');

            if (! $user || ! $unit || ! $pengajuanSewaId) {
                return;
            }

            $eligible = PengajuanSewa::where('id', $pengajuanSewaId)
                ->where('penyewa_id', $user->id)
                ->where('unit_id', $unit->id)
                ->where('status', 'selesai')
                ->exists();

            if (! $eligible) {
                $validator->errors()->add(
                    'pengajuan_sewa_id',
                    'Anda hanya bisa memberi ulasan untuk unit yang pengajuan sewanya sudah selesai.'
                );
            }
        });
    }
}
