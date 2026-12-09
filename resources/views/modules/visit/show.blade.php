<x-layouts.app :title="$visit->visit_number">
    <x-ui.page-header
        :title="'Kunjungan '.$visit->visit_number"
        :subtitle="$visit->visit_date->translatedFormat('l, d F Y')"
        :breadcrumbs="['Kunjungan' => route('visits.index'), $visit->visit_number => null]"
    >
        <x-slot:actions>
            @if (! $visit->status->isFinal() && ! $visit->medicalRecord)
                @can('medical-record.create')
                    <x-ui.button :href="route('medical-records.create', ['visit' => $visit->id])" icon="clipboard-document-list">Isi Rekam Medis</x-ui.button>
                @endcan
            @endif
            @if ($visit->status === \App\Enums\VisitStatus::Waiting)
                @can('visit.update')
                    <x-ui.button :href="route('visits.edit', $visit)" variant="secondary" icon="pencil-square">Ubah</x-ui.button>
                @endcan
            @endif
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-ui.card title="Detail Kunjungan" class="lg:col-span-2">
            <x-slot:actions>
                <x-ui.badge :color="$visit->status->color()">{{ $visit->status->label() }}</x-ui.badge>
            </x-slot:actions>

            <x-ui.detail-list>
                <x-ui.detail-item label="No. Kunjungan"><span class="font-mono">{{ $visit->visit_number }}</span></x-ui.detail-item>
                <x-ui.detail-item label="Tanggal">{{ $visit->visit_date->translatedFormat('d F Y') }}</x-ui.detail-item>
                <x-ui.detail-item label="Poliklinik">{{ $visit->polyclinic->name }}</x-ui.detail-item>
                <x-ui.detail-item label="Dokter">{{ $visit->doctor->name }}</x-ui.detail-item>
                <x-ui.detail-item label="Cara Bayar">{{ $visit->payment_method->label() }}</x-ui.detail-item>
                <x-ui.detail-item label="Didaftarkan">{{ $visit->created_at->translatedFormat('d F Y H:i') }}</x-ui.detail-item>
                <x-ui.detail-item label="Keluhan Awal" class="sm:col-span-2">{{ $visit->complaint }}</x-ui.detail-item>
            </x-ui.detail-list>
        </x-ui.card>

        <x-ui.card title="Pasien">
            <x-ui.detail-list :columns="1">
                <x-ui.detail-item label="Nama">
                    @can('patient.view')
                        <a href="{{ route('patients.show', $visit->patient) }}" wire:navigate class="link link-primary">{{ $visit->patient->name }}</a>
                    @else
                        {{ $visit->patient->name }}
                    @endcan
                </x-ui.detail-item>
                <x-ui.detail-item label="No. RM"><span class="font-mono">{{ $visit->patient->medical_record_number }}</span></x-ui.detail-item>
                <x-ui.detail-item label="Jenis Kelamin / Umur">{{ $visit->patient->gender->label() }}, {{ $visit->patient->age }} tahun</x-ui.detail-item>
            </x-ui.detail-list>
        </x-ui.card>
    </div>

    @if ($visit->medicalRecord)
        @can('medical-record.view')
            <x-ui.card title="Hasil Pemeriksaan">
                <x-slot:actions>
                    <x-ui.button :href="route('medical-records.show', $visit->medicalRecord)" variant="secondary" size="sm" icon="eye">Lihat Rekam Medis</x-ui.button>
                </x-slot:actions>

                <x-ui.detail-list>
                    <x-ui.detail-item label="Diagnosa">{{ $visit->medicalRecord->diagnosis->displayName() }}</x-ui.detail-item>
                    <x-ui.detail-item label="Waktu Periksa">{{ $visit->medicalRecord->examined_at->translatedFormat('d F Y H:i') }}</x-ui.detail-item>
                    <x-ui.detail-item label="Rencana / Terapi" class="sm:col-span-2">{{ $visit->medicalRecord->plan }}</x-ui.detail-item>
                </x-ui.detail-list>
            </x-ui.card>
        @endcan
    @endif
</x-layouts.app>
