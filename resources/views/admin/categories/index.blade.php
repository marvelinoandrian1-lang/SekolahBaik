@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <x-page-header title="Kategori" subtitle="Kelola kategori fasilitas sekolah.">
        <div class="sb-page-actions">
            <a class="btn sb-button-export" href="{{ route('admin.categories.export') }}">
                <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i>Export Excel
            </a>
            <a class="btn sb-button-primary" href="{{ route('admin.categories.create') }}">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah kategori
            </a>
        </div>
    </x-page-header>

    <x-flash-alert :message="session('error')" type="danger" />

    <section class="sb-crud-card" aria-labelledby="category-list-heading">
        <h2 class="h5 mb-3" id="category-list-heading">Daftar kategori</h2>
        <div class="table-responsive">
            <table class="table table-hover" data-datatable>
                <thead>
                    <tr>
                        <th scope="col">Nama kategori</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?: '—' }}</td>
                            <td>
                                <div class="sb-table-actions">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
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
