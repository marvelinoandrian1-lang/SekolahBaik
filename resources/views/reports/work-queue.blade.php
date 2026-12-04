@extends('layouts.app')

@section('title', $title)

@section('content')
    <x-page-header :title="$title" :subtitle="$subtitle">
        @if ($assignedUserId !== null && auth()->user()->isPetugas())
            <div class="sb-page-actions">
                <a class="btn sb-button-export" href="{{ route('petugas.assignments.export') }}">
                    <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i>Export Excel Penugasan
                </a>
            </div>
        @endif
    </x-page-header>

    @if ($statusCounts !== null)
        <section class="mb-4" aria-labelledby="report-summary-heading">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="small fw-semibold text-uppercase text-muted mb-0" id="report-summary-heading">
                    Ringkasan pengaduan
                </h2>
                <span class="text-muted small">Total {{ $reports->count() }} laporan</span>
            </div>
            <div class="sb-report-stat-grid">
                @foreach ([
                    ['status' => \App\Enums\ReportStatus::Baru, 'caption' => 'Perlu ditinjau', 'class' => 'sb-stat--diajukan'],
                    ['status' => \App\Enums\ReportStatus::Diproses, 'caption' => 'Dalam penanganan', 'class' => 'sb-stat--diproses'],
                    ['status' => \App\Enums\ReportStatus::Selesai, 'caption' => 'Fasilitas diperbaiki', 'class' => 'sb-stat--selesai'],
                    ['status' => \App\Enums\ReportStatus::Ditolak, 'caption' => 'Tidak memenuhi kriteria', 'class' => 'sb-stat--ditolak'],
                ] as $stat)
                    <article class="sb-report-stat {{ $stat['class'] }}">
                        <span>{{ $stat['status']->label() }}</span>
                        <strong>{{ $statusCounts->get($stat['status']->value, 0) }}</strong>
                        <small>{{ $stat['caption'] }}</small>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="sb-crud-card sb-report-list-card" aria-labelledby="report-list-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0" id="report-list-heading">
                {{ $statusCounts === null ? 'Daftar laporan' : 'Laporan terbaru' }}
            </h2>
            <span class="text-muted small">{{ $reports->count() }} laporan</span>
        </div>

        <div class="row g-2 align-items-end mb-3">
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="filter-queue-status">Status</label>
                <select class="form-select" id="filter-queue-status" data-datatable-filter="5">
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\ReportStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="filter-queue-category">Kategori</label>
                <select class="form-select" id="filter-queue-category" data-datatable-filter="1">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="filter-queue-room">Ruangan</label>
                <select class="form-select" id="filter-queue-room" data-datatable-filter="3">
                    <option value="">Semua ruangan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->building->name }} · {{ $room->name }}</option>
                    @endforeach
                </select>
            </div>
            @if ($assignedUserId !== null)
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="filter-queue-assignment">Penugasan</label>
                    <select class="form-select" id="filter-queue-assignment" data-datatable-filter="6">
                        <option value="">Semua laporan</option>
                        <option value="{{ $assignedUserId }}">Ditugaskan ke saya</option>
                    </select>
                </div>
            @endif
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="filter-queue-date-from">Tanggal mulai</label>
                <input class="form-control" id="filter-queue-date-from" type="date" data-date-from>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="filter-queue-date-to">Tanggal akhir</label>
                <input class="form-control" id="filter-queue-date-to" type="date" data-date-to>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" data-datatable>
                <thead>
                    <tr>
                        <th scope="col">Laporan</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Pelapor</th>
                        <th scope="col">Ruangan</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Status</th>
                        <th scope="col">Petugas aktif</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr data-report-date="{{ $report->created_at->format('Y-m-d') }}">
                            <td>
                                <a class="sb-table-report-title" href="{{ route('reports.show', $report) }}">{{ $report->title }}</a>
                                <small class="sb-table-report-code">{{ $report->code }}</small>
                            </td>
                            <td data-search="{{ $report->category_id }}">{{ $report->category->name }}</td>
                            <td>{{ $report->reporter->name }}</td>
                            <td data-search="{{ $report->room_id }}">
                                {{ $report->room->building->name }} · Ruang {{ $report->room->name }}
                            </td>
                            <td data-order="{{ $report->created_at->timestamp }}">
                                {{ $report->created_at->format('d M Y H:i') }}
                            </td>
                            <td data-search="{{ $report->status->value }}">
                                <x-status-badge :status="$report->status" />
                            </td>
                            <td data-search="{{ $report->activeAssignment?->assigned_to_user_id }}">
                                {{ $report->activeAssignment?->assignedTo->name ?? 'Belum ditugaskan' }}
                            </td>
                            <td>
                                <a class="sb-table-action-link" href="{{ route('reports.show', $report) }}">
                                    Lihat <span aria-hidden="true">→</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
