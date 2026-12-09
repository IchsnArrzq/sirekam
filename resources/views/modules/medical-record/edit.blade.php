<x-layouts.app title="Ubah Rekam Medis">
    <x-ui.page-header
        title="Ubah Rekam Medis"
        :breadcrumbs="['Rekam Medis' => route('medical-records.index'), 'Detail' => route('medical-records.show', $medicalRecord), 'Ubah' => null]"
    />

    <livewire:medical-record.form :medical-record="$medicalRecord" />
</x-layouts.app>
