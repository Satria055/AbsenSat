<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'classroom_id'    => 'required|exists:classrooms,id',
            'subject_id'      => 'required|exists:subjects,id',
            'user_id'         => 'required|exists:users,id',
            'study_period_id' => 'required|exists:study_periods,id',
            
            // Validasi Enum Hari
            'day_of_week'     => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'description'     => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'study_period_id.required' => 'Jam Pembelajaran wajib dipilih.',
            'user_id.required'         => 'Guru wajib dipilih.',
        ];
    }
}