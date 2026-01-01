<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ubah false jadi true agar admin boleh akses
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'nip'  => 'required|numeric|unique:users,nip', // NIP Wajib Unik
            'email'=> 'required|email|unique:users,email',
            'phone'=> 'nullable|string|max:20',
            'gender'=> 'required|in:L,P',
            'password' => 'required|string|min:6', // Password awal
        ];
    }
}