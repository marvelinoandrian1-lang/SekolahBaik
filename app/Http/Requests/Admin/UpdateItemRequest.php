<?php

namespace App\Http\Requests\Admin;

use App\Enums\ItemCondition;
use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $item = $this->route('item');

        return [
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'inventory_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('items', 'inventory_code')->ignore($item instanceof Item ? $item : null),
            ],
            'name' => ['required', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'specification' => ['nullable', 'string'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'received_date' => ['nullable', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'condition' => ['required', Rule::enum(ItemCondition::class)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'room_id.required' => 'Ruangan wajib dipilih.',
            'room_id.integer' => 'Ruangan yang dipilih tidak valid.',
            'room_id.exists' => 'Ruangan yang dipilih tidak tersedia.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori yang dipilih tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'inventory_code.required' => 'Kode inventaris wajib diisi.',
            'inventory_code.string' => 'Kode inventaris harus berupa teks.',
            'inventory_code.max' => 'Kode inventaris maksimal 50 karakter.',
            'inventory_code.unique' => 'Kode inventaris sudah digunakan.',
            'name.required' => 'Nama barang wajib diisi.',
            'name.string' => 'Nama barang harus berupa teks.',
            'name.max' => 'Nama barang maksimal 100 karakter.',
            'brand.string' => 'Merk harus berupa teks.',
            'brand.max' => 'Merk maksimal 100 karakter.',
            'model.string' => 'Model harus berupa teks.',
            'model.max' => 'Model maksimal 100 karakter.',
            'specification.string' => 'Spesifikasi harus berupa teks.',
            'serial_number.string' => 'Nomor seri harus berupa teks.',
            'serial_number.max' => 'Nomor seri maksimal 100 karakter.',
            'received_date.date' => 'Tanggal terima tidak valid.',
            'purchase_price.numeric' => 'Harga perolehan harus berupa angka.',
            'purchase_price.min' => 'Harga perolehan tidak boleh kurang dari 0.',
            'purchase_price.max' => 'Harga perolehan terlalu besar.',
            'condition.required' => 'Kondisi barang wajib dipilih.',
            'condition.enum' => 'Kondisi barang yang dipilih tidak valid.',
            'photo.image' => 'Foto barang harus berupa gambar.',
            'photo.mimes' => 'Foto barang hanya boleh JPG, JPEG, PNG, atau WebP.',
            'photo.extensions' => 'Ekstensi foto hanya boleh JPG, JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'notes.string' => 'Catatan harus berupa teks.',
        ];
    }

    public function attributes(): array
    {
        return [
            'room_id' => 'ruangan',
            'category_id' => 'kategori',
            'inventory_code' => 'kode inventaris',
            'name' => 'nama barang',
            'brand' => 'merk',
            'model' => 'model',
            'specification' => 'spesifikasi',
            'serial_number' => 'nomor seri',
            'received_date' => 'tanggal terima',
            'purchase_price' => 'harga perolehan',
            'condition' => 'kondisi',
            'photo' => 'foto',
            'notes' => 'catatan',
        ];
    }
}
