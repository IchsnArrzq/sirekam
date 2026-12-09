@props([
    'title' => null,
    'subtitle' => null,
    'flush' => false,
])

{{-- flush: tanpa padding body, untuk tabel. Slot opsional: actions --}}
<section {{ $attributes->class('card border border-base-300 bg-base-100 shadow-sm') }}>
    @if ($title || isset($actions))
        <header class="flex flex-wrap items-start justify-between gap-3 border-b border-base-300 px-5 py-4">
            <div class="min-w-0">
                <h2 class="font-semibold">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="text-sm text-base-content/60">{{ $subtitle }}</p>
                @endif
            </div>

            @isset($actions)
                <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['card-body gap-4 p-5' => ! $flush])>
        {{ $slot }}
    </div>
</section>
