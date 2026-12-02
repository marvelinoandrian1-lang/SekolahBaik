@props(['status'])

<span {{ $attributes->class(['sb-status-badge', $status->badgeClass()]) }}>
    <span aria-hidden="true">●</span>
    {{ $status->label() }}
</span>
