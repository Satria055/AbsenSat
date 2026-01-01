<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 
                'string',
                'max:20',
                // Cek duplikat kombinasi Nama + Semester
                Rule::unique('academic_years')->where(function ($query) {
                    return $query->where('semester', $this->semester);
                })
            ],
            'semester' => 'required|in:odd,even',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ];
    }
}