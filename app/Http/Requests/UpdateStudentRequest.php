<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Wajib import ini

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Izinkan Admin mengakses request ini
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Ambil data model siswa dari parameter route
        // Route Resource: /students/{student}
        $student = $this->route('student');

        return [
            'name' => ['required', 'string', 'max:255'],
            
            // Validasi NIS: Wajib Unik, tapi abaikan milik siswa ini sendiri
            'nis' => [
                'required', 
                'numeric', 
                Rule::unique('users', 'nis')->ignore($student)
            ],

            // Validasi Kelas: Wajib diisi & ID-nya harus ada di tabel classrooms
            'classroom_id' => ['required', 'exists:classrooms,id'],

            // Validasi Email: Boleh kosong (nullable), tapi kalau diisi harus unik
            'email' => [
                'nullable', 
                'email', 
                Rule::unique('users', 'email')->ignore($student)
            ],

            'phone' => ['nullable', 'string', 'max:20'],
            'gender'=> ['required', 'in:L,P'],
            
            // Password: Boleh kosong (berarti tidak ganti password)
            'password' => ['nullable', 'string', 'min:6'],
        ];
    }
}