<form wire:submit="save" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <x-ui.card title="Kunjungan">
            <div class="grid grid-cols-1 gap-x-6 gap-y-1 xl:grid-cols-3">
                <div class="xl:col-span-2">
                    @if ($medicalRecord)
                        <x-ui.field label="Kunjungan">
                            <div class="input w-full bg-base-200"><span class="truncate">{{ $selectedVisitOption['label'] ?? '-' }}</span></div>
                        </x-ui.field>
                    @else
                        <x-ui.search-select
                            wire:model.live="visit_id"
                            label="Kunjungan"
                            search="searchVisits"
                            :selected="$selectedVisitOption"
                            placeholder="Cari no. kunjungan / nama pasien"
                            hint="Hanya kunjungan berstatus Menunggu/Diperiksa yang belum memiliki rekam medis."
                            required
                        />
                    @endif
                </div>
                <x-ui.datepicker wire:model="examined_at" label="Waktu Periksa" enable-time required />
            </div>
        </x-ui.card>

        <x-ui.card title="S — Subjektif" subtitle="Anamnesis: keluhan utama dan riwayat penyakit.">
            <x-ui.textarea wire:model="subjective" label="Anamnesis" rows="4" required />
        </x-ui.card>

        <x-ui.card title="O — Objektif" subtitle="Tanda vital dan hasil pemeriksaan fisik.">
            <div class="grid grid-cols-1 gap-x-4 gap-y-1 sm:grid-cols-2 md:grid-cols-3">
                <x-ui.input wire:model="blood_pressure" label="Tekanan Darah" suffix="mmHg" placeholder="120/80" />
                <x-ui.input wire:model="pulse" label="Nadi" type="number" suffix="x/menit" min="0" />
                <x-ui.input wire:model="respiratory_rate" label="Pernapasan" type="number" suffix="x/menit" min="0" />
                <x-ui.input wire:model="temperature" label="Suhu" type="number" step="0.1" suffix="°C" />
                <x-ui.input wire:model="weight" label="Berat Badan" type="number" step="0.1" suffix="kg" />
                <x-ui.input wire:model="height" label="Tinggi Badan" type="number" step="0.1" suffix="cm" />
            </div>
            <x-ui.textarea wire:model="objective" label="Pemeriksaan Fisik" rows="3" />
        </x-ui.card>

        <x-ui.card title="A — Asesmen" subtitle="Diagnosa utama berdasarkan ICD-10.">
            <x-ui.search-select
                wire:model="diagnosis_id"
                label="Diagnosa Utama (ICD-10)"
                search="searchDiagnoses"
                :selected="$selectedDiagnosis"
                placeholder="Cari kode atau nama diagnosa"
                required
            />
            <x-ui.textarea wire:model="assessment" label="Catatan Asesmen" rows="2" />
        </x-ui.card>

        <x-ui.card title="P — Plan" subtitle="Rencana tindakan, terapi, edukasi, atau rujukan.">
            <x-ui.textarea wire:model="plan" label="Rencana / Terapi" rows="4" required />
        </x-ui.card>

        <x-ui.form-actions :cancel="$medicalRecord ? route('medical-records.show', $medicalRecord) : route('medical-records.index')" />
    </div>

    <aside class="space-y-6">
        <x-ui.card title="Informasi Pasien" class="lg:sticky lg:top-20">
            @if ($this->selectedVisit)
                @php($visit = $this->selectedVisit)
                <x-ui.detail-list :columns="1">
                    <x-ui.detail-item label="Nama">{{ $visit->patient->name }}</x-ui.detail-item>
                    <x-ui.detail-item label="No. RM"><span class="font-mono">{{ $visit->patient->medical_record_number }}</span></x-ui.detail-item>
                    <x-ui.detail-item label="Jenis Kelamin / Umur">{{ $visit->patient->gender->label() }}, {{ $visit->patient->age }} tahun</x-ui.detail-item>
                    <x-ui.detail-item label="Golongan Darah">{{ $visit->patient->blood_type?->label() }}</x-ui.detail-item>
                    <x-ui.detail-item label="Poli / Dokter">{{ $visit->polyclinic->name }} — {{ $visit->doctor->name }}</x-ui.detail-item>
                    <x-ui.detail-item label="Keluhan Awal">{{ $visit->complaint }}</x-ui.detail-item>
                </x-ui.detail-list>
            @else
                <p class="text-sm text-base-content/60">Pilih kunjungan untuk menampilkan data pasien.</p>
            @endif
        </x-ui.card>
    </aside>
</form>
