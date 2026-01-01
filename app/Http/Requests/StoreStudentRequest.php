<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'nis'  => 'required|numeric|unique:users,nis', // NIS Unik
            'classroom_id' => 'required|exists:classrooms,id', // Wajib ada di tabel classrooms
            'email'=> 'nullable|email|unique:users,email', // Email siswa opsional
            'phone'=> 'nullable|string|max:20', // WA Ortu
            'gender'=> 'required|in:L,P',
            'password' => 'nullable|string|min:6',
        ];
    }
}