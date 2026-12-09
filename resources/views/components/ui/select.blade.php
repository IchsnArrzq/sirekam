@props([
    'label' => null,
    'hint' => null,
    'required' => false,
    'options' => [],
    'placeholder' => null,
    'size' => null,
])

{{-- Select native. $options: list<array{value: string|int, label: string}> --}}
@php
    $model = $attributes->wire('model')->value();
    $error = $model ? $errors->first($model) : null;
@endphp

<x-ui.field :label="$label" :required="$required" :error="$error" :hint="$hint">
    <select {{ $attributes->merge(['aria-label' => $label])->class([
        'select w-full',
        'select-sm' => $size === 'sm',
        'select-error' => $error,
    ]) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $option)
            <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
        @endforeach
    </select>
</x-ui.field>
