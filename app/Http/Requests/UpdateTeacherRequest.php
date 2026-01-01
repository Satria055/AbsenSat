<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Wajib import ini

class UpdateTeacherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Izinkan Admin
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Ambil objek 'teacher' dari route parameter
        // Route: /teachers/{teacher}
        $teacher = $this->route('teacher');

        return [
            'name' => ['required', 'string', 'max:255'],
            
            // Validasi NIP: Wajib Unik, KECUALI milik guru yang sedang diedit ini
            'nip' => [
                'required', 
                'numeric', 
                Rule::unique('users', 'nip')->ignore($teacher) 
            ],

            // Validasi Email: Wajib Unik, KECUALI milik guru ini
            'email' => [
                'required', 
                'email', 
                Rule::unique('users', 'email')->ignore($teacher)
            ],

            'phone' => ['nullable', 'string', 'max:20'],
            'gender'=> ['required', 'in:L,P'],
            
            // Password: Boleh kosong (nullable). 
            // Kalau kosong berarti tidak ganti password.
            'password' => ['nullable', 'string', 'min:6'],
        ];
    }
}