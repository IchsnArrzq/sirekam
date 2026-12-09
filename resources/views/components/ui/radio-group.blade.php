@props([
    'label' => null,
    'hint' => null,
    'required' => false,
    'options' => [],
])

{{-- $options: list<array{value: string|int, label: string}> --}}
@php
    $model = $attributes->wire('model')->value();
    $error = $model ? $errors->first($model) : null;
@endphp

<x-ui.field :label="$label" :required="$required" :error="$error" :hint="$hint">
    <div class="flex min-h-10 flex-wrap items-center gap-x-6 gap-y-2" role="radiogroup">
        @foreach ($options as $option)
            <label class="flex cursor-pointer items-center gap-2 text-sm">
                <input
                    type="radio"
                    value="{{ $option['value'] }}"
                    {{ $attributes->class(['radio radio-sm radio-primary', 'radio-error' => $error]) }}
                />
                <span>{{ $option['label'] }}</span>
            </label>
        @endforeach
    </div>
</x-ui.field>
