@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    @endphp

    <x-page-header :title="$greeting . ', ' . auth()->user()->name" subtitle="Yuk, ikut jaga fasilitas sekolah tetap nyaman." />

    <section class="sb-home-invitation mb-4">
        <div>
            <span class="sb-home-eyebrow">RUANG BELAJAR NYAMAN DIMULAI DARI KITA</span>
            <h2>Lihat kerusakan? Yuk, laporkan.</h2>
            <p>Pengaduanmu membantu sekolah merawat fasilitas agar kegiatan belajar tetap nyaman.</p>
            <div class="sb-home-steps" aria-label="Tahapan laporan">
                <span>01 LAPORKAN</span>
                <span>02 KAMI TANGANI</span>
                <span>03 SELESAI</span>
            </div>
        </div>
        <a class="btn sb-button-primary" href="{{ route('reports.create') }}">+ Buat Pengaduan</a>
    </section>

    <section class="sb-report-stat-grid mb-4" aria-label="Ringkasan laporan saya">
        @foreach ([
            ['label' => 'Total laporan', 'count' => $totalCount, 'caption' => 'Semua laporan saya', 'class' => ''],
            ['label' => 'Diajukan', 'count' => $statusCounts['baru'], 'caption' => 'Menunggu peninjauan', 'class' => 'sb-stat--diajukan'],
            ['label' => 'Diproses', 'count' => $statusCounts['diproses'], 'caption' => 'Sedang ditangani', 'class' => 'sb-stat--diproses'],
            ['label' => 'Selesai', 'count' => $statusCounts['selesai'], 'caption' => 'Sudah diperbaiki', 'class' => 'sb-stat--selesai'],
        ] as $stat)
            <article class="sb-report-stat {{ $stat['class'] }}">
                <span>{{ $stat['label'] }}</span>
                <strong>{{ $stat['count'] }}</strong>
                <small>{{ $stat['caption'] }}</small>
            </article>
        @endforeach
    </section>

    @if ($statusCounts['ditolak'] > 0)
        <p class="sb-rejected-note"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Ada {{ $statusCounts['ditolak'] }} laporan yang ditolak. Buka detail laporan untuk melihat catatan.
        </p>
    @endif

    <section class="sb-crud-card" aria-labelledby="recent-reports-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0" id="recent-reports-heading">Laporan terbarumu</h2>
            <a class="sb-text-link" href="{{ route('reports.mine.index') }}">Lihat semua <span aria-hidden="true">→</span></a>
        </div>

        @forelse ($recentReports as $report)
            <a class="sb-recent-report" href="{{ route('reports.show', $report) }}">
                <span class="sb-recent-report-icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
                <span class="sb-recent-report-copy">
                    <strong>{{ $report->title }}</strong>
                    <small>{{ $report->code }} · Ruang {{ $report->room->name }} · {{ $report->created_at->format('d M Y H:i') }}</small>
                </span>
                <x-status-badge :status="$report->status" />
                <i class="bi bi-chevron-right sb-recent-report-arrow" aria-hidden="true"></i>
            </a>
        @empty
            <x-empty-state
                icon="bi-clipboard2"
                title="Belum ada laporan, nih."
                description="Sampaikan kerusakan fasilitas agar dapat segera ditangani."
            >
                <a class="btn sb-button-primary mt-3" href="{{ route('reports.create') }}">+ Buat Pengaduan pertama</a>
            </x-empty-state>
        @endforelse
    </section>
@endsection
