<x-layouts.app title="Ubah Poliklinik">
    <x-ui.page-header
        title="Ubah Poliklinik"
        :subtitle="$polyclinic->name"
        :breadcrumbs="['Poliklinik' => route('polyclinics.index'), $polyclinic->code => route('polyclinics.show', $polyclinic), 'Ubah' => null]"
    />

    <livewire:polyclinic.form :polyclinic="$polyclinic" />
</x-layouts.app>
