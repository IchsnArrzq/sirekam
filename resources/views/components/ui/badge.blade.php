@props([
    'color' => 'neutral',
])

{{-- color: neutral | primary | success | warning | error | info --}}
<span {{ $attributes->class([
    'badge badge-soft badge-sm whitespace-nowrap',
    match ($color) {
        'primary' => 'badge-primary',
        'success' => 'badge-success',
        'warning' => 'badge-warning',
        'error' => 'badge-error',
        'info' => 'badge-info',
        default => 'badge-neutral',
    },
]) }}>{{ $slot }}</span>
