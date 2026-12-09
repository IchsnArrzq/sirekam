<x-layouts.app title="Ubah Dokter">
    <x-ui.page-header
        title="Ubah Data Dokter"
        :subtitle="$doctor->name"
        :breadcrumbs="['Dokter' => route('doctors.index'), $doctor->name => route('doctors.show', $doctor), 'Ubah' => null]"
    />

    <livewire:doctor.form :doctor="$doctor" />
</x-layouts.app>
