<?php

namespace App\Http\Requests;

use App\Models\BookingSurvey;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('create', BookingSurvey::class);
    }

    public function rules(): array
    {
        return [
            'scheduled_at' => ['required', 'date', 'after_or_equal:today'],
        ];
    }
}
