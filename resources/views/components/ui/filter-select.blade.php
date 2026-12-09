@props([
    'options' => [],
    'placeholder' => 'Semua',
])

{{-- Select ringkas untuk filter di toolbar tabel. --}}
<select {{ $attributes->class('select select-sm w-auto min-w-36') }}>
    <option value="">{{ $placeholder }}</option>
    @foreach ($options as $option)
        <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
    @endforeach
</select>
