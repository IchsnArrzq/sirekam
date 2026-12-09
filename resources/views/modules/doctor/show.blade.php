<x-layouts.app :title="$doctor->name">
    <x-ui.page-header
        :title="$doctor->name"
        :subtitle="$doctor->specialization ?? 'Dokter Umum'"
        :breadcrumbs="['Dokter' => route('doctors.index'), $doctor->name => null]"
    >
        @can('doctor.update')
            <x-slot:actions>
                <x-ui.button :href="route('doctors.edit', $doctor)" variant="secondary" icon="pencil-square">Ubah</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <x-ui.card title="Detail Dokter">
        <x-ui.detail-list :columns="3">
            <x-ui.detail-item label="Nomor SIP"><span class="font-mono">{{ $doctor->license_number }}</span></x-ui.detail-item>
            <x-ui.detail-item label="Poliklinik">{{ $doctor->polyclinic->name }}</x-ui.detail-item>
            <x-ui.detail-item label="Spesialisasi">{{ $doctor->specialization }}</x-ui.detail-item>
            <x-ui.detail-item label="Telepon">{{ $doctor->phone }}</x-ui.detail-item>
            <x-ui.detail-item label="Status">
                <x-ui.badge :color="$doctor->is_active ? 'success' : 'neutral'">{{ $doctor->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
            </x-ui.detail-item>
            <x-ui.detail-item label="Total Kunjungan">{{ $doctor->visits_count }}</x-ui.detail-item>
        </x-ui.detail-list>
    </x-ui.card>
</x-layouts.app>
