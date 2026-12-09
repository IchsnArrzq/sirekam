@php
    $visit = $medicalRecord->visit;
    $patient = $visit->patient;
@endphp

<x-layouts.app title="Rekam Medis">
    <x-ui.page-header
        :title="'Rekam Medis · '.$patient->name"
        :subtitle="'Diperiksa '.$medicalRecord->examined_at->translatedFormat('l, d F Y H:i')"
        :breadcrumbs="['Rekam Medis' => route('medical-records.index'), $visit->visit_number => null]"
    >
        <x-slot:actions>
            <x-ui.button variant="secondary" icon="printer" onclick="window.print()">Cetak</x-ui.button>
            @can('medical-record.update')
                <x-ui.button :href="route('medical-records.edit', $medicalRecord)" icon="pencil-square">Ubah</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-ui.card title="S — Subjektif">
                <x-ui.detail-list :columns="1">
                    <x-ui.detail-item label="Anamnesis">{{ $medicalRecord->subjective }}</x-ui.detail-item>
                </x-ui.detail-list>
            </x-ui.card>

            <x-ui.card title="O — Objektif">
                <x-ui.detail-list :columns="3">
                    <x-ui.detail-item label="Tekanan Darah">{{ $medicalRecord->blood_pressure ? $medicalRecord->blood_pressure.' mmHg' : '' }}</x-ui.detail-item>
                    <x-ui.detail-item label="Nadi">{{ $medicalRecord->pulse ? $medicalRecord->pulse.' x/menit' : '' }}</x-ui.detail-item>
                    <x-ui.detail-item label="Pernapasan">{{ $medicalRecord->respiratory_rate ? $medicalRecord->respiratory_rate.' x/menit' : '' }}</x-ui.detail-item>
                    <x-ui.detail-item label="Suhu">{{ $medicalRecord->temperature ? $medicalRecord->temperature.' °C' : '' }}</x-ui.detail-item>
                    <x-ui.detail-item label="Berat / Tinggi">
                        {{ $medicalRecord->weight ? $medicalRecord->weight.' kg' : '' }}{{ $medicalRecord->weight && $medicalRecord->height ? ' / ' : '' }}{{ $medicalRecord->height ? $medicalRecord->height.' cm' : '' }}
                    </x-ui.detail-item>
                    <x-ui.detail-item label="IMT">{{ $medicalRecord->body_mass_index }}</x-ui.detail-item>
                    <x-ui.detail-item label="Pemeriksaan Fisik" class="col-span-full">{{ $medicalRecord->objective }}</x-ui.detail-item>
                </x-ui.detail-list>
            </x-ui.card>

            <x-ui.card title="A — Asesmen">
                <x-ui.detail-list :columns="1">
                    <x-ui.detail-item label="Diagnosa Utama (ICD-10)">
                        <x-ui.badge color="primary" class="font-mono">{{ $medicalRecord->diagnosis->code }}</x-ui.badge>
                        {{ $medicalRecord->diagnosis->name }}
                    </x-ui.detail-item>
                    <x-ui.detail-item label="Catatan Asesmen">{{ $medicalRecord->assessment }}</x-ui.detail-item>
                </x-ui.detail-list>
            </x-ui.card>

            <x-ui.card title="P — Plan">
                <x-ui.detail-list :columns="1">
                    <x-ui.detail-item label="Rencana / Terapi">{{ $medicalRecord->plan }}</x-ui.detail-item>
                </x-ui.detail-list>
            </x-ui.card>
        </div>

        <aside class="space-y-6">
            <x-ui.card title="Pasien">
                <x-ui.detail-list :columns="1">
                    <x-ui.detail-item label="Nama">
                        @can('patient.view')
                            <a href="{{ route('patients.show', $patient) }}" wire:navigate class="link link-primary">{{ $patient->name }}</a>
                        @else
                            {{ $patient->name }}
                        @endcan
                    </x-ui.detail-item>
                    <x-ui.detail-item label="No. RM"><span class="font-mono">{{ $patient->medical_record_number }}</span></x-ui.detail-item>
                    <x-ui.detail-item label="Jenis Kelamin / Umur">{{ $patient->gender->label() }}, {{ $patient->age }} tahun</x-ui.detail-item>
                    <x-ui.detail-item label="Golongan Darah">{{ $patient->blood_type?->label() }}</x-ui.detail-item>
                </x-ui.detail-list>
            </x-ui.card>

            <x-ui.card title="Kunjungan">
                <x-ui.detail-list :columns="1">
                    <x-ui.detail-item label="No. Kunjungan">
                        @can('visit.view')
                            <a href="{{ route('visits.show', $visit) }}" wire:navigate class="link link-primary font-mono">{{ $visit->visit_number }}</a>
                        @else
                            <span class="font-mono">{{ $visit->visit_number }}</span>
                        @endcan
                    </x-ui.detail-item>
                    <x-ui.detail-item label="Poliklinik">{{ $visit->polyclinic->name }}</x-ui.detail-item>
                    <x-ui.detail-item label="Dokter">{{ $visit->doctor->name }}</x-ui.detail-item>
                    <x-ui.detail-item label="Dicatat oleh">{{ $medicalRecord->recorder?->name }}</x-ui.detail-item>
                </x-ui.detail-list>
            </x-ui.card>
        </aside>
    </div>
</x-layouts.app>
