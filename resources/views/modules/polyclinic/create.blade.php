<x-layouts.app title="Tambah Poliklinik">
    <x-ui.page-header
        title="Tambah Poliklinik"
        :breadcrumbs="['Poliklinik' => route('polyclinics.index'), 'Tambah' => null]"
    />

    <livewire:polyclinic.form />
</x-layouts.app>
