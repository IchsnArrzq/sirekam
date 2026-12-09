<x-layouts.app title="Tambah Pasien">
    <x-ui.page-header
        title="Tambah Pasien"
        subtitle="Daftarkan pasien baru untuk mendapatkan nomor rekam medis."
        :breadcrumbs="['Pasien' => route('patients.index'), 'Tambah' => null]"
    />

    <livewire:patient.form />
</x-layouts.app>
