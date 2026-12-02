@props(['status', 'title', 'message'])

<main class="sb-error-page">
    <section class="sb-error-card" aria-labelledby="error-title">
        <a class="sb-login-brand sb-error-brand" href="{{ route('root') }}">sekolahbaik</a>
        <p class="sb-error-code">{{ $status }}</p>
        <h1 id="error-title">{{ $title }}</h1>
        <p class="sb-error-message">{{ $message }}</p>
        <a class="btn sb-button-primary" href="{{ route('root') }}">Kembali ke beranda</a>
    </section>
</main>
