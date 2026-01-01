<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ambil ID Mapel yang sedang diedit
        $subjectId = $this->route('subject')->id ?? $this->route('subject');

        return [
            'name' => 'required|string|max:255',
            'code' => [
                'required', 
                'string', 
                'max:20', 
                Rule::unique('subjects', 'code')->ignore($subjectId) // Abaikan ID sendiri
            ],
            'description' => 'nullable|string',
        ];
    }
}