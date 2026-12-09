<x-layouts.app title="Dokter">
    <x-ui.page-header
        title="Dokter"
        subtitle="Master data dokter dan poliklinik tempat praktik."
        :breadcrumbs="['Dokter' => null]"
    >
        @can('doctor.create')
            <x-slot:actions>
                <x-ui.button :href="route('doctors.create')" icon="plus">Tambah Dokter</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:doctor.table />
</x-layouts.app>
