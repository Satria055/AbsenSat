<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ambil ID dari route dengan cara yang lebih aman
        // Bisa berupa Object Model atau String ID tergantung binding
        $academicYear = $this->route('admin.academic_year');
        $id = $academicYear instanceof \App\Models\AcademicYear ? $academicYear->id : $academicYear;

        return [
            // GABUNGKAN rules dalam satu key 'name'
            'name' => [
                'required', 
                'string',
                'max:20',
                // Validasi Unik dengan pengecualian ID saat ini
                Rule::unique('academic_years')->where(function ($query) {
                    return $query->where('semester', $this->semester);
                })->ignore($id) 
            ],
            'semester' => 'required|in:odd,even',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ];
    }
}