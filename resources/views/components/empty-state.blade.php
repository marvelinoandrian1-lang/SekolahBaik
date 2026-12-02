@props([
    'icon' => 'bi-inbox',
    'title' => 'Belum ada data',
    'description' => null,
])

<section {{ $attributes->class(['sb-empty-state']) }}>
    <i class="bi {{ $icon }}" aria-hidden="true"></i>
    <h2>{{ $title }}</h2>
    @if ($description)
        <p>{{ $description }}</p>
    @endif
    {{ $slot }}
</section>
