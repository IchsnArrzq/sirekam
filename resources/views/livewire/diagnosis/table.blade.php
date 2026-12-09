<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari kode atau nama diagnosa..." />

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="code" :$sortBy :$sortDirection>Kode ICD-10</x-ui.th>
                <x-ui.th column="name" :$sortBy :$sortDirection>Nama Diagnosa</x-ui.th>
                <x-ui.th column="medical_records_count" :$sortBy :$sortDirection>Dipakai</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($diagnoses as $diagnosis)
                <tr wire:key="diagnosis-{{ $diagnosis->id }}" class="hover:bg-base-200/60">
                    <td><x-ui.badge color="primary" class="font-mono">{{ $diagnosis->code }}</x-ui.badge></td>
                    <td>{{ $diagnosis->name }}</td>
                    <td class="tabular-nums">{{ $diagnosis->medical_records_count }}×</td>
                    <td>
                        <x-ui.row-actions
                            module="diagnosis"
                            :show="route('diagnoses.show', $diagnosis)"
                            :edit="route('diagnoses.edit', $diagnosis)"
                            :delete-id="$diagnosis->id"
                        />
                    </td>
                </tr>
            @empty
                <x-ui.empty-row colspan="4" :message="$search ? 'Diagnosa tidak ditemukan.' : 'Belum ada data diagnosa.'" />
            @endforelse
        </x-ui.table>

        {{ $diagnoses->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus diagnosa?" />
</div>
