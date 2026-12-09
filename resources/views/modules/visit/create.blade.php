<x-layouts.app title="Daftarkan Kunjungan">
    <x-ui.page-header
        title="Daftarkan Kunjungan"
        subtitle="Pasien akan masuk antrean dengan status Menunggu."
        :breadcrumbs="['Kunjungan' => route('visits.index'), 'Daftar' => null]"
    />

    <livewire:visit.form :patient-id="$patientId" />
</x-layouts.app>
