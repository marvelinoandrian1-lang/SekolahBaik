<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') · sekolahbaik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/sekolahbaik.css') }}" rel="stylesheet">
</head>
<body class="sb-app-body" data-user-role="{{ auth()->user()->role->name }}">
    @php
        $roleName = auth()->user()->role->name;
        $roomLabels = [
            'Siswa' => 'RUANG SISWA',
            'Guru' => 'RUANG GURU',
            'Petugas Sarpras' => 'RUANG PETUGAS',
            'Admin' => 'RUANG ADMIN',
        ];
        $menuGroups = [
            'Siswa' => [
                ['label' => 'Beranda', 'icon' => 'bi-grid-1x2', 'route' => 'dashboard', 'active' => 'dashboard'],
                ['label' => 'Laporan saya', 'icon' => 'bi-list-ul', 'route' => 'reports.mine.index', 'active' => 'reports.mine.*'],
                ['label' => 'Buat pengaduan', 'icon' => 'bi-plus-lg', 'route' => 'reports.create', 'active' => 'reports.create'],
            ],
            'Guru' => [
                ['label' => 'Beranda', 'icon' => 'bi-grid-1x2', 'route' => 'dashboard', 'active' => 'dashboard'],
                ['label' => 'Laporan saya', 'icon' => 'bi-list-ul', 'route' => 'reports.mine.index', 'active' => 'reports.mine.*'],
                ['label' => 'Buat pengaduan', 'icon' => 'bi-plus-lg', 'route' => 'reports.create', 'active' => 'reports.create'],
                ['label' => 'Laporan ruangan', 'icon' => 'bi-building', 'route' => 'guru.rooms.reports.index', 'active' => 'guru.rooms.reports.*'],
            ],
            'Petugas Sarpras' => [
                ['label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'route' => 'petugas.dashboard', 'active' => 'petugas.dashboard'],
                ['label' => 'Semua laporan', 'icon' => 'bi-list-ul', 'route' => 'petugas.reports.index', 'active' => 'petugas.reports.*'],
            ],
            'Admin' => [
                ['label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                ['label' => 'Semua laporan', 'icon' => 'bi-list-ul', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*'],
                ['label' => 'Akun', 'icon' => 'bi-people', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                ['label' => 'Kategori', 'icon' => 'bi-tags', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*'],
                ['label' => 'Gedung', 'icon' => 'bi-buildings', 'route' => 'admin.buildings.index', 'active' => 'admin.buildings.*'],
                ['label' => 'Rayon', 'icon' => 'bi-diagram-3', 'route' => 'admin.rayons.index', 'active' => 'admin.rayons.*'],
                ['label' => 'Ruangan', 'icon' => 'bi-door-open', 'route' => 'admin.rooms.index', 'active' => 'admin.rooms.*'],
                ['label' => 'Barang', 'icon' => 'bi-box-seam', 'route' => 'admin.items.index', 'active' => 'admin.items.*'],
            ],
        ];
        $menuItems = $menuGroups[$roleName] ?? [];
    @endphp

    <div class="sb-app-shell">
        <aside class="sb-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
            <div class="offcanvas-header sb-sidebar-mobile-header">
                <a class="sb-brand" href="{{ route('root') }}" id="appSidebarLabel">sekolahbaik</a>
                <button class="btn-close" type="button" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Tutup menu"></button>
            </div>
            <div class="offcanvas-body sb-sidebar-body">
                <a class="sb-brand d-none d-lg-inline-flex" href="{{ route('root') }}">sekolahbaik</a>
                <p class="sb-brand-tagline">Fasilitas terawat, belajar nyaman.</p>
                <div class="sb-role-label">{{ $roomLabels[$roleName] ?? 'RUANG SEKOLAH' }}</div>
                <div class="sb-sidebar-divider"></div>

                <nav class="sb-nav" aria-label="Menu utama">
                    @foreach ($menuItems as $item)
                        @if (\Illuminate\Support\Facades\Route::has($item['route']))
                            <a class="sb-nav-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}"
                               href="{{ route($item['route']) }}"
                               @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                                <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>

                <div class="sb-sidebar-prompt">
                    <strong>Sekolah nyaman, mulai dari kita.</strong>
                    <p>Laporkan kerusakan agar segera ditangani.</p>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="sb-logout-form">
                    @csrf
                    <button class="sb-logout-button" type="submit">
                        <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="sb-main">
            <header class="sb-topbar">
                <button class="btn sb-mobile-menu-button d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <span class="sb-topbar-title">Sistem Pengaduan Fasilitas Sekolah</span>
                <span class="sb-user-label">{{ $roleName }} <span aria-hidden="true">/</span> {{ auth()->user()->name }}</span>
            </header>

            <main class="sb-main-content">
                <x-flash-alert :message="session('success')" />
                @yield('content')

                <footer class="sb-footer">
                    <span>© {{ now()->year }} sekolahbaik · {{ config('app.school_name') }}</span>
                    <span>Bersama merawat ruang belajar.</span>
                </footer>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('js/sekolahbaik.js') }}"></script>
</body>
</html>
