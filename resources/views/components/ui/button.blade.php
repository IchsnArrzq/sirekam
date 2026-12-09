@props([
    'variant' => 'primary',
    'size' => null,
    'href' => null,
    'icon' => null,
    'type' => 'button',
    'loading' => null,
])

{{--
    Tombol / link konsisten.
    variant: primary | secondary | ghost | danger | soft
    loading: nama action Livewire untuk menampilkan spinner (wire:target)
--}}
@php
    $classes = [
        'btn',
        match ($variant) {
            'primary' => 'btn-primary',
            'secondary' => 'btn-outline',
            'ghost' => 'btn-ghost',
            'danger' => 'btn-error',
            'soft' => 'btn-soft btn-primary',
            default => '',
        },
        match ($size) {
            'xs' => 'btn-xs',
            'sm' => 'btn-sm',
            'lg' => 'btn-lg',
            default => '',
        },
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" wire:navigate {{ $attributes->class($classes) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" class="size-4" />
        @endif
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->class($classes) }}
        @if ($loading) wire:loading.attr="disabled" wire:target="{{ $loading }}" @endif
    >
        @if ($loading)
            <span wire:loading wire:target="{{ $loading }}" class="loading loading-spinner loading-sm"></span>
        @endif

        @if ($icon && $loading)
            <span wire:loading.remove wire:target="{{ $loading }}" class="inline-flex">
                <x-ui.icon :name="$icon" class="size-4" />
            </span>
        @elseif ($icon)
            <x-ui.icon :name="$icon" class="size-4" />
        @endif
        {{ $slot }}
    </button>
@endif
