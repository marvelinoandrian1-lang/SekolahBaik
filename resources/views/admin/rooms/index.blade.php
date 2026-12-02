@extends('layouts.app')

@section('title', 'Ruangan')

@section('content')
    <x-page-header title="Ruangan" subtitle="Kelola ruangan dan penanggung jawabnya.">
        <a class="btn sb-button-primary" href="{{ route('admin.rooms.create') }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah ruangan
        </a>
    </x-page-header>

    <x-flash-alert :message="session('error')" type="danger" />

    <section class="sb-crud-card" aria-labelledby="room-list-heading">
        <h2 class="h5 mb-3" id="room-list-heading">Daftar ruangan</h2>
        <form class="row g-2 align-items-end mb-4" method="GET" action="{{ route('admin.rooms.index') }}">
            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="building_id">Filter berdasarkan gedung</label>
                <select class="form-select" id="building_id" name="building_id">
                    <option value="">Semua gedung</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}" @selected((string) $selectedBuildingId === (string) $building->id)>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary" type="submit">Terapkan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.rooms.index') }}">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover" data-datatable>
                <thead>
                    <tr>
                        <th scope="col">Nama ruangan</th>
                        <th scope="col">Gedung</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Dipegang oleh</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rooms as $room)
                        <tr>
                            <td>{{ $room->name }}</td>
                            <td>{{ $room->building->name }}</td>
                            <td>{{ $room->description ?: '—' }}</td>
                            <td>
                                @if ($room->rayon)
                                    <span>{{ $room->rayon->name }}</span>
                                    <div class="text-muted small">Pembimbing: {{ $room->rayon->pembimbing->name }}</div>
                                @else
                                    {{ $room->pj->name }}
                                @endif
                            </td>
                            <td>
                                <div class="sb-table-actions">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.rooms.edit', $room) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
