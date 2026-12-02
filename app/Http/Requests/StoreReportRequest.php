<?php

namespace App\Http\Requests;

use App\Models\Item;
use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Report::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')],
            'item_id' => ['nullable', 'integer', Rule::exists('items', 'id')],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['room_id', 'item_id']) || ! $this->filled('item_id')) {
                    return;
                }

                $item = Item::query()->find($this->input('item_id'));

                if ($item !== null && (string) $item->room_id !== (string) $this->input('room_id')) {
                    $validator->errors()->add('item_id', 'Barang harus berada di ruangan yang sama dengan laporan.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul laporan wajib diisi.',
            'title.string' => 'Judul laporan harus berupa teks.',
            'title.max' => 'Judul laporan maksimal 150 karakter.',
            'description.required' => 'Deskripsi laporan wajib diisi.',
            'description.string' => 'Deskripsi laporan harus berupa teks.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori yang dipilih tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'room_id.required' => 'Ruangan wajib dipilih.',
            'room_id.integer' => 'Ruangan yang dipilih tidak valid.',
            'room_id.exists' => 'Ruangan yang dipilih tidak tersedia.',
            'item_id.integer' => 'Barang yang dipilih tidak valid.',
            'item_id.exists' => 'Barang yang dipilih tidak tersedia.',
            'photo.image' => 'Foto laporan harus berupa gambar.',
            'photo.mimes' => 'Foto laporan hanya boleh JPG, JPEG, PNG, atau WebP.',
            'photo.extensions' => 'Ekstensi foto hanya boleh JPG, JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul laporan',
            'description' => 'deskripsi laporan',
            'category_id' => 'kategori',
            'room_id' => 'ruangan',
            'item_id' => 'barang',
            'photo' => 'foto',
        ];
    }
}
