@props([
    'item',
])

@php
    $active = request()->routeIs($item['active']);
@endphp

{{--
    Menu aktif: latar primer lembut + garis penanda di tepi kiri.
    daisyUI memberi [aria-current] gaya neutral + bayangan, jadi ditimpa (shadow-none, bg/text primer).
--}}
<li>
    <a
        href="{{ route($item['route']) }}"
        wire:navigate
        @if ($active) aria-current="page" @endif
        @class([
            'group relative gap-3 px-3 py-2.5 font-medium transition-colors',
            'bg-primary/10 text-primary shadow-none hover:bg-primary/15 before:absolute before:inset-y-2 before:-left-3 before:w-1 before:rounded-r-full before:bg-primary' => $active,
            'text-base-content/70 hover:bg-base-200 hover:text-base-content' => ! $active,
        ])
    >
        <x-ui.icon
            :name="$item['icon']"
            :class="$active ? 'size-5 text-primary' : 'size-5 text-base-content/50 transition-colors group-hover:text-base-content/80'"
        />
        <span class="truncate">{{ $item['label'] }}</span>
    </a>
</li>
