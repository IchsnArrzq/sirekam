<x-layouts.app title="Ubah Diagnosa">
    <x-ui.page-header
        title="Ubah Diagnosa"
        :subtitle="$diagnosis->displayName()"
        :breadcrumbs="['Diagnosa ICD-10' => route('diagnoses.index'), $diagnosis->code => route('diagnoses.show', $diagnosis), 'Ubah' => null]"
    />

    <livewire:diagnosis.form :diagnosis="$diagnosis" />
</x-layouts.app>
