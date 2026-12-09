@props([
    'label' => null,
    'required' => false,
    'error' => null,
    'hint' => null,
])

{{-- Pembungkus label + pesan error/hint yang dipakai semua input form. --}}
{{-- min-w-0: fieldset bawaan browser ber-min-width min-content sehingga meluber di grid. --}}
<fieldset {{ $attributes->class('fieldset min-w-0 py-0') }}>
    @if ($label)
        <legend class="fieldset-legend">
            {{ $label }}
            @if ($required)
                <span class="text-error" aria-hidden="true">*</span>
            @endif
        </legend>
    @endif

    {{ $slot }}

    @if ($error)
        <p class="label text-error whitespace-normal">{{ $error }}</p>
    @elseif ($hint)
        <p class="label whitespace-normal">{{ $hint }}</p>
    @endif
</fieldset>
