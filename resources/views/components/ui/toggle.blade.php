@props([
    'label' => null,
    'text' => null,
    'hint' => null,
])

@php
    $model = $attributes->wire('model')->value();
    $error = $model ? $errors->first($model) : null;
@endphp

<x-ui.field :label="$label" :error="$error" :hint="$hint">
    <label class="flex w-fit cursor-pointer items-center gap-3 py-2 text-sm">
        <input type="checkbox" {{ $attributes->class('toggle toggle-primary') }} />
        @if ($text)
            <span>{{ $text }}</span>
        @endif
    </label>
</x-ui.field>
