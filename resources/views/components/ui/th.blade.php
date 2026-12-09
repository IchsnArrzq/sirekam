@props([
    'column' => null,
    'sortBy' => null,
    'sortDirection' => 'asc',
])

{{-- Header kolom; isi "column" untuk mengaktifkan sorting via method sort() di WithDataTable. --}}
<th {{ $attributes }}>
    @if ($column)
        <button
            type="button"
            wire:click="sort('{{ $column }}')"
            class="inline-flex items-center gap-1 font-semibold hover:text-base-content"
        >
            {{ $slot }}
            @if ($sortBy === $column)
                <x-ui.icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="size-3.5" />
            @else
                <x-ui.icon name="chevron-up-down" class="size-3.5 opacity-40" />
            @endif
        </button>
    @else
        {{ $slot }}
    @endif
</th>
