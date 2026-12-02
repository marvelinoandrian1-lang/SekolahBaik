<?php

namespace App\Http\Requests\Admin;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $teacherRoleId = Role::query()->where('name', 'Guru')->value('id');

        return [
            'building_id' => ['required', 'integer', Rule::exists('buildings', 'id')],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'assignment_method' => ['required', Rule::in(['rayon', 'guru'])],
            'rayon_id' => ['nullable', 'integer', Rule::exists('rayons', 'id')],
            'pj_user_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role_id', $teacherRoleId)],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $hasRayon = $this->filled('rayon_id');
                $hasDirectTeacher = $this->filled('pj_user_id');

                if ($hasRayon === $hasDirectTeacher) {
                    $validator->errors()->add('assignment_method', 'Pilih tepat satu: rayon atau guru langsung.');

                    return;
                }

                if (($this->input('assignment_method') === 'rayon') !== $hasRayon) {
                    $validator->errors()->add('assignment_method', 'Pilihan penanggung jawab tidak sesuai dengan data yang dipilih.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'building_id.required' => 'Gedung wajib dipilih.',
            'building_id.integer' => 'Gedung yang dipilih tidak valid.',
            'building_id.exists' => 'Gedung yang dipilih tidak tersedia.',
            'name.required' => 'Nama ruangan wajib diisi.',
            'name.string' => 'Nama ruangan harus berupa teks.',
            'name.max' => 'Nama ruangan maksimal 100 karakter.',
            'description.string' => 'Deskripsi ruangan harus berupa teks.',
            'assignment_method.required' => 'Pilih cara menentukan penanggung jawab.',
            'assignment_method.in' => 'Cara menentukan penanggung jawab tidak valid.',
            'rayon_id.integer' => 'Rayon yang dipilih tidak valid.',
            'rayon_id.exists' => 'Rayon yang dipilih tidak tersedia.',
            'pj_user_id.integer' => 'Guru PJ yang dipilih tidak valid.',
            'pj_user_id.exists' => 'PJ ruangan harus merupakan akun ber-role Guru.',
        ];
    }

    public function attributes(): array
    {
        return [
            'building_id' => 'gedung',
            'name' => 'nama ruangan',
            'description' => 'deskripsi',
            'assignment_method' => 'penanggung jawab',
            'rayon_id' => 'rayon',
            'pj_user_id' => 'guru PJ',
        ];
    }
}
