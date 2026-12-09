<x-layouts.app title="Isi Rekam Medis">
    <x-ui.page-header
        title="Isi Rekam Medis"
        subtitle="Kunjungan otomatis ditandai Selesai setelah rekam medis disimpan."
        :breadcrumbs="['Rekam Medis' => route('medical-records.index'), 'Isi' => null]"
    />

    <livewire:medical-record.form :visit-id="$visitId" />
</x-layouts.app>
