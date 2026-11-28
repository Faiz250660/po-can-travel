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
            'passengers'                     => ['required', 'array', 'min:1', 'max:5'],
            'passengers.*.name'              => ['required', 'string', 'min:3', 'max:100'],
            'passengers.*.id_number'         => ['required', 'digits:16'],
            'passengers.*.seat_number'       => ['required', 'integer', 'min:1', 'distinct'],
        ];
    }

    public function messages(): array
    {
        return [
            'passengers.*.id_number.digits'    => 'NIK harus terdiri dari 16 digit angka.',
            'passengers.*.seat_number.distinct' => 'Nomor kursi tidak boleh sama antar penumpang.',
            'passengers.*.name.required'        => 'Nama penumpang wajib diisi.',
            'passengers.*.seat_number.required' => 'Kursi wajib dipilih.',
        ];
    }
}
