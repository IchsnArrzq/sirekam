@props([
    'columns' => 2,
])

{{-- Daftar detail (halaman show). Isi dengan <x-ui.detail-item>. columns: 1 | 2 | 3 | 4 --}}
<dl {{ $attributes->class([
    'grid gap-x-6 gap-y-5',
    match ((int) $columns) {
        1 => 'grid-cols-1',
        3 => 'sm:grid-cols-2 lg:grid-cols-3',
        4 => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2',
    },
]) }}>
    {{ $slot }}
</dl>
