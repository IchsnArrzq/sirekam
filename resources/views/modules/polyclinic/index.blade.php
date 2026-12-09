<x-layouts.app title="Poliklinik">
    <x-ui.page-header
        title="Poliklinik"
        subtitle="Master data unit pelayanan rawat jalan."
        :breadcrumbs="['Poliklinik' => null]"
    >
        @can('polyclinic.create')
            <x-slot:actions>
                <x-ui.button :href="route('polyclinics.create')" icon="plus">Tambah Poliklinik</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:polyclinic.table />
</x-layouts.app>
