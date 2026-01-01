<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ambil ID saat ini untuk pengecualian unique
        $classroomId = $this->route('classroom')->id ?? $this->route('classroom');

        return [
            'name'  => [
                'required', 
                'string', 
                'max:50', 
                Rule::unique('classrooms', 'name')->ignore($classroomId)
            ],
            'level' => 'required|string|max:10',
            'major' => 'nullable|string|max:50',
            'teacher_id'   => 'nullable|exists:users,id', // Validasi Wali Kelas (harus ada di tabel users)
            'president_id' => 'nullable|exists:users,id', // Validasi Ketua Kelas
        ];
    }
}