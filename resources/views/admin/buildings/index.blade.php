@extends('layouts.app')

@section('title', 'Gedung')

@section('content')
    <x-page-header title="Gedung" subtitle="Kelola gedung yang digunakan di sekolah.">
        <a class="btn sb-button-primary" href="{{ route('admin.buildings.create') }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah gedung
        </a>
    </x-page-header>

    <x-flash-alert :message="session('error')" type="danger" />

    <section class="sb-crud-card" aria-labelledby="building-list-heading">
        <h2 class="h5 mb-3" id="building-list-heading">Daftar gedung</h2>
        <div class="table-responsive">
            <table class="table table-hover" data-datatable>
                <thead>
                    <tr>
                        <th scope="col">Nama gedung</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buildings as $building)
                        <tr>
                            <td>{{ $building->name }}</td>
                            <td>{{ $building->description ?: '—' }}</td>
                            <td>
                                <div class="sb-table-actions">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.buildings.edit', $building) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.buildings.destroy', $building) }}" onsubmit="return confirm('Hapus gedung ini?')">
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
