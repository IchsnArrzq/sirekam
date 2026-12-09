<x-layouts.app title="Diagnosa ICD-10">
    <x-ui.page-header
        title="Diagnosa ICD-10"
        subtitle="Master kode diagnosa untuk pengisian asesmen rekam medis."
        :breadcrumbs="['Diagnosa ICD-10' => null]"
    >
        @can('diagnosis.create')
            <x-slot:actions>
                <x-ui.button :href="route('diagnoses.create')" icon="plus">Tambah Diagnosa</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:diagnosis.table />
</x-layouts.app>
