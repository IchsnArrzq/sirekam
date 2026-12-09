@props([
    'type' => 'info',
])

<div role="alert" {{ $attributes->class([
    'alert alert-soft',
    match ($type) {
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'error' => 'alert-error',
        default => 'alert-info',
    },
]) }}>
    <x-ui.icon
        :name="match ($type) {
            'success' => 'check-circle',
            'warning', 'error' => 'exclamation-triangle',
            default => 'information-circle',
        }"
        class="size-5"
    />
    <div class="text-sm">{{ $slot }}</div>
</div>
