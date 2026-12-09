<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari no. kunjungan, nama/No. RM pasien...">
            <div class="w-40">
                <x-ui.datepicker wire:model.live="visit_date" size="sm" placeholder="Semua tanggal" aria-label="Filter tanggal kunjungan" />
            </div>
            <x-ui.filter-select wire:model.live="polyclinic_id" :options="$polyclinicOptions" placeholder="Semua poli" aria-label="Filter poliklinik" />
            <x-ui.filter-select wire:model.live="status" :options="$statusOptions" placeholder="Semua status" aria-label="Filter status" />
        </x-ui.table-toolbar>

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="visit_number" :$sortBy :$sortDirection>No. Kunjungan</x-ui.th>
                <x-ui.th column="visit_date" :$sortBy :$sortDirection>Tanggal</x-ui.th>
                @unless ($patientId)
                    <x-ui.th>Pasien</x-ui.th>
                @endunless
                <x-ui.th>Poli / Dokter</x-ui.th>
                <x-ui.th>Bayar</x-ui.th>
                <x-ui.th column="status" :$sortBy :$sortDirection>Status</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($visits as $visit)
                <tr wire:key="visit-{{ $visit->id }}" class="hover:bg-base-200/60">
                    <td class="font-mono text-xs whitespace-nowrap">{{ $visit->visit_number }}</td>
                    <td class="whitespace-nowrap">{{ $visit->visit_date->format('d/m/Y') }}</td>
                    @unless ($patientId)
                        <td>
                            <div class="font-medium">{{ $visit->patient->name }}</div>
                            <div class="font-mono text-xs text-base-content/60">{{ $visit->patient->medical_record_number }}</div>
                        </td>
                    @endunless
                    <td>
                        <div>{{ $visit->polyclinic->name }}</div>
                        <div class="text-xs text-base-content/60">{{ $visit->doctor->name }}</div>
                    </td>
                    <td class="whitespace-nowrap">{{ $visit->payment_method->label() }}</td>
                    <td><x-ui.badge :color="$visit->status->color()">{{ $visit->status->label() }}</x-ui.badge></td>
                    <td>
                        <x-ui.row-actions
                            module="visit"
                            :show="route('visits.show', $visit)"
                            :edit="$visit->status === \App\Enums\VisitStatus::Waiting ? route('visits.edit', $visit) : null"
                            :delete-id="$visit->status->isFinal() || $visit->status === \App\Enums\VisitStatus::Waiting ? $visit->id : null"
                        >
                            @if ($visit->status === \App\Enums\VisitStatus::Waiting)
                                @can('visit.update')
                                    <button type="button" wire:click="startExamination({{ $visit->id }})" class="btn btn-ghost btn-sm text-info" title="Panggil / mulai periksa">
                                        <x-ui.icon name="megaphone" class="size-4" />
                                        <span class="hidden xl:inline">Panggil</span>
                                    </button>
                                @endcan
                            @endif

                            @if (! $visit->status->isFinal() && ! $visit->medical_record_exists)
                                @can('medical-record.create')
                                    <a href="{{ route('medical-records.create', ['visit' => $visit->id]) }}" wire:navigate class="btn btn-ghost btn-sm text-primary" title="Isi rekam medis">
                                        <x-ui.icon name="clipboard-document-list" class="size-4" />
                                        <span class="hidden xl:inline">Periksa</span>
                                    </a>
                                @endcan
                                @can('visit.update')
                                    <button type="button" wire:click="confirmCancel({{ $visit->id }})" class="btn btn-square btn-ghost btn-sm text-warning" title="Batalkan" aria-label="Batalkan kunjungan">
                                        <x-ui.icon name="x-circle" class="size-4" />
                                    </button>
                                @endcan
                            @endif
                        </x-ui.row-actions>
                    </td>
                </tr>
            @empty
                <x-ui.empty-row :colspan="$patientId ? 6 : 7" :message="$search ? 'Kunjungan tidak ditemukan.' : 'Belum ada data kunjungan.'" />
            @endforelse
        </x-ui.table>

        {{ $visits->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus data kunjungan?" />

    <x-ui.confirm-modal
        :show="$cancellingId !== null"
        title="Batalkan kunjungan?"
        confirm="cancelVisit"
        cancel="keepVisit"
        confirm-label="Ya, batalkan"
        variant="warning"
        icon="x-circle"
    >
        Kunjungan yang dibatalkan tidak dapat diisi rekam medis.
    </x-ui.confirm-modal>
</div>
