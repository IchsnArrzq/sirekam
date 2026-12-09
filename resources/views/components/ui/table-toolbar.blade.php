@props([
    'searchPlaceholder' => 'Cari...',
])

{{-- Toolbar tabel: pencarian, slot filter, dan jumlah baris. Terikat ke WithDataTable. --}}
<div class="flex flex-col gap-3 border-b border-base-300 p-4 lg:flex-row lg:items-center lg:justify-between">
    <label class="input input-sm w-full lg:max-w-xs">
        <x-ui.icon name="magnifying-glass" class="size-4 opacity-60" />
        <input
            type="search"
            wire:model.live.debounce.400ms="search"
            class="grow"
            placeholder="{{ $searchPlaceholder }}"
            aria-label="Cari"
        />
        <span wire:loading wire:target="search" class="loading loading-spinner loading-xs"></span>
    </label>

    <div class="flex flex-wrap items-center gap-2">
        {{ $slot }}

        <select wire:model.live="perPage" class="select select-sm w-20" aria-label="Jumlah baris per halaman">
            @foreach (\App\DTOs\ListQueryData::PER_PAGE_OPTIONS as $size)
                <option value="{{ $size }}">{{ $size }}</option>
            @endforeach
        </select>
    </div>
</div>
