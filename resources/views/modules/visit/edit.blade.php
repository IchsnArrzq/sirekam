<x-layouts.app title="Ubah Kunjungan">
    <x-ui.page-header
        title="Ubah Kunjungan"
        :subtitle="$visit->visit_number"
        :breadcrumbs="['Kunjungan' => route('visits.index'), $visit->visit_number => route('visits.show', $visit), 'Ubah' => null]"
    />

    <livewire:visit.form :visit="$visit" />
</x-layouts.app>
