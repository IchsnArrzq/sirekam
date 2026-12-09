<x-layouts.app title="Pasien">
    <x-ui.page-header
        title="Data Pasien"
        subtitle="Kelola identitas dan nomor rekam medis pasien."
        :breadcrumbs="['Pasien' => null]"
    >
        @can('patient.create')
            <x-slot:actions>
                <x-ui.button :href="route('patients.create')" icon="plus">Tambah Pasien</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:patient.table />
</x-layouts.app>
