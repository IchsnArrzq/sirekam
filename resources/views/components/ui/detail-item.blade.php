@props([
    'label',
])

<div {{ $attributes }}>
    <dt class="text-xs font-medium uppercase tracking-wide text-base-content/50">{{ $label }}</dt>
    <dd class="mt-1 text-sm whitespace-pre-line">
        @if ($slot->hasActualContent())
            {{ $slot }}
        @else
            <span class="text-base-content/40">-</span>
        @endif
    </dd>
</div>
