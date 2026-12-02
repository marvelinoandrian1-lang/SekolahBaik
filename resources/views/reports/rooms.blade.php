@extends('layouts.app')

@section('title', 'Laporan ruangan')

@section('content')
    <x-page-header title="Laporan ruangan" subtitle="Laporan pada rayon bimbingan dan ruangan yang menjadi tanggung jawabmu." />

    @if ($reports->isEmpty())
        <x-empty-state
            icon="bi-building"
            title="Belum ada laporan di ruanganmu."
            description="Laporan pada rayon bimbingan dan ruangan PJ akan muncul di sini."
        />
    @else
        <section class="sb-crud-card sb-report-list-card" aria-labelledby="room-reports-heading">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0" id="room-reports-heading">Daftar laporan ruangan</h2>
                <span class="text-muted small">{{ $reports->count() }} laporan</span>
            </div>
            <div class="row g-2 align-items-end mb-3">
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="filter-room">Ruangan</label>
                    <select class="form-select" id="filter-room" data-datatable-filter="2">
                        <option value="">Semua ruangan</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->building->name }} · {{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="filter-room-status">Status</label>
                    <select class="form-select" id="filter-room-status" data-datatable-filter="5">
                        <option value="">Semua status</option>
                        @foreach (\App\Enums\ReportStatus::cases() as $status)
                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" data-datatable>
                    <thead>
                        <tr>
                            <th scope="col">Laporan</th>
                            <th scope="col">Pelapor</th>
                            <th scope="col">Ruangan</th>
                            <th scope="col">Barang rusak</th>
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
                                <td>{{ $report->reporter->name }}</td>
                                <td data-search="{{ $report->room_id }}">{{ $report->room->building->name }} · {{ $report->room->name }}</td>
                                <td>
                                    @if ($report->item)
                                        {{ $report->item->name }} <small class="sb-table-report-code">{{ $report->item->inventory_code }}</small>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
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
