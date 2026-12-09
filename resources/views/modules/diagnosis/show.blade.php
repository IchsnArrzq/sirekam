<x-layouts.app :title="$diagnosis->code">
    <x-ui.page-header
        :title="$diagnosis->name"
        :subtitle="'ICD-10 '.$diagnosis->code"
        :breadcrumbs="['Diagnosa ICD-10' => route('diagnoses.index'), $diagnosis->code => null]"
    >
        @can('diagnosis.update')
            <x-slot:actions>
                <x-ui.button :href="route('diagnoses.edit', $diagnosis)" variant="secondary" icon="pencil-square">Ubah</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <x-ui.card title="Detail Diagnosa">
        <x-ui.detail-list :columns="3">
            <x-ui.detail-item label="Kode ICD-10"><x-ui.badge color="primary" class="font-mono">{{ $diagnosis->code }}</x-ui.badge></x-ui.detail-item>
            <x-ui.detail-item label="Nama Diagnosa">{{ $diagnosis->name }}</x-ui.detail-item>
            <x-ui.detail-item label="Dipakai pada Rekam Medis">{{ $diagnosis->medical_records_count }} kali</x-ui.detail-item>
        </x-ui.detail-list>
    </x-ui.card>
</x-layouts.app>
