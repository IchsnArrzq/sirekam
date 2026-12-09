<x-layouts.app title="Tambah Diagnosa">
    <x-ui.page-header
        title="Tambah Diagnosa"
        :breadcrumbs="['Diagnosa ICD-10' => route('diagnoses.index'), 'Tambah' => null]"
    />

    <livewire:diagnosis.form />
</x-layouts.app>
