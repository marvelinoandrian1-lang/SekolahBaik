<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBuildingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama gedung wajib diisi.',
            'name.string' => 'Nama gedung harus berupa teks.',
            'name.max' => 'Nama gedung maksimal 100 karakter.',
            'description.string' => 'Deskripsi gedung harus berupa teks.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama gedung',
            'description' => 'deskripsi',
        ];
    }
}
