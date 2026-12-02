@props([
    'title',
    'subtitle' => null,
])

<header class="sb-page-header">
    <div>
        <h1>{{ $title }}</h1>
        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</header>
