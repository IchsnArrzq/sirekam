<div class="space-y-6" wire:poll.60s>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat title="Total Pasien" :value="number_format($summary['patients'], 0, ',', '.')" icon="users" description="Pasien terdaftar" />
        <x-ui.stat title="Kunjungan Hari Ini" :value="$summary['visits']" icon="calendar-days" color="info" description="Semua poliklinik" />
        <x-ui.stat title="Menunggu" :value="$summary['waiting']" icon="clock" color="warning" description="Belum diperiksa" />
        <x-ui.stat title="Selesai" :value="$summary['completed']" icon="check-badge" color="success" description="Rekam medis terisi" />
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-ui.card title="Kunjungan Terbaru Hari Ini" flush class="lg:col-span-2">
            @can('visit.view')
                <x-slot:actions>
                    <x-ui.button :href="route('visits.index', ['visit_date' => today()->toDateString()])" variant="ghost" size="sm">Lihat semua</x-ui.button>
                </x-slot:actions>
            @endcan

            <x-ui.table>
                <x-slot:head>
                    <x-ui.th>Pasien</x-ui.th>
                    <x-ui.th>Poli / Dokter</x-ui.th>
                    <x-ui.th>Status</x-ui.th>
                </x-slot:head>

                @forelse ($latestVisits as $visit)
                    <tr wire:key="latest-visit-{{ $visit->id }}">
                        <td>
                            <div class="font-medium">{{ $visit->patient->name }}</div>
                            <div class="font-mono text-xs text-base-content/60">{{ $visit->patient->medical_record_number }}</div>
                        </td>
                        <td>
                            <div>{{ $visit->polyclinic->name }}</div>
                            <div class="text-xs text-base-content/60">{{ $visit->doctor->name }}</div>
                        </td>
                        <td><x-ui.badge :color="$visit->status->color()">{{ $visit->status->label() }}</x-ui.badge></td>
                    </tr>
                @empty
                    <x-ui.empty-row colspan="3" message="Belum ada kunjungan hari ini." />
                @endforelse
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Kunjungan per Poliklinik" subtitle="Hari ini">
            <ul class="space-y-4">
                @forelse ($visitsPerPolyclinic as $polyclinic)
                    <li wire:key="poli-{{ $polyclinic->id }}" class="space-y-1">
                        <div class="flex items-center justify-between text-sm">
                            <span>{{ $polyclinic->name }}</span>
                            <span class="font-medium tabular-nums">{{ $polyclinic->visits_count }}</span>
                        </div>
                        <progress class="progress progress-primary w-full" value="{{ $polyclinic->visits_count }}" max="{{ $maxVisits }}"></progress>
                    </li>
                @empty
                    <li class="text-sm text-base-content/60">Belum ada poliklinik aktif.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
</div>
