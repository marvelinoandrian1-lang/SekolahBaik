@extends('layouts.app')

@php
    $isEditing = $rayon->exists;
    $pageTitle = $isEditing ? 'Ubah rayon' : 'Tambah rayon';
@endphp

@section('title', $pageTitle)

@section('content')
    <x-page-header :title="$pageTitle" subtitle="Tentukan nama rayon dan guru pembimbing.">
        <a class="btn btn-outline-secondary" href="{{ route('admin.rayons.index') }}">Kembali</a>
    </x-page-header>

    <section class="sb-crud-card">
        <form method="POST" action="{{ $isEditing ? route('admin.rayons.update', $rayon) : route('admin.rayons.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <x-form-field
                name="name"
                label="Nama rayon *"
                :value="$rayon->name"
                :required="true"
                maxlength="100"
            />

            <div class="sb-form-field">
                <label class="form-label" for="pembimbing_user_id">Guru pembimbing *</label>
                <select
                    class="form-select @error('pembimbing_user_id') is-invalid @enderror"
                    id="pembimbing_user_id"
                    name="pembimbing_user_id"
                    required
                    @if ($errors->has('pembimbing_user_id')) aria-invalid="true" aria-describedby="pembimbing_user_id-error" @endif
                >
                    <option value="">Pilih guru pembimbing</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) old('pembimbing_user_id', $rayon->pembimbing_user_id) === (string) $teacher->id)>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
                @error('pembimbing_user_id')
                    <div class="invalid-feedback d-block" id="pembimbing_user_id-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn sb-button-primary" type="submit">Simpan rayon</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.rayons.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
