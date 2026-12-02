@extends('layouts.app')

@section('title', 'Barang')

@section('content')
    <x-page-header title="Barang" subtitle="Kelola inventaris fasilitas sekolah.">
        <a class="btn sb-button-primary" href="{{ route('admin.items.create') }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah barang
        </a>
    </x-page-header>

    <x-flash-alert :message="session('error')" type="danger" />

    <section class="sb-crud-card" aria-labelledby="item-list-heading">
        <h2 class="h5 mb-3" id="item-list-heading">Daftar barang</h2>
        <form class="row g-2 align-items-end mb-4" method="GET" action="{{ route('admin.items.index') }}">
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="room_id">Ruangan</label>
                <select class="form-select" id="room_id" name="room_id">
                    <option value="">Semua ruangan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected((string) $selectedRoomId === (string) $room->id)>
                            {{ $room->building->name }} · {{ $room->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="category_id">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="condition">Kondisi</label>
                <select class="form-select" id="condition" name="condition">
                    <option value="">Semua kondisi</option>
                    @foreach ($conditions as $condition)
                        <option value="{{ $condition->value }}" @selected($selectedCondition === $condition->value)>
                            {{ $condition->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary" type="submit">Terapkan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.items.index') }}">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover" data-datatable>
                <thead>
                    <tr>
                        <th scope="col">Kode inventaris</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Ruangan</th>
                        <th scope="col">PJ ruangan</th>
                        <th scope="col">Kondisi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->inventory_code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ $item->room->name }}</td>
                            <td>
                                @if ($item->room->rayon)
                                    {{ $item->room->rayon->name }}
                                    <div class="text-muted small">{{ $item->room->rayon->pembimbing->name }}</div>
                                @else
                                    {{ $item->room->pj->name }}
                                @endif
                            </td>
                            <td>{{ $item->condition->label() }}</td>
                            <td>
                                <div class="sb-table-actions">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.items.show', $item) }}">Detail</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.items.edit', $item) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Hapus barang ini?')">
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
