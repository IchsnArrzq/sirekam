<form wire:submit="save" class="space-y-6">
    <x-ui.card title="Data Dokter">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-2">
            <x-ui.input wire:model="name" label="Nama Lengkap & Gelar" required placeholder="dr. Nama Dokter, Sp.X" />
            <x-ui.input wire:model="license_number" label="Nomor SIP" required hint="Surat Izin Praktik" />
            <x-ui.search-select wire:model="polyclinic_id" label="Poliklinik" :options="$polyclinicOptions" placeholder="Pilih poliklinik" required />
            <x-ui.input wire:model="specialization" label="Spesialisasi" placeholder="Kosongkan untuk dokter umum" />
            <x-ui.input wire:model="phone" label="Nomor Telepon" icon="phone" inputmode="tel" />
            <x-ui.toggle wire:model="is_active" label="Status" text="Aktif praktik" />
        </div>
    </x-ui.card>

    <x-ui.form-actions :cancel="$doctor ? route('doctors.show', $doctor) : route('doctors.index')" />
</form>
