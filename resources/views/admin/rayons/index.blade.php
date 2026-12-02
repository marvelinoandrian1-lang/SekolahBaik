@extends('layouts.app')

@section('title', 'Rayon')

@section('content')
    <x-page-header title="Rayon" subtitle="Kelola rayon dan guru pembimbingnya.">
        <a class="btn sb-button-primary" href="{{ route('admin.rayons.create') }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah rayon
        </a>
    </x-page-header>

    <x-flash-alert :message="session('error')" type="danger" />

    <section class="sb-crud-card" aria-labelledby="rayon-list-heading">
        <h2 class="h5 mb-3" id="rayon-list-heading">Daftar rayon</h2>
        <div class="table-responsive">
            <table class="table table-hover" data-datatable>
                <thead>
                    <tr>
                        <th scope="col">Nama rayon</th>
                        <th scope="col">Guru pembimbing</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rayons as $rayon)
                        <tr>
                            <td>{{ $rayon->name }}</td>
                            <td>{{ $rayon->pembimbing->name }}</td>
                            <td>
                                <div class="sb-table-actions">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.rayons.edit', $rayon) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.rayons.destroy', $rayon) }}" onsubmit="return confirm('Hapus rayon ini?')">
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
