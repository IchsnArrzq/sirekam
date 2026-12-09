<x-layouts.app title="Rekam Medis">
    <x-ui.page-header
        title="Rekam Medis"
        subtitle="Catatan pemeriksaan pasien dengan format SOAP."
        :breadcrumbs="['Rekam Medis' => null]"
    >
        @can('medical-record.create')
            <x-slot:actions>
                <x-ui.button :href="route('medical-records.create')" icon="plus">Isi Rekam Medis</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:medical-record.table />
</x-layouts.app>
