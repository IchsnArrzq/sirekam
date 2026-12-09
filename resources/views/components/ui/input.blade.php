@props([
    'label' => null,
    'hint' => null,
    'required' => false,
    'icon' => null,
    'suffix' => null,
    'type' => 'text',
])

@php
    $model = $attributes->wire('model')->value();
    $error = $model ? $errors->first($model) : null;
@endphp

<x-ui.field :label="$label" :required="$required" :error="$error" :hint="$hint">
    <label @class(['input w-full', 'input-error' => $error])>
        @if ($icon)
            <x-ui.icon :name="$icon" class="size-4 opacity-60" />
        @endif

        <input
            type="{{ $type }}"
            {{ $attributes->merge(['aria-label' => $label])->class('grow') }}
            @if ($error) aria-invalid="true" @endif
        />

        @if ($suffix)
            <span class="text-sm text-base-content/60">{{ $suffix }}</span>
        @endif
    </label>
</x-ui.field>
