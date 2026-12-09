<x-layouts.app title="Dashboard">
    <x-ui.page-header
        :title="'Selamat datang, '.auth()->user()->name"
        subtitle="Ringkasan pelayanan rekam medis hari ini."
    />

    <livewire:dashboard.overview />
</x-layouts.app>
