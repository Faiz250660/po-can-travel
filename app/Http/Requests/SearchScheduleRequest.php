<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'origin'      => ['required', 'string', 'max:100'],
            'destination' => ['required', 'string', 'max:100', 'different:origin'],
            'date'        => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'destination.different'  => 'Kota tujuan harus berbeda dengan kota asal.',
            'date.after_or_equal'    => 'Tanggal keberangkatan tidak boleh di masa lalu.',
        ];
    }
}
