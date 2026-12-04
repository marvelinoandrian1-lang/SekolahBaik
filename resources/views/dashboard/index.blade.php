@extends('layouts.app')

@section('title', $title)

@section('content')
    <x-page-header
        :title="$title"
        subtitle="Pantau statistik dan perkembangan laporan fasilitas sekolah."
    />

    <section class="mb-4" aria-labelledby="admin-summary-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="small fw-semibold text-uppercase text-muted mb-0" id="admin-summary-heading">
                Ringkasan pengaduan
            </h2>
            <span class="text-muted small">Periode minggu ini: {{ $chartData['weekly']['range'] }}</span>
        </div>
        <div class="sb-report-stat-grid">
            <article class="sb-report-stat">
                <span>Total laporan</span>
                <strong>{{ $totalReports }}</strong>
                <small>{{ $weeklyTotal }} laporan masuk minggu ini</small>
            </article>
            <article class="sb-report-stat sb-stat--diajukan">
                <span>Diajukan</span>
                <strong>{{ $statusCounts->get(\App\Enums\ReportStatus::Baru->value, 0) }}</strong>
                <small>{{ $unassignedCount }} belum ditugaskan</small>
            </article>
            <article class="sb-report-stat sb-stat--diproses">
                <span>Diproses</span>
                <strong>{{ $statusCounts->get(\App\Enums\ReportStatus::Diproses->value, 0) }}</strong>
                <small>Dalam penanganan petugas</small>
            </article>
            <article class="sb-report-stat sb-stat--selesai">
                <span>Selesai</span>
                <strong>{{ $statusCounts->get(\App\Enums\ReportStatus::Selesai->value, 0) }}</strong>
                <small>{{ number_format($completionRate, 1) }}% tingkat penyelesaian</small>
            </article>
        </div>
    </section>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <section class="sb-crud-card h-100" aria-labelledby="weekly-chart-heading">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-1" id="weekly-chart-heading">Laporan minggu ini</h2>
                        <p class="text-muted small mb-0">{{ $chartData['weekly']['range'] }}</p>
                    </div>
                    <span class="badge text-bg-primary-subtle text-primary-emphasis fw-semibold px-2 py-1">
                        {{ $weeklyTotal }} laporan
                    </span>
                </div>
                <div class="sb-chart-container">
                    <canvas id="adminWeeklyReportsChart" aria-label="Diagram batang laporan minggu ini" role="img"></canvas>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="sb-crud-card h-100" aria-labelledby="status-chart-heading">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-1" id="status-chart-heading">Persentase status laporan</h2>
                        <p class="text-muted small mb-0">Distribusi seluruh laporan berdasarkan status</p>
                    </div>
                </div>
                @if ($totalReports === 0)
                    <div class="sb-chart-empty">
                        <i class="bi bi-pie-chart" aria-hidden="true"></i>
                        <p class="mb-0">Belum ada laporan untuk ditampilkan.</p>
                    </div>
                @else
                    <div class="sb-chart-container sb-chart-container--doughnut">
                        <canvas id="adminStatusPercentageChart" aria-label="Diagram donat persentase status laporan" role="img"></canvas>
                    </div>
                    <div class="sb-status-percent-list mt-3">
                        @foreach ($statusBreakdown as $item)
                            <div class="sb-status-percent-item">
                                <span class="sb-status-dot sb-status-dot--{{ $item['key'] }}"></span>
                                <span class="sb-status-percent-label">{{ $item['label'] }}</span>
                                <strong class="ms-auto">{{ $item['count'] }}</strong>
                                <small class="text-muted">({{ number_format($item['percentage'], 1) }}%)</small>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>

    <section class="sb-crud-card" aria-labelledby="category-chart-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h2 class="h5 mb-1" id="category-chart-heading">Laporan per kategori</h2>
                <p class="text-muted small mb-0">Jumlah pengaduan pada setiap kategori fasilitas</p>
            </div>
        </div>
        @if (empty($chartData['categories']['labels']))
            <div class="sb-chart-empty">
                <i class="bi bi-bar-chart" aria-hidden="true"></i>
                <p class="mb-0">Belum ada kategori fasilitas yang terdaftar.</p>
            </div>
        @else
            <div class="sb-chart-container sb-chart-container--category">
                <canvas id="adminCategoryReportsChart" aria-label="Diagram batang laporan per kategori" role="img"></canvas>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.Chart === 'undefined') {
                return;
            }

            const chartData = @json($chartData);
            const commonFont = {
                family: 'Inter, system-ui, sans-serif',
                size: 12,
            };

            const weeklyCanvas = document.getElementById('adminWeeklyReportsChart');
            if (weeklyCanvas) {
                new window.Chart(weeklyCanvas, {
                    type: 'bar',
                    data: {
                        labels: chartData.weekly.labels,
                        datasets: [
                            {
                                label: 'Laporan masuk',
                                data: chartData.weekly.counts,
                                backgroundColor: 'rgba(36, 93, 232, 0.85)',
                                hoverBackgroundColor: '#143eae',
                                borderRadius: 6,
                                maxBarThickness: 40,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => `${ctx.parsed.y} laporan`,
                                },
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { font: commonFont, color: '#64748b' },
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    precision: 0,
                                    font: commonFont,
                                    color: '#64748b',
                                },
                                grid: { color: '#eef2f7' },
                            },
                        },
                    },
                });
            }

            const statusCanvas = document.getElementById('adminStatusPercentageChart');
            if (statusCanvas && chartData.status.total > 0) {
                new window.Chart(statusCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: chartData.status.labels,
                        datasets: [
                            {
                                data: chartData.status.counts,
                                backgroundColor: ['#eab308', '#245de8', '#147647', '#b43131'],
                                borderColor: '#ffffff',
                                borderWidth: 3,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '64%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => {
                                        const pct = chartData.status.percentages[ctx.dataIndex] ?? 0;
                                        return ` ${ctx.label}: ${ctx.parsed} laporan (${pct}%)`;
                                    },
                                },
                            },
                        },
                    },
                });
            }

            const categoryCanvas = document.getElementById('adminCategoryReportsChart');
            if (categoryCanvas && chartData.categories.labels.length > 0) {
                new window.Chart(categoryCanvas, {
                    type: 'bar',
                    data: {
                        labels: chartData.categories.labels,
                        datasets: [
                            {
                                label: 'Jumlah laporan',
                                data: chartData.categories.counts,
                                backgroundColor: 'rgba(36, 93, 232, 0.78)',
                                hoverBackgroundColor: '#245de8',
                                borderRadius: 6,
                                maxBarThickness: 28,
                            },
                        ],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => `${ctx.parsed.x} laporan`,
                                },
                            },
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    precision: 0,
                                    font: commonFont,
                                    color: '#64748b',
                                },
                                grid: { color: '#eef2f7' },
                            },
                            y: {
                                grid: { display: false },
                                ticks: { font: commonFont, color: '#172b4d' },
                            },
                        },
                    },
                });
            }
        });
    </script>
@endpush
