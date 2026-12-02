@extends('layouts.app')

@php
    $isEditing = $user->exists;
    $pageTitle = $isEditing ? 'Ubah akun' : 'Tambah akun';
@endphp

@section('title', $pageTitle)

@section('content')
    <x-page-header :title="$pageTitle" subtitle="Akun hanya dapat dibuat dan dikelola oleh Admin.">
        <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Kembali</a>
    </x-page-header>

    <section class="sb-crud-card">
        <form method="POST" action="{{ $isEditing ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <x-form-field
                name="name"
                label="Nama *"
                :value="$user->name"
                :required="true"
                maxlength="100"
                autocomplete="name"
            />
            <x-form-field
                name="email"
                label="Email *"
                type="email"
                :value="$user->email"
                :required="true"
                maxlength="255"
                autocomplete="email"
            />

            <div class="sb-form-field">
                <label class="form-label" for="role_id">Peran *</label>
                <select
                    class="form-select @error('role_id') is-invalid @enderror"
                    id="role_id"
                    name="role_id"
                    required
                    @if ($errors->has('role_id')) aria-invalid="true" aria-describedby="role_id-error" @endif
                >
                    <option value="">Pilih peran</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id) === (string) $role->id)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <div class="invalid-feedback d-block" id="role_id-error">{{ $message }}</div>
                @enderror
            </div>

            <x-form-field
                name="password"
                label="{{ $isEditing ? 'Kata sandi baru' : 'Kata sandi *' }}"
                type="password"
                :required="! $isEditing"
                minlength="8"
                autocomplete="new-password"
            />
            <p class="form-text mt-n2 mb-3" id="password-help">
                {{ $isEditing ? 'Kosongkan jika tidak ingin mengganti kata sandi.' : 'Minimal 8 karakter.' }}
            </p>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn sb-button-primary" type="submit">Simpan akun</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
