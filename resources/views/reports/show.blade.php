@extends('layouts.app')

@section('title', 'Detail laporan')

@section('content')
    @php
        $roleName = auth()->user()->role->name;
        $dashboardRoute = match ($roleName) {
            'Petugas Sarpras' => 'petugas.dashboard',
            'Admin' => 'admin.dashboard',
            default => 'dashboard',
        };
        $backRoute = in_array($roleName, ['Siswa', 'Guru'], true) ? 'reports.mine.index' : $dashboardRoute;
        $initialAttachment = $report->attachments->firstWhere('type', \App\Enums\AttachmentType::BuktiAwal);
        $completionAttachment = $report->attachments->firstWhere('type', \App\Enums\AttachmentType::BuktiSelesai);
        $activeAssignment = $report->assignments->firstWhere('is_active', true);
        $personInCharge = $report->room->penanggungJawab();
    @endphp

    <x-page-header
        title="Detail laporan"
        :subtitle="$report->code . ' · Diajukan pada ' . $report->created_at->format('d M Y H:i') . ' WIB'"
    >
        <a class="btn btn-outline-secondary" href="{{ route($backRoute) }}">← Kembali</a>
    </x-page-header>

    @if ($errors->any())
        <x-flash-alert :message="$errors->first()" type="danger" />
    @endif

    <section class="sb-crud-card sb-report-detail">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
            <div>
                <h2 class="h5 mb-2">{{ $report->title }}</h2>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <x-status-badge :status="$report->status" />
                    <span class="text-muted">{{ $report->category->name }}</span>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <h3 class="h6">Lokasi</h3>
                <p class="mb-1">{{ $report->room->name }} · {{ $report->room->building->name }}</p>
                <p class="text-muted mb-0">
                    PJ ruangan: {{ $personInCharge?->name ?? '—' }}
                    @if ($report->room->rayon)
                        · Rayon {{ $report->room->rayon->name }}
                    @endif
                </p>
            </div>
            <div class="col-md-6">
                <h3 class="h6">Dilaporkan oleh</h3>
                <p class="mb-0">{{ $report->reporter->name }}</p>
            </div>
        </div>

        <div class="mb-4">
            <h3 class="h6">Deskripsi masalah</h3>
            <p class="sb-report-description mb-0">{{ $report->description }}</p>
        </div>

        @if ($report->item)
            <div class="mb-4">
                <h3 class="h6">Barang terkait</h3>
                <p class="mb-1">{{ $report->item->inventory_code }} · {{ $report->item->name }}</p>
                <p class="text-muted mb-0">Kondisi: {{ $report->item->condition->label() }}</p>
            </div>
        @endif

        <div class="row g-3 mb-4">
            @foreach ([
                ['title' => 'Foto bukti awal', 'attachment' => $initialAttachment],
                ['title' => 'Foto bukti selesai', 'attachment' => $completionAttachment],
            ] as $photo)
                <div class="col-md-6">
                    <h3 class="h6">{{ $photo['title'] }}</h3>
                    @if ($photo['attachment'])
                        <a href="{{ route('reports.attachments.show', [$report, $photo['attachment']]) }}" target="_blank" rel="noopener">
                            <img
                                class="img-fluid rounded border sb-report-photo"
                                src="{{ route('reports.attachments.show', [$report, $photo['attachment']]) }}"
                                alt="{{ $photo['title'] }} untuk {{ $report->code }}"
                                loading="lazy"
                            >
                        </a>
                    @else
                        <p class="text-muted mb-0">Belum ada foto.</p>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100">
                    <span class="d-block text-muted small mb-1">Status</span>
                    <x-status-badge :status="$report->status" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100">
                    <span class="d-block text-muted small mb-1">Petugas</span>
                    <span>{{ $activeAssignment?->assignedTo->name ?? 'Menunggu penugasan' }}</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100">
                    <span class="d-block text-muted small mb-1">Diperbarui</span>
                    <span>{{ $report->updated_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>

        <section class="mb-4" aria-labelledby="report-history-title">
            <h3 class="h6 mb-3" id="report-history-title">Riwayat penanganan</h3>
            @forelse ($report->histories as $history)
                <div class="border-top py-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <x-status-badge :status="$history->new_status" />
                        <time class="text-muted small" datetime="{{ $history->changed_at->toIso8601String() }}">
                            {{ $history->changed_at->format('d M Y H:i') }}
                        </time>
                    </div>
                    <p class="mb-1">{{ $history->changedBy->name }}</p>
                    @if ($history->note)
                        <p class="text-muted mb-0">{{ $history->note }}</p>
                    @endif
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada riwayat penanganan.</p>
            @endforelse
        </section>

        <section class="mb-4" aria-labelledby="report-assignments-title">
            <h3 class="h6 mb-3" id="report-assignments-title">Riwayat penugasan</h3>
            @forelse ($report->assignments as $assignment)
                <div class="border-top py-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <p class="mb-1">
                            {{ $assignment->assignedTo->name }}
                            @if ($assignment->is_active)
                                <span class="badge text-bg-primary">Penugasan aktif</span>
                            @else
                                <span class="text-muted small">Tidak aktif</span>
                            @endif
                        </p>
                        <time class="text-muted small" datetime="{{ $assignment->assigned_at->toIso8601String() }}">
                            {{ $assignment->assigned_at->format('d M Y H:i') }}
                        </time>
                    </div>
                    <p class="text-muted small mb-0">Ditugaskan oleh {{ $assignment->assignedBy->name }}</p>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada penugasan.</p>
            @endforelse
        </section>

        @can('assign', $report)
            <section class="border-top pt-4 mb-4" aria-labelledby="assign-report-heading">
                <h3 class="h6 mb-3" id="assign-report-heading">Tugaskan petugas</h3>
                <p class="text-muted small">
                    Petugas aktif saat ini: {{ $activeAssignment?->assignedTo->name ?? 'Belum ditugaskan' }}
                </p>
                <form method="POST" action="{{ route('admin.reports.assign', $report) }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-8 sb-form-field">
                        <label class="form-label" for="assigned_to_user_id">Petugas Sarpras</label>
                        <select
                            class="form-select @error('assigned_to_user_id') is-invalid @enderror"
                            id="assigned_to_user_id"
                            name="assigned_to_user_id"
                            required
                        >
                            <option value="">Pilih petugas</option>
                            @foreach ($petugasUsers as $petugas)
                                <option
                                    value="{{ $petugas->id }}"
                                    @selected((string) old('assigned_to_user_id', $activeAssignment?->assigned_to_user_id) === (string) $petugas->id)
                                >
                                    {{ $petugas->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to_user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <button class="btn sb-button-primary" type="submit">Simpan penugasan</button>
                    </div>
                    @error('assignment')
                        <div class="col-12 text-danger small">{{ $message }}</div>
                    @enderror
                </form>
            </section>
        @endcan

        @can('updateStatus', $report)
            @if ($report->status->allowedNext() !== [])
                <section class="border-top pt-4" aria-labelledby="update-status-heading">
                    <h3 class="h6 mb-3" id="update-status-heading">Tindak lanjut</h3>
                    <form
                        method="POST"
                        action="{{ route('reports.status.update', $report) }}"
                        enctype="multipart/form-data"
                        class="row g-3"
                    >
                        @csrf
                        <div class="col-md-6 sb-form-field">
                            <label class="form-label" for="status">Status laporan</label>
                            <select
                                class="form-select @error('status') is-invalid @enderror"
                                id="status"
                                name="status"
                                data-status-select
                                required
                            >
                                @foreach ($report->status->allowedNext() as $nextStatus)
                                    <option value="{{ $nextStatus->value }}" @selected(old('status') === $nextStatus->value)>
                                        {{ $nextStatus->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 sb-form-field" data-completion-photo-field hidden>
                            <label class="form-label" for="bukti_selesai">Foto bukti selesai (opsional)</label>
                            <input
                                class="form-control @error('bukti_selesai') is-invalid @enderror"
                                id="bukti_selesai"
                                name="bukti_selesai"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >
                            <small class="text-muted">JPG, PNG, atau WebP; maksimal 2 MB. Foto digunakan saat memilih Selesai.</small>
                            @error('bukti_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 sb-form-field">
                            <label class="form-label" for="note">Catatan tindak lanjut</label>
                            <textarea
                                class="form-control @error('note') is-invalid @enderror"
                                id="note"
                                name="note"
                                rows="4"
                                data-status-note
                                aria-describedby="status-note-help"
                            >{{ old('note') }}</textarea>
                            <small class="text-muted" id="status-note-help">Catatan dapat dilihat oleh pelapor. Catatan wajib diisi saat laporan ditolak.</small>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <button class="btn sb-button-primary" type="submit">Simpan pembaruan</button>
                        </div>
                    </form>
                </section>
            @endif
        @endcan
    </section>
@endsection
