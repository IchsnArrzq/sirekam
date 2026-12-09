@props([
    'title',
    'value',
    'icon',
    'description' => null,
    'color' => 'primary',
])

<div {{ $attributes->class('card border border-base-300 bg-base-100 shadow-sm') }}>
    <div class="card-body flex-row items-center gap-4 p-5">
        <div @class([
            'grid size-12 shrink-0 place-items-center rounded-box',
            match ($color) {
                'success' => 'bg-success/10 text-success',
                'warning' => 'bg-warning/10 text-warning',
                'info' => 'bg-info/10 text-info',
                default => 'bg-primary/10 text-primary',
            },
        ])>
            <x-ui.icon :name="$icon" class="size-6" />
        </div>
        <div class="min-w-0">
            <p class="text-sm text-base-content/60">{{ $title }}</p>
            <p class="text-2xl font-semibold tabular-nums">{{ $value }}</p>
            @if ($description)
                <p class="text-xs text-base-content/50">{{ $description }}</p>
            @endif
        </div>
    </div>
</div>
