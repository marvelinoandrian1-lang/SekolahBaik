@extends('layouts.app')

@php
    $isEditing = $item->exists;
    $pageTitle = $isEditing ? 'Ubah barang' : 'Tambah barang';
@endphp

@section('title', $pageTitle)

@section('content')
    <x-page-header :title="$pageTitle" subtitle="Lengkapi informasi inventaris barang.">
        <a class="btn btn-outline-secondary" href="{{ route('admin.items.index') }}">Kembali</a>
    </x-page-header>

    <section class="sb-crud-card">
        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $isEditing ? route('admin.items.update', $item) : route('admin.items.store') }}"
        >
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md-6">
                    <div class="sb-form-field">
                        <label class="form-label" for="room_id">Ruangan *</label>
                        <select
                            class="form-select @error('room_id') is-invalid @enderror"
                            id="room_id"
                            name="room_id"
                            required
                        >
                            <option value="">Pilih ruangan</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected((string) old('room_id', $item->room_id) === (string) $room->id)>
                                    {{ $room->building->name }} · {{ $room->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="sb-form-field">
                        <label class="form-label" for="category_id">Kategori *</label>
                        <select
                            class="form-select @error('category_id') is-invalid @enderror"
                            id="category_id"
                            name="category_id"
                            required
                        >
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-form-field
                        name="inventory_code"
                        label="Kode inventaris *"
                        :value="$item->inventory_code"
                        :required="true"
                        maxlength="50"
                    />
                </div>
                <div class="col-md-6">
                    <x-form-field
                        name="name"
                        label="Nama barang *"
                        :value="$item->name"
                        :required="true"
                        maxlength="100"
                    />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-form-field name="brand" label="Merk" :value="$item->brand" maxlength="100" />
                </div>
                <div class="col-md-6">
                    <x-form-field name="model" label="Model" :value="$item->model" maxlength="100" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-form-field
                        name="serial_number"
                        label="Nomor seri"
                        :value="$item->serial_number"
                        maxlength="100"
                    />
                </div>
                <div class="col-md-6">
                    <div class="sb-form-field">
                        <label class="form-label" for="condition">Kondisi *</label>
                        <select
                            class="form-select @error('condition') is-invalid @enderror"
                            id="condition"
                            name="condition"
                            required
                        >
                            <option value="">Pilih kondisi</option>
                            @foreach ($conditions as $condition)
                                <option value="{{ $condition->value }}" @selected(old('condition', $item->condition?->value) === $condition->value)>
                                    {{ $condition->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('condition')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <x-form-field
                        name="received_date"
                        label="Tanggal terima"
                        type="date"
                        :value="$item->received_date?->format('Y-m-d')"
                    />
                </div>
                <div class="col-md-6">
                    <x-form-field
                        name="purchase_price"
                        label="Harga(Rp)"
                        type="number"
                        :value="$item->purchase_price"
                        min="0"
                        max="9999999999999.99"
                        step="0.01"
                    />
                </div>
            </div>

            <div class="sb-form-field">
                <label class="form-label" for="specification">Spesifikasi</label>
                <textarea
                    class="form-control @error('specification') is-invalid @enderror"
                    id="specification"
                    name="specification"
                    rows="3"
                    @if ($errors->has('specification')) aria-invalid="true" aria-describedby="specification-error" @endif
                >{{ old('specification', $item->specification) }}</textarea>
                @error('specification')
                    <div class="invalid-feedback d-block" id="specification-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="sb-form-field">
                <label class="form-label" for="notes">Catatan</label>
                <textarea
                    class="form-control @error('notes') is-invalid @enderror"
                    id="notes"
                    name="notes"
                    rows="3"
                    @if ($errors->has('notes')) aria-invalid="true" aria-describedby="notes-error" @endif
                >{{ old('notes', $item->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback d-block" id="notes-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="sb-form-field">
                <label class="form-label" for="photo">Foto barang</label>
                @if ($photoUrl)
                    <div class="mb-3">
                        <img class="img-thumbnail" src="{{ $photoUrl }}" alt="Foto {{ $item->name }}" style="max-width: 180px; max-height: 140px;">
                        <div class="form-text">Foto saat ini akan diganti jika memilih foto baru.</div>
                    </div>
                @endif
                <input
                    class="form-control @error('photo') is-invalid @enderror"
                    id="photo"
                    name="photo"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    @if ($errors->has('photo')) aria-invalid="true" aria-describedby="photo-error" @endif
                >
                <div class="form-text">Opsional · JPG, PNG, atau WebP · Maksimal 2 MB.</div>
                @error('photo')
                    <div class="invalid-feedback d-block" id="photo-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn sb-button-primary" type="submit">Simpan barang</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.items.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
