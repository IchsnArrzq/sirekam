<x-layouts.app title="Kunjungan">
    <x-ui.page-header
        title="Kunjungan Pasien"
        subtitle="Pendaftaran dan antrean pemeriksaan pasien per poliklinik."
        :breadcrumbs="['Kunjungan' => null]"
    >
        @can('visit.create')
            <x-slot:actions>
                <x-ui.button :href="route('visits.create')" icon="plus">Daftarkan Kunjungan</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:visit.table />
</x-layouts.app>
