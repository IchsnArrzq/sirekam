<x-layouts.app title="Tambah Dokter">
    <x-ui.page-header
        title="Tambah Dokter"
        :breadcrumbs="['Dokter' => route('doctors.index'), 'Tambah' => null]"
    />

    <livewire:doctor.form />
</x-layouts.app>
