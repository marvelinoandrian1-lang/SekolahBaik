<?php

namespace App\Http\Requests\Admin;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRayonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $teacherRoleId = Role::query()->where('name', 'Guru')->value('id');

        return [
            'name' => ['required', 'string', 'max:100'],
            'pembimbing_user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role_id', $teacherRoleId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama rayon wajib diisi.',
            'name.string' => 'Nama rayon harus berupa teks.',
            'name.max' => 'Nama rayon maksimal 100 karakter.',
            'pembimbing_user_id.required' => 'Guru pembimbing wajib dipilih.',
            'pembimbing_user_id.integer' => 'Guru pembimbing yang dipilih tidak valid.',
            'pembimbing_user_id.exists' => 'Pembimbing harus merupakan akun ber-role Guru.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama rayon',
            'pembimbing_user_id' => 'guru pembimbing',
        ];
    }
}
