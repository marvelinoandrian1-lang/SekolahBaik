@extends('layouts.app')

@section('title', 'Buat pengaduan')

@section('content')
    <x-page-header title="Buat pengaduan" subtitle="Ceritakan kerusakan fasilitas agar sekolah dapat segera menanganinya." />

    @if ($errors->has('submission'))
        <x-flash-alert :message="$errors->first('submission')" type="danger" />
    @endif

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <section class="sb-crud-card" aria-labelledby="report-form-heading">
                <h2 class="h5 mb-4" id="report-form-heading">Informasi laporan</h2>
                <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="sb-form-field">
                        <label class="form-label" for="title">Judul laporan <span class="text-danger">*</span></label>
                        <input
                            class="form-control @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title') }}"
                            maxlength="150"
                            required
                            @if ($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif
                        >
                        @error('title')<div class="invalid-feedback d-block" id="title-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="sb-form-field">
                        <label class="form-label" for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea
                            class="form-control @error('description') is-invalid @enderror"
                            id="description"
                            name="description"
                            rows="5"
                            required
                            @if ($errors->has('description')) aria-invalid="true" aria-describedby="description-error" @endif
                        >{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback d-block" id="description-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="sb-form-field">
                                <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                                <select
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    id="category_id"
                                    name="category_id"
                                    required
                                    @if ($errors->has('category_id')) aria-invalid="true" aria-describedby="category_id-error" @endif
                                >
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback d-block" id="category_id-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sb-form-field">
                                <label class="form-label" for="room_id">Lokasi / ruangan <span class="text-danger">*</span></label>
                                <select
                                    class="form-select @error('room_id') is-invalid @enderror"
                                    id="room_id"
                                    name="room_id"
                                    required
                                    data-room-items
                                    data-items-url="{{ route('rooms.items.index', ['room' => '__ROOM__']) }}"
                                    @if ($errors->has('room_id')) aria-invalid="true" aria-describedby="room_id-error" @endif
                                >
                                    <option value="">Pilih ruangan</option>
                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" @selected((string) old('room_id') === (string) $room->id)>
                                            {{ $room->building->name }} · Ruang {{ $room->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')<div class="invalid-feedback d-block" id="room_id-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="sb-form-field">
                        <label class="form-label" for="item_id">Barang <span class="text-muted">(opsional)</span></label>
                        <select
                            class="form-select @error('item_id') is-invalid @enderror"
                            id="item_id"
                            name="item_id"
                            data-room-item-select
                            data-old-item="{{ old('item_id') }}"
                            disabled
                            @if ($errors->has('item_id')) aria-invalid="true" aria-describedby="item_id-error" @endif
                        >
                            <option value="">Pilih ruangan terlebih dahulu</option>
                        </select>
                        <div class="form-text" data-room-items-message>Daftar barang akan muncul setelah ruangan dipilih.</div>
                        @error('item_id')<div class="invalid-feedback d-block" id="item_id-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="sb-form-field mb-4">
                        <label class="form-label" for="photo">Foto <span class="text-muted">(opsional)</span></label>
                        <label class="sb-photo-dropzone" for="photo">
                            <span class="sb-photo-upload-prompt"><i class="bi bi-cloud-arrow-up me-1" aria-hidden="true"></i>Unggah foto atau tarik ke sini</span>
                            <span class="sb-photo-help">JPG, PNG, atau WebP · Maksimal 2 MB · 1 foto</span>
                            <input
                                class="visually-hidden"
                                id="photo"
                                name="photo"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                data-photo-input
                                @if ($errors->has('photo')) aria-invalid="true" aria-describedby="photo-error" @endif
                            >
                        </label>
                        @error('photo')<div class="invalid-feedback d-block" id="photo-error">{{ $message }}</div>@enderror
                        <div class="sb-photo-preview mt-3" data-photo-preview hidden>
                            <img src="" alt="Pratinjau foto yang dipilih" data-photo-preview-image>
                            <span>
                                <strong data-photo-preview-name></strong>
                                <small data-photo-preview-size></small>
                            </span>
                            <button class="btn btn-sm btn-outline-secondary ms-auto" type="button" data-photo-remove>Hapus foto</button>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn sb-button-primary" type="submit">
                            <i class="bi bi-send me-1" aria-hidden="true"></i>Kirim pengaduan
                        </button>
                        <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">Batal</a>
                    </div>
                </form>
            </section>
        </div>

        <aside class="col-lg-4">
            <section class="sb-report-guide mb-3">
                <h2>Laporan yang baik, penanganan lebih cepat.</h2>
                <ol>
                    <li><span>01</span> Beri judul yang jelas dan singkat.</li>
                    <li><span>02</span> Jelaskan kerusakan dan kapan terjadi.</li>
                    <li><span>03</span> Pilih ruangan dan barang yang sesuai.</li>
                    <li><span>04</span> Tambahkan foto bila membantu.</li>
                </ol>
            </section>
            <section class="sb-safety-note">
                <h3><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>Utamakan keselamatan</h3>
                <p>Jangan mencoba memperbaiki sendiri fasilitas yang rusak atau membahayakan.</p>
            </section>
        </aside>
    </div>
@endsection
