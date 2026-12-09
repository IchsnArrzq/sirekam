<x-layouts.app :title="$patient->name">
    <x-ui.page-header
        :title="$patient->name"
        :subtitle="'Nomor rekam medis '.$patient->medical_record_number"
        :breadcrumbs="['Pasien' => route('patients.index'), $patient->medical_record_number => null]"
    >
        <x-slot:actions>
            @can('visit.create')
                <x-ui.button :href="route('visits.create', ['patient' => $patient->id])" icon="calendar-days">Daftarkan Kunjungan</x-ui.button>
            @endcan
            @can('patient.update')
                <x-ui.button :href="route('patients.edit', $patient)" variant="secondary" icon="pencil-square">Ubah</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card title="Identitas Pasien">
        <x-ui.detail-list :columns="3">
            <x-ui.detail-item label="No. Rekam Medis"><span class="font-mono">{{ $patient->medical_record_number }}</span></x-ui.detail-item>
            <x-ui.detail-item label="NIK">{{ $patient->nik }}</x-ui.detail-item>
            <x-ui.detail-item label="Nomor BPJS">{{ $patient->bpjs_number }}</x-ui.detail-item>
            <x-ui.detail-item label="Jenis Kelamin">{{ $patient->gender->label() }}</x-ui.detail-item>
            <x-ui.detail-item label="Tempat, Tanggal Lahir">
                {{ $patient->birth_place ? $patient->birth_place.', ' : '' }}{{ $patient->birth_date->translatedFormat('d F Y') }} ({{ $patient->age }} tahun)
            </x-ui.detail-item>
            <x-ui.detail-item label="Golongan Darah">{{ $patient->blood_type?->label() }}</x-ui.detail-item>
            <x-ui.detail-item label="Telepon">{{ $patient->phone }}</x-ui.detail-item>
            <x-ui.detail-item label="Alamat" class="sm:col-span-2">{{ $patient->address }}</x-ui.detail-item>
        </x-ui.detail-list>
    </x-ui.card>

    @can('visit.view')
        <section class="space-y-3">
            <h2 class="text-lg font-semibold">Riwayat Kunjungan</h2>
            <livewire:visit.table :patient-id="$patient->id" />
        </section>
    @endcan

    @can('medical-record.view')
        <section class="space-y-3">
            <h2 class="text-lg font-semibold">Riwayat Rekam Medis</h2>
            <livewire:medical-record.table :patient-id="$patient->id" />
        </section>
    @endcan
</x-layouts.app>
