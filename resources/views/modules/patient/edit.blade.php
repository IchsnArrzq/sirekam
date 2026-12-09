<x-layouts.app title="Ubah Pasien">
    <x-ui.page-header
        title="Ubah Data Pasien"
        :subtitle="$patient->name"
        :breadcrumbs="['Pasien' => route('patients.index'), $patient->medical_record_number => route('patients.show', $patient), 'Ubah' => null]"
    />

    <livewire:patient.form :patient="$patient" />
</x-layouts.app>
