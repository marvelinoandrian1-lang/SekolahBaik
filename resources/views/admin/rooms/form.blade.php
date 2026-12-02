@extends('layouts.app')

@php
    $isEditing = $room->exists;
    $pageTitle = $isEditing ? 'Ubah ruangan' : 'Tambah ruangan';
    $assignmentMethod = old('assignment_method', $room->pj_user_id !== null ? 'guru' : 'rayon');
    $directTeacherSelected = $assignmentMethod === 'guru';
@endphp

@section('title', $pageTitle)

@section('content')
    <x-page-header :title="$pageTitle" subtitle="Isi lokasi dan penanggung jawab ruangan.">
        <a class="btn btn-outline-secondary" href="{{ route('admin.rooms.index') }}">Kembali</a>
    </x-page-header>

    <section class="sb-crud-card">
        <form method="POST" action="{{ $isEditing ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="sb-form-field">
                <label class="form-label" for="building_id">Gedung *</label>
                <select
                    class="form-select @error('building_id') is-invalid @enderror"
                    id="building_id"
                    name="building_id"
                    required
                    @if ($errors->has('building_id')) aria-invalid="true" aria-describedby="building_id-error" @endif
                >
                    <option value="">Pilih gedung</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}" @selected((string) old('building_id', $room->building_id) === (string) $building->id)>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
                @error('building_id')
                    <div class="invalid-feedback d-block" id="building_id-error">{{ $message }}</div>
                @enderror
            </div>

            <x-form-field
                name="name"
                label="Nama ruangan *"
                :value="$room->name"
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
                >{{ old('description', $room->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block" id="description-error">{{ $message }}</div>
                @enderror
            </div>

            <fieldset class="sb-form-field" data-room-assignment>
                <legend class="form-label">Dipegang oleh *</legend>
                <div class="d-flex flex-wrap gap-3 mb-2">
                    <label class="form-check-label d-flex align-items-center gap-2">
                        <input
                            class="form-check-input m-0"
                            type="radio"
                            name="assignment_method"
                            value="rayon"
                            @checked($assignmentMethod === 'rayon')
                            data-room-assignment-choice
                        >
                        Rayon
                    </label>
                    <label class="form-check-label d-flex align-items-center gap-2">
                        <input
                            class="form-check-input m-0"
                            type="radio"
                            name="assignment_method"
                            value="guru"
                            @checked($directTeacherSelected)
                            data-room-assignment-choice
                        >
                        Guru langsung
                    </label>
                </div>
                @error('assignment_method')
                    <div class="text-danger small mb-2" id="assignment_method-error">{{ $message }}</div>
                @enderror

                <div data-room-assignment-panel="rayon" @if ($directTeacherSelected) hidden @endif>
                    <label class="form-label" for="rayon_id">Rayon *</label>
                    <select
                        class="form-select @error('rayon_id') is-invalid @enderror"
                        id="rayon_id"
                        name="rayon_id"
                        @if ($directTeacherSelected) disabled @endif
                        @if ($errors->has('rayon_id')) aria-invalid="true" aria-describedby="rayon_id-error" @endif
                    >
                        <option value="">Pilih rayon</option>
                        @foreach ($rayons as $rayon)
                            <option value="{{ $rayon->id }}" @selected((string) old('rayon_id', $room->rayon_id) === (string) $rayon->id)>
                                {{ $rayon->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('rayon_id')
                        <div class="invalid-feedback d-block" id="rayon_id-error">{{ $message }}</div>
                    @enderror
                </div>

                <div data-room-assignment-panel="guru" @if (! $directTeacherSelected) hidden @endif>
                    <label class="form-label" for="pj_user_id">Guru PJ *</label>
                    <select
                        class="form-select @error('pj_user_id') is-invalid @enderror"
                        id="pj_user_id"
                        name="pj_user_id"
                        @if (! $directTeacherSelected) disabled @endif
                        @if ($errors->has('pj_user_id')) aria-invalid="true" aria-describedby="pj_user_id-error" @endif
                    >
                        <option value="">Pilih guru PJ</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('pj_user_id', $room->pj_user_id) === (string) $teacher->id)>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('pj_user_id')
                        <div class="invalid-feedback d-block" id="pj_user_id-error">{{ $message }}</div>
                    @enderror
                </div>
            </fieldset>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn sb-button-primary" type="submit">Simpan ruangan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.rooms.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
