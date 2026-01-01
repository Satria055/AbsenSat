<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudyPeriodRequest extends FormRequest
{
    /**
     * Izinkan user melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi input.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            'start_time' => 'required|date_format:H:i',
            // Jam selesai harus lebih besar dari jam mulai
            'end_time' => 'required|date_format:H:i|after:start_time', 
            'is_break' => 'nullable', // Handle checkbox
        ];
    }
}