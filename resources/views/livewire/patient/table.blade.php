<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari No. RM, nama, NIK, BPJS...">
            <x-ui.filter-select wire:model.live="gender" :options="$genderOptions" placeholder="Semua jenis kelamin" aria-label="Filter jenis kelamin" />
        </x-ui.table-toolbar>

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="medical_record_number" :$sortBy :$sortDirection>No. RM</x-ui.th>
                <x-ui.th column="name" :$sortBy :$sortDirection>Nama Pasien</x-ui.th>
                <x-ui.th>Jenis Kelamin</x-ui.th>
                <x-ui.th column="birth_date" :$sortBy :$sortDirection>Tanggal Lahir</x-ui.th>
                <x-ui.th>Telepon</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($patients as $patient)
                <tr wire:key="patient-{{ $patient->id }}" class="hover:bg-base-200/60">
                    <td class="font-mono text-xs whitespace-nowrap">{{ $patient->medical_record_number }}</td>
                    <td>
                        <div class="font-medium">{{ $patient->name }}</div>
                        <div class="text-xs text-base-content/60">NIK {{ $patient->nik ?? '-' }}</div>
                    </td>
                    <td>
                        <x-ui.badge :color="$patient->gender === \App\Enums\Gender::Male ? 'info' : 'primary'">
                            {{ $patient->gender->label() }}
                        </x-ui.badge>
                    </td>
                    <td class="whitespace-nowrap">
                        {{ $patient->birth_date->format('d/m/Y') }}
                        <span class="text-xs text-base-content/60">({{ $patient->age }} th)</span>
                    </td>
                    <td>{{ $patient->phone ?? '-' }}</td>
                    <td>
                        <x-ui.row-actions
                            module="patient"
                            :show="route('patients.show', $patient)"
                            :edit="route('patients.edit', $patient)"
                            :delete-id="$patient->id"
                        />
                    </td>
                </tr>
            @empty
                <x-ui.empty-row colspan="6" :message="$search ? 'Pasien tidak ditemukan.' : 'Belum ada data pasien.'" />
            @endforelse
        </x-ui.table>

        {{ $patients->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus data pasien?" />
</div>
