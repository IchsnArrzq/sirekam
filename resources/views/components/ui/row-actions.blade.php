@props([
    'module',
    'show' => null,
    'edit' => null,
    'deleteId' => null,
])

{{-- Aksi baris tabel, tampil sesuai permission "{module}.view|update|delete". Slot untuk aksi tambahan. --}}
<div class="flex items-center justify-end gap-1">
    {{ $slot }}

    @if ($show)
        @can("{$module}.view")
            <a href="{{ $show }}" wire:navigate class="btn btn-square btn-ghost btn-sm" title="Detail" aria-label="Detail">
                <x-ui.icon name="eye" class="size-4" />
            </a>
        @endcan
    @endif

    @if ($edit)
        @can("{$module}.update")
            <a href="{{ $edit }}" wire:navigate class="btn btn-square btn-ghost btn-sm" title="Ubah" aria-label="Ubah">
                <x-ui.icon name="pencil-square" class="size-4" />
            </a>
        @endcan
    @endif

    @if ($deleteId)
        @can("{$module}.delete")
            <button
                type="button"
                wire:click="confirmDelete({{ $deleteId }})"
                class="btn btn-square btn-ghost btn-sm text-error"
                title="Hapus"
                aria-label="Hapus"
            >
                <x-ui.icon name="trash" class="size-4" />
            </button>
        @endcan
    @endif
</div>
