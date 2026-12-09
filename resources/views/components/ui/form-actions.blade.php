@props([
    'cancel',
    'submitLabel' => 'Simpan',
    'target' => 'save',
])

<div {{ $attributes->class('flex items-center justify-end gap-2') }}>
    <a href="{{ $cancel }}" wire:navigate class="btn btn-ghost">Batal</a>
    <x-ui.button type="submit" icon="check" :loading="$target">{{ $submitLabel }}</x-ui.button>
</div>
