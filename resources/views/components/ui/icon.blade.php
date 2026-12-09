@props(['name'])

{{-- Heroicons outline. Contoh: <x-ui.icon name="users" class="size-5" /> --}}
<x-dynamic-component
    :component="'heroicon-o-'.$name"
    {{ $attributes->merge(['class' => 'shrink-0', 'aria-hidden' => 'true']) }}
/>
