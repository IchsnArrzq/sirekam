<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari nama, SIP, spesialisasi...">
            <x-ui.filter-select wire:model.live="polyclinic_id" :options="$polyclinicOptions" placeholder="Semua poli" aria-label="Filter poliklinik" />
        </x-ui.table-toolbar>

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="name" :$sortBy :$sortDirection>Nama Dokter</x-ui.th>
                <x-ui.th column="license_number" :$sortBy :$sortDirection>No. SIP</x-ui.th>
                <x-ui.th>Poliklinik</x-ui.th>
                <x-ui.th>Telepon</x-ui.th>
                <x-ui.th>Status</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($doctors as $doctor)
                <tr wire:key="doctor-{{ $doctor->id }}" class="hover:bg-base-200/60">
                    <td>
                        <div class="font-medium">{{ $doctor->name }}</div>
                        <div class="text-xs text-base-content/60">{{ $doctor->specialization ?? 'Dokter Umum' }}</div>
                    </td>
                    <td class="font-mono text-xs">{{ $doctor->license_number }}</td>
                    <td>{{ $doctor->polyclinic->name }}</td>
                    <td>{{ $doctor->phone ?? '-' }}</td>
                    <td>
                        <x-ui.badge :color="$doctor->is_active ? 'success' : 'neutral'">{{ $doctor->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                    </td>
                    <td>
                        <x-ui.row-actions
                            module="doctor"
                            :show="route('doctors.show', $doctor)"
                            :edit="route('doctors.edit', $doctor)"
                            :delete-id="$doctor->id"
                        />
                    </td>
                </tr>
            @empty
                <x-ui.empty-row colspan="6" :message="$search ? 'Dokter tidak ditemukan.' : 'Belum ada data dokter.'" />
            @endforelse
        </x-ui.table>

        {{ $doctors->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus data dokter?" />
</div>
