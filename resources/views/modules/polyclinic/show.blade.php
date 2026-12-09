<x-layouts.app :title="$polyclinic->name">
    <x-ui.page-header
        :title="$polyclinic->name"
        :subtitle="'Kode '.$polyclinic->code"
        :breadcrumbs="['Poliklinik' => route('polyclinics.index'), $polyclinic->code => null]"
    >
        @can('polyclinic.update')
            <x-slot:actions>
                <x-ui.button :href="route('polyclinics.edit', $polyclinic)" variant="secondary" icon="pencil-square">Ubah</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <x-ui.card title="Detail Poliklinik">
        <x-ui.detail-list :columns="4">
            <x-ui.detail-item label="Kode"><span class="font-mono">{{ $polyclinic->code }}</span></x-ui.detail-item>
            <x-ui.detail-item label="Status">
                <x-ui.badge :color="$polyclinic->is_active ? 'success' : 'neutral'">{{ $polyclinic->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
            </x-ui.detail-item>
            <x-ui.detail-item label="Jumlah Dokter">{{ $polyclinic->doctors_count }}</x-ui.detail-item>
            <x-ui.detail-item label="Total Kunjungan">{{ $polyclinic->visits_count }}</x-ui.detail-item>
            <x-ui.detail-item label="Deskripsi" class="col-span-full">{{ $polyclinic->description }}</x-ui.detail-item>
        </x-ui.detail-list>
    </x-ui.card>
</x-layouts.app>
