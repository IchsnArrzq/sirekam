<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari kode atau nama poli...">
            <x-ui.filter-select wire:model.live="is_active" :options="$statusOptions" placeholder="Semua status" aria-label="Filter status" />
        </x-ui.table-toolbar>

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="code" :$sortBy :$sortDirection>Kode</x-ui.th>
                <x-ui.th column="name" :$sortBy :$sortDirection>Nama Poliklinik</x-ui.th>
                <x-ui.th column="doctors_count" :$sortBy :$sortDirection>Dokter</x-ui.th>
                <x-ui.th>Status</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($polyclinics as $polyclinic)
                <tr wire:key="polyclinic-{{ $polyclinic->id }}" class="hover:bg-base-200/60">
                    <td class="font-mono text-xs">{{ $polyclinic->code }}</td>
                    <td>
                        <div class="font-medium">{{ $polyclinic->name }}</div>
                        <div class="line-clamp-1 text-xs text-base-content/60">{{ $polyclinic->description }}</div>
                    </td>
                    <td class="tabular-nums">{{ $polyclinic->doctors_count }}</td>
                    <td>
                        <x-ui.badge :color="$polyclinic->is_active ? 'success' : 'neutral'">{{ $polyclinic->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                    </td>
                    <td>
                        <x-ui.row-actions
                            module="polyclinic"
                            :show="route('polyclinics.show', $polyclinic)"
                            :edit="route('polyclinics.edit', $polyclinic)"
                            :delete-id="$polyclinic->id"
                        />
                    </td>
                </tr>
            @empty
                <x-ui.empty-row colspan="5" :message="$search ? 'Poliklinik tidak ditemukan.' : 'Belum ada data poliklinik.'" />
            @endforelse
        </x-ui.table>

        {{ $polyclinics->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus poliklinik?" />
</div>
