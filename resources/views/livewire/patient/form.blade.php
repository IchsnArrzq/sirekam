<form wire:submit="save" class="space-y-6">
    <x-ui.card title="Identitas Pasien" :subtitle="$patient ? 'Nomor rekam medis '.$patient->medical_record_number : 'Nomor rekam medis dibuat otomatis setelah data disimpan.'">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-2">
            <div class="md:col-span-2">
                <x-ui.input wire:model="name" label="Nama Lengkap" required autocomplete="off" />
            </div>
            <x-ui.input wire:model="nik" label="NIK" inputmode="numeric" maxlength="16" hint="16 digit sesuai KTP/KK" />
            <x-ui.input wire:model="bpjs_number" label="Nomor BPJS" inputmode="numeric" maxlength="13" hint="13 digit, kosongkan bila tidak ada" />
            <x-ui.radio-group wire:model="gender" label="Jenis Kelamin" :options="$genderOptions" required />
            <x-ui.search-select wire:model="blood_type" label="Golongan Darah" :options="$bloodTypeOptions" placeholder="Pilih golongan darah" />
            <x-ui.input wire:model="birth_place" label="Tempat Lahir" />
            <x-ui.datepicker wire:model="birth_date" label="Tanggal Lahir" max-date="today" required />
        </div>
    </x-ui.card>

    <x-ui.card title="Kontak">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-2">
            <x-ui.input wire:model="phone" label="Nomor Telepon" icon="phone" inputmode="tel" />
            <div class="md:col-span-2">
                <x-ui.textarea wire:model="address" label="Alamat" rows="3" />
            </div>
        </div>
    </x-ui.card>

    <x-ui.form-actions :cancel="$patient ? route('patients.show', $patient) : route('patients.index')" />
</form>
