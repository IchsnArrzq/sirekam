<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari pasien, No. RM, kunjungan, diagnosa...">
            <div class="w-40">
                <x-ui.datepicker wire:model.live="examined_date" size="sm" placeholder="Semua tanggal" aria-label="Filter tanggal periksa" />
            </div>
        </x-ui.table-toolbar>

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="examined_at" :$sortBy :$sortDirection>Waktu Periksa</x-ui.th>
                @unless ($patientId)
                    <x-ui.th>Pasien</x-ui.th>
                @endunless
                <x-ui.th>Kunjungan</x-ui.th>
                <x-ui.th>Dokter</x-ui.th>
                <x-ui.th>Diagnosa</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($medicalRecords as $record)
                <tr wire:key="medical-record-{{ $record->id }}" class="hover:bg-base-200/60">
                    <td class="whitespace-nowrap">{{ $record->examined_at->format('d/m/Y H:i') }}</td>
                    @unless ($patientId)
                        <td>
                            <div class="font-medium">{{ $record->visit->patient->name }}</div>
                            <div class="font-mono text-xs text-base-content/60">{{ $record->visit->patient->medical_record_number }}</div>
                        </td>
                    @endunless
                    <td>
                        <div class="font-mono text-xs">{{ $record->visit->visit_number }}</div>
                        <div class="text-xs text-base-content/60">{{ $record->visit->polyclinic->name }}</div>
                    </td>
                    <td>{{ $record->visit->doctor->name }}</td>
                    <td class="max-w-xs">
                        <x-ui.badge color="primary" class="font-mono">{{ $record->diagnosis->code }}</x-ui.badge>
                        <span class="text-sm">{{ $record->diagnosis->name }}</span>
                    </td>
                    <td>
                        <x-ui.row-actions
                            module="medical-record"
                            :show="route('medical-records.show', $record)"
                            :edit="route('medical-records.edit', $record)"
                            :delete-id="$record->id"
                        />
                    </td>
                </tr>
            @empty
                <x-ui.empty-row :colspan="$patientId ? 5 : 6" :message="$search ? 'Rekam medis tidak ditemukan.' : 'Belum ada data rekam medis.'" />
            @endforelse
        </x-ui.table>

        {{ $medicalRecords->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus rekam medis?">
        Rekam medis akan dihapus dan kunjungan kembali ke status Diperiksa.
    </x-ui.confirm-modal>
</div>
