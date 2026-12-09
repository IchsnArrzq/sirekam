{{-- Tabel data. Slot "head" berisi <x-ui.th>, slot default berisi <tr>. --}}
<div class="overflow-x-auto">
    <table {{ $attributes->class('table') }}>
        <thead>
            <tr class="text-base-content/70">
                {{ $head }}
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
