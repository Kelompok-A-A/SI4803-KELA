<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class MorphogeneticPeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function startDate(): Carbon
    {
        return $this->filled('start_date')
            ? Carbon::parse($this->input('start_date'))->startOfDay()
            : now()->subDays(29)->startOfDay();
    }

    public function endDate(): Carbon
    {
        return $this->filled('end_date')
            ? Carbon::parse($this->input('end_date'))->endOfDay()
            : now()->endOfDay();
    }
}