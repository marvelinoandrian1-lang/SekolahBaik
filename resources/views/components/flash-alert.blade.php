@props([
    'message' => null,
    'type' => 'success',
])

@if ($message)
    <div {{ $attributes->class(['alert', 'sb-flash-alert', 'alert-'.$type]) }} role="alert">
        <span class="sb-flash-icon" aria-hidden="true">
            {{ $type === 'success' ? '✓' : '!' }}
        </span>
        <span>{{ $message }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
