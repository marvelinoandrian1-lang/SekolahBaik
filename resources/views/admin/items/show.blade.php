@extends('layouts.app')

@section('title', 'Detail barang')

@section('content')
    <x-page-header title="Detail barang" subtitle="Informasi lengkap inventaris barang.">
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.items.index') }}">Kembali</a>
            <a class="btn sb-button-primary" href="{{ route('admin.items.edit', $item) }}">Ubah barang</a>
        </div>
    </x-page-header>

    <section class="sb-crud-card">
        <div class="row g-4">
            <div class="col-lg-8">
                <dl class="row mb-0">
                    <dt class="col-sm-4">ID barang</dt>
                    <dd class="col-sm-8">{{ $item->id }}</dd>

                    <dt class="col-sm-4">Kode inventaris</dt>
                    <dd class="col-sm-8">{{ $item->inventory_code }}</dd>

                    <dt class="col-sm-4">Nama barang</dt>
                    <dd class="col-sm-8">{{ $item->name }}</dd>

                    <dt class="col-sm-4">Kategori</dt>
                    <dd class="col-sm-8">{{ $item->category->name }}</dd>

                    <dt class="col-sm-4">Ruangan</dt>
                    <dd class="col-sm-8">{{ $item->room->name }} · {{ $item->room->building->name }}</dd>

                    <dt class="col-sm-4">Penanggung jawab ruangan</dt>
                    <dd class="col-sm-8">
                        @if ($item->room->rayon)
                            {{ $item->room->rayon->name }} · Guru pembimbing: {{ $item->room->rayon->pembimbing->name }}
                        @else
                            {{ $item->room->pj->name }}
                        @endif
                    </dd>

                    <dt class="col-sm-4">Merk</dt>
                    <dd class="col-sm-8">{{ $item->brand ?: '—' }}</dd>

                    <dt class="col-sm-4">Model</dt>
                    <dd class="col-sm-8">{{ $item->model ?: '—' }}</dd>

                    <dt class="col-sm-4">Spesifikasi</dt>
                    <dd class="col-sm-8">{{ $item->specification ?: '—' }}</dd>

                    <dt class="col-sm-4">Nomor seri</dt>
                    <dd class="col-sm-8">{{ $item->serial_number ?: '—' }}</dd>

                    <dt class="col-sm-4">Tanggal terima</dt>
                    <dd class="col-sm-8">{{ $item->received_date?->format('d M Y') ?? '—' }}</dd>

                    <dt class="col-sm-4">Harga perolehan</dt>
                    <dd class="col-sm-8">
                        {{ $item->purchase_price !== null ? 'Rp '.number_format((float) $item->purchase_price, 2, ',', '.') : '—' }}
                    </dd>

                    <dt class="col-sm-4">Kondisi</dt>
                    <dd class="col-sm-8">{{ $item->condition->label() }}</dd>

                    <dt class="col-sm-4">Catatan</dt>
                    <dd class="col-sm-8">{{ $item->notes ?: '—' }}</dd>

                    <dt class="col-sm-4">Dibuat</dt>
                    <dd class="col-sm-8">{{ $item->created_at->format('d M Y H:i') }}</dd>

                    <dt class="col-sm-4">Diperbarui</dt>
                    <dd class="col-sm-8">{{ $item->updated_at->format('d M Y H:i') }}</dd>
                </dl>
            </div>
            <div class="col-lg-4">
                <h2 class="h6">Foto barang</h2>
                @if ($photoUrl)
                    <a href="{{ $photoUrl }}" target="_blank" rel="noopener">
                        <img class="img-fluid rounded border" src="{{ $photoUrl }}" alt="Foto {{ $item->name }}">
                    </a>
                @else
                    <p class="text-muted mb-0">Belum ada foto barang.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
