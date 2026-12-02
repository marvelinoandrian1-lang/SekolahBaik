<?php

namespace App\Http\Requests;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');

        return $report instanceof Report
            && ($this->user()?->can('updateStatus', $report) ?? false);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ReportStatus::class)],
            'note' => ['nullable', 'required_if:status,ditolak', 'string'],
            'bukti_selesai' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status laporan wajib dipilih.',
            'status.enum' => 'Status laporan yang dipilih tidak valid.',
            'note.string' => 'Catatan tindak lanjut harus berupa teks.',
            'note.required_if' => 'Catatan wajib diisi saat laporan ditolak.',
            'bukti_selesai.image' => 'Foto bukti selesai harus berupa gambar.',
            'bukti_selesai.mimes' => 'Foto bukti selesai hanya boleh JPG, JPEG, PNG, atau WebP.',
            'bukti_selesai.extensions' => 'Ekstensi foto hanya boleh JPG, JPEG, PNG, atau WebP.',
            'bukti_selesai.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'status laporan',
            'note' => 'catatan tindak lanjut',
            'bukti_selesai' => 'foto bukti selesai',
        ];
    }
}
