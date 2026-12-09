<form wire:submit="save" class="space-y-6">
    <x-ui.card title="Data Diagnosa">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-3">
            <x-ui.input wire:model="code" label="Kode ICD-10" maxlength="10" required placeholder="J06.9" class="uppercase" />
            <div class="md:col-span-2">
                <x-ui.input wire:model="name" label="Nama Diagnosa" required />
            </div>
        </div>
    </x-ui.card>

    <x-ui.form-actions :cancel="$diagnosis ? route('diagnoses.show', $diagnosis) : route('diagnoses.index')" />
</form>
