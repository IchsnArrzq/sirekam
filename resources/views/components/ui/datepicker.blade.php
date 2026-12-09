@props([
    'label' => null,
    'hint' => null,
    'required' => false,
    'enableTime' => false,
    'minDate' => null,
    'maxDate' => null,
    'placeholder' => null,
    'size' => null,
])

{{--
    Datepicker (flatpickr). Nilai wire:model: "Y-m-d" atau "Y-m-d H:i" bila enable-time.
    <x-ui.datepicker wire:model="birth_date" label="Tanggal Lahir" max-date="today" />
--}}
@php
    $model = $attributes->wire('model')->value();
    $error = $model ? $errors->first($model) : null;
    $placeholder ??= $enableTime ? 'dd/mm/yyyy hh:mm' : 'dd/mm/yyyy';
@endphp

<x-ui.field :label="$label" :required="$required" :error="$error" :hint="$hint">
    <div
        x-data="datepicker({
            enableTime: @js((bool) $enableTime),
            minDate: @js($minDate),
            maxDate: @js($maxDate),
        })"
        x-modelable="value"
        {{ $attributes->whereStartsWith('wire:model') }}
    >
        <label @class([
            'input w-full',
            'input-sm' => $size === 'sm',
            'input-error' => $error,
        ])>
            <x-ui.icon name="calendar-days" class="size-4 opacity-60" />
            <input
                type="text"
                x-ref="input"
                wire:ignore
                class="grow"
                placeholder="{{ $placeholder }}"
                autocomplete="off"
                {{ $attributes->whereDoesntStartWith('wire:model')->merge(['aria-label' => $label]) }}
            />
            <button
                type="button"
                x-show="value"
                x-cloak
                class="btn btn-circle btn-ghost btn-xs"
                x-on:click="clear()"
                aria-label="Kosongkan tanggal"
            >
                <x-ui.icon name="x-mark" class="size-3.5" />
            </button>
        </label>
    </div>
</x-ui.field>
