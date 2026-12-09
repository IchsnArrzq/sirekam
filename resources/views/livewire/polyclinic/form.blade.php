<form wire:submit="save" class="space-y-6">
    <x-ui.card title="Data Poliklinik">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-3">
            <x-ui.input wire:model="code" label="Kode" maxlength="10" required hint="Contoh: UMUM, GIGI, KIA" class="uppercase" />
            <div class="md:col-span-2">
                <x-ui.input wire:model="name" label="Nama Poliklinik" required />
            </div>
            <div class="md:col-span-3">
                <x-ui.textarea wire:model="description" label="Deskripsi" rows="3" />
            </div>
            <x-ui.toggle wire:model="is_active" label="Status" text="Aktif menerima pasien" />
        </div>
    </x-ui.card>

    <x-ui.form-actions :cancel="$polyclinic ? route('polyclinics.show', $polyclinic) : route('polyclinics.index')" />
</form>
