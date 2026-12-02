@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <main class="sb-login-layout">
        <section class="sb-login-hero" aria-label="Tentang sekolahbaik">
            <div class="sb-login-hero-content">
                <a class="sb-login-brand" href="{{ route('root') }}">sekolahbaik</a>
                <p class="sb-login-eyebrow">RUANG PEDULI SEKOLAH</p>
                <h1>Sekolah nyaman.<br>Belajar lebih tenang.</h1>
                <p class="sb-login-intro">Satu laporan kecil darimu, langkah besar untuk lingkungan belajar yang lebih baik.</p>
                <ol class="sb-login-steps" aria-label="Tahapan pengaduan">
                    <li><span>01</span> Laporkan</li>
                    <li><span>02</span> Kami tangani</li>
                    <li><span>03</span> Selesai</li>
                </ol>
                <p class="sb-login-school">{{ config('app.school_name') }}</p>
            </div>
        </section>

        <section class="sb-login-panel">
            <div class="sb-login-form-wrap">
                <p class="sb-login-form-eyebrow">SELAMAT DATANG KEMBALI</p>
                <h2>Masuk ke sekolahbaik</h2>
                <p class="sb-login-subtitle">Sistem Pengaduan Fasilitas Sekolah</p>

                <x-flash-alert :message="session('success')" />

                <div class="sb-login-tabs" role="tablist" aria-label="Pilihan tampilan masuk">
                    <button class="sb-login-tab" type="button" role="tab" aria-selected="true" data-login-tab="student">
                        Siswa
                    </button>
                    <button class="sb-login-tab" type="button" role="tab" aria-selected="false" data-login-tab="staff">
                        Guru &amp; Petugas
                    </button>
                </div>

                <form method="POST" action="{{ route('login.store') }}" data-login-form>
                    @csrf
                    <input type="hidden" name="login_mode" value="{{ old('login_mode', 'student') }}" data-login-mode>

                    <x-form-field
                        name="email"
                        label="Email"
                        type="email"
                        autocomplete="username"
                        placeholder="nama@sekolah.sch.id"
                        required
                    />

                    <x-form-field
                        name="password"
                        label="Kata sandi"
                        type="password"
                        autocomplete="current-password"
                        required
                    />

                    <p class="sb-login-help" data-login-help>
                        Gunakan akun yang diberikan oleh sekolah.
                    </p>

                    <button class="btn sb-button-primary sb-login-submit" type="submit">
                        <span data-login-submit>Masuk sebagai siswa</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <aside class="sb-login-assistance">
                    <strong>Butuh bantuan masuk?</strong>
                    <p>Hubungi wali kelas atau bagian tata usaha untuk bantuan akun.</p>
                </aside>

                <p class="sb-login-security">Akses aman untuk warga sekolah.</p>
            </div>
        </section>
    </main>
@endsection
