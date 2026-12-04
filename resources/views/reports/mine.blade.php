@extends('layouts.app')

@section('title', 'Laporan saya')

@section('content')
    <x-page-header title="Laporan saya" subtitle="Pantau pengaduan yang pernah kamu kirim.">
        <div class="sb-page-actions">
            @if (auth()->user()->isGuru())
                <a class="btn sb-button-export" href="{{ route('reports.mine.export') }}">
                    <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i>Export Excel
                </a>
            @endif
            <a class="btn sb-button-primary" href="{{ route('reports.create') }}">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Buat Pengaduan
            </a>
        </div>
    </x-page-header>

    @if ($reports->isEmpty())
        <x-empty-state
            icon="bi-clipboard2"
            title="Belum ada laporan, nih."
            description="Laporkan kerusakan fasilitas sekolah agar dapat segera ditangani."
        >
            <a class="btn sb-button-primary mt-3" href="{{ route('reports.create') }}">+ Buat Pengaduan pertama</a>
        </x-empty-state>
    @else
        <section class="sb-crud-card sb-report-list-card" aria-labelledby="my-reports-heading">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0" id="my-reports-heading">Daftar laporan</h2>
                <span class="text-muted small">{{ $reports->count() }} laporan</span>
            </div>
            <div class="row g-2 align-items-end mb-3">
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="filter-report-status">Status</label>
                    <select class="form-select" id="filter-report-status" data-datatable-filter="4">
                        <option value="">Semua status</option>
                        @foreach (\App\Enums\ReportStatus::cases() as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="filter-report-category">Kategori</label>
                    <select class="form-select" id="filter-report-category" data-datatable-filter="1">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Laporan</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Lokasi</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reports as $report)
                            <tr>
                                <td>
                                    <a class="sb-table-report-title" href="{{ route('reports.show', $report) }}">{{ $report->title }}</a>
                                    <small class="sb-table-report-code">{{ $report->code }}</small>
                                </td>
                                <td data-search="{{ $report->category_id }}">{{ $report->category->name }}</td>
                                <td>{{ $report->room->building->name }} · Ruang {{ $report->room->name }}</td>
                                <td data-order="{{ $report->created_at->timestamp }}">{{ $report->created_at->format('d M Y H:i') }}</td>
                                <td data-search="{{ $report->status->value }}"><x-status-badge :status="$report->status" /></td>
                                <td><a class="sb-table-action-link" href="{{ route('reports.show', $report) }}">Lihat <span aria-hidden="true">→</span></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
