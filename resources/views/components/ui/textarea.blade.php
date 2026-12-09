@props([
    'label' => null,
    'hint' => null,
    'required' => false,
    'rows' => 3,
])

@php
    $model = $attributes->wire('model')->value();
    $error = $model ? $errors->first($model) : null;
@endphp

<x-ui.field :label="$label" :required="$required" :error="$error" :hint="$hint">
    <textarea
        rows="{{ $rows }}"
        {{ $attributes->merge(['aria-label' => $label])->class(['textarea w-full', 'textarea-error' => $error]) }}
        @if ($error) aria-invalid="true" @endif
    ></textarea>
</x-ui.field>
