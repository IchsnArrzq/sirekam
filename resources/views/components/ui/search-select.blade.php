@props([
    'label' => null,
    'hint' => null,
    'required' => false,
    'options' => [],
    'search' => null,
    'selected' => null,
    'placeholder' => 'Pilih...',
    'searchPlaceholder' => 'Ketik untuk mencari...',
    'clearable' => true,
])

{{--
    Select dengan pencarian.
    - Statis : <x-ui.search-select wire:model="polyclinic_id" :options="$polyclinicOptions" />
    - Remote : <x-ui.search-select wire:model="patient_id" search="searchPatients" :selected="$selectedPatient" />
      (method Livewire #[Renderless] mengembalikan list<array{value, label}>)
--}}
@php
    $model = $attributes->wire('model')->value();
    $error = $model ? $errors->first($model) : null;
@endphp

<x-ui.field :label="$label" :required="$required" :error="$error" :hint="$hint">
    {{-- x-data sengaja statis; konfigurasi lewat data-* agar aman saat morph Livewire. --}}
    <div
        x-data="searchSelect"
        x-modelable="value"
        data-options="{{ json_encode($search ? [] : array_values($options)) }}"
        data-selected="{{ json_encode($selected) }}"
        data-search="{{ $search }}"
        data-placeholder="{{ $placeholder }}"
        {{ $attributes->whereStartsWith('wire:model') }}
        {{ $attributes->whereDoesntStartWith('wire:model')->class('relative') }}
        x-on:click.outside="close()"
        x-on:keydown.escape.prevent.stop="close()"
    >
        <button
            type="button"
            x-ref="trigger"
            @class(['input w-full cursor-pointer justify-between text-left', 'input-error' => $error])
            x-on:click="toggle()"
            x-on:keydown.down.prevent="move(1)"
            x-on:keydown.up.prevent="move(-1)"
            aria-haspopup="listbox"
            :aria-expanded="open"
            @if ($label) aria-label="{{ $label }}" @endif
        >
            <span
                class="truncate"
                :class="{ 'text-base-content/50': !label }"
                x-text="label || placeholder"
            >{{ $selected['label'] ?? $placeholder }}</span>

            <span class="flex shrink-0 items-center gap-1">
                @if ($clearable)
                    <span
                        x-show="label"
                        x-cloak
                        role="button"
                        tabindex="-1"
                        class="btn btn-circle btn-ghost btn-xs"
                        x-on:click.stop="clear()"
                        aria-label="Kosongkan pilihan"
                    >
                        <x-ui.icon name="x-mark" class="size-3.5" />
                    </span>
                @endif
                <x-ui.icon name="chevron-up-down" class="size-4 opacity-60" />
            </span>
        </button>

        <div
            x-show="open"
            x-cloak
            x-transition.opacity.duration.100ms
            wire:ignore
            class="absolute z-30 mt-1 w-full rounded-box border border-base-300 bg-base-100 p-2 shadow-lg"
        >
            <label class="input input-sm w-full">
                <x-ui.icon name="magnifying-glass" class="size-4 opacity-60" />
                <input
                    type="text"
                    x-ref="search"
                    x-model="query"
                    class="grow"
                    placeholder="{{ $searchPlaceholder }}"
                    autocomplete="off"
                    x-on:input.debounce.300ms="fetch()"
                    x-on:keydown.down.prevent="move(1)"
                    x-on:keydown.up.prevent="move(-1)"
                    x-on:keydown.enter.prevent="choose(filtered[highlighted])"
                    x-on:keydown.tab="close()"
                />
                <span x-show="loading" class="loading loading-spinner loading-xs"></span>
            </label>

            <ul x-ref="list" role="listbox" class="menu menu-sm mt-2 max-h-60 w-full flex-nowrap overflow-y-auto p-0">
                <template x-for="(option, index) in filtered" :key="option.value">
                    <li role="option" :aria-selected="String(option.value) === String(value)">
                        <button
                            type="button"
                            :data-highlighted="index === highlighted"
                            :class="{ 'bg-primary/10 text-primary': index === highlighted }"
                            x-on:mouseenter="highlighted = index"
                            x-on:click="choose(option)"
                        >
                            <span class="truncate" x-text="option.label"></span>
                            <x-ui.icon
                                name="check"
                                class="ml-auto size-4"
                                x-show="String(option.value) === String(value)"
                            />
                        </button>
                    </li>
                </template>

                <li x-show="!loading && filtered.length === 0" class="menu-disabled">
                    <span>Data tidak ditemukan</span>
                </li>
            </ul>
        </div>
    </div>
</x-ui.field>
