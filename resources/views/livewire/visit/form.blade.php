<form wire:submit="save" class="space-y-6">
    <x-ui.card title="Data Kunjungan" :subtitle="$visit ? 'No. '.$visit->visit_number : 'Nomor kunjungan dibuat otomatis per tanggal.'">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-2">
            <div class="md:col-span-2">
                <x-ui.search-select
                    wire:model="patient_id"
                    label="Pasien"
                    search="searchPatients"
                    :selected="$selectedPatient"
                    placeholder="Cari nama / No. RM / NIK pasien"
                    required
                    hint="Pasien belum terdaftar? Tambahkan dulu di menu Pasien."
                />
            </div>

            <x-ui.search-select
                wire:model.live="polyclinic_id"
                label="Poliklinik"
                :options="$polyclinicOptions"
                placeholder="Pilih poliklinik"
                required
            />

            <x-ui.search-select
                wire:model="doctor_id"
                label="Dokter"
                :options="$doctorOptions"
                placeholder="Pilih dokter"
                :hint="$polyclinic_id ? null : 'Pilih poliklinik terlebih dahulu.'"
                required
            />

            <x-ui.datepicker
                wire:model="visit_date"
                label="Tanggal Kunjungan"
                :min-date="$visit ? null : 'today'"
                required
            />

            <x-ui.radio-group wire:model="payment_method" label="Cara Bayar" :options="$paymentOptions" required />

            <div class="md:col-span-2">
                <x-ui.textarea wire:model="complaint" label="Keluhan Awal" rows="3" placeholder="Keluhan utama pasien saat mendaftar" />
            </div>
        </div>
    </x-ui.card>

    <x-ui.form-actions :cancel="$visit ? route('visits.show', $visit) : route('visits.index')" :submit-label="$visit ? 'Simpan' : 'Daftarkan'" />
</form>
