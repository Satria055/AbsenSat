<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:50|unique:classrooms,name', // Misal: XII RPL 1
            'level' => 'required|string|max:10', // Misal: 12
            'major' => 'nullable|string|max:50', // Misal: RPL
        ];
    }
}