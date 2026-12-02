<?php

namespace App\Http\Requests;

use App\Models\Report;
use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');

        return $report instanceof Report
            && ($this->user()?->can('assign', $report) ?? false);
    }

    public function rules(): array
    {
        $petugasRoleId = Role::query()->where('name', 'Petugas Sarpras')->value('id');

        return [
            'assigned_to_user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role_id', $petugasRoleId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'assigned_to_user_id.required' => 'Petugas Sarpras wajib dipilih.',
            'assigned_to_user_id.integer' => 'Petugas yang dipilih tidak valid.',
            'assigned_to_user_id.exists' => 'Akun yang dipilih harus ber-role Petugas Sarpras.',
        ];
    }

    public function attributes(): array
    {
        return [
            'assigned_to_user_id' => 'petugas',
        ];
    }
}
