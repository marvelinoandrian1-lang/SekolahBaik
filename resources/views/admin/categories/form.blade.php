@extends('layouts.app')

@php
    $isEditing = $category->exists;
    $pageTitle = $isEditing ? 'Ubah kategori' : 'Tambah kategori';
@endphp

@section('title', $pageTitle)

@section('content')
    <x-page-header :title="$pageTitle" subtitle="Isi informasi kategori fasilitas.">
        <a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Kembali</a>
    </x-page-header>

    <section class="sb-crud-card">
        <form method="POST" action="{{ $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <x-form-field
                name="name"
                label="Nama kategori *"
                :value="$category->name"
                :required="true"
                maxlength="100"
            />

            <div class="sb-form-field">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    id="description"
                    name="description"
                    rows="4"
                    @if ($errors->has('description')) aria-invalid="true" aria-describedby="description-error" @endif
                >{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block" id="description-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn sb-button-primary" type="submit">Simpan kategori</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
