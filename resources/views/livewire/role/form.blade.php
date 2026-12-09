<form wire:submit="save" class="space-y-6">
    <x-ui.card title="Data Role">
        <div class="grid grid-cols-1 gap-x-6 md:grid-cols-2">
            <x-ui.input
                wire:model="name"
                label="Nama Role"
                required
                :disabled="$isSuperAdmin"
                hint="Disimpan dalam format slug, contoh: petugas-farmasi"
            />
        </div>
    </x-ui.card>

    @if ($isSuperAdmin)
        <x-ui.alert type="info">
            Role <strong>Super Admin</strong> otomatis memiliki seluruh hak akses, sehingga permission tidak perlu diatur.
        </x-ui.alert>
    @else
        <x-ui.card title="Hak Akses" subtitle="Permission mengikuti format modul.aksi, mis. patient.create.">
            <x-slot:actions>
                <span class="text-sm text-base-content/60">{{ count($permissions) }} dipilih</span>
                <x-ui.button variant="secondary" size="sm" wire:click="toggleAll" icon="check-circle">Pilih / Kosongkan Semua</x-ui.button>
            </x-slot:actions>

            @error('permissions')
                <x-ui.alert type="error">{{ $message }}</x-ui.alert>
            @enderror

            <div class="overflow-x-auto rounded-box border border-base-300">
                <table class="table">
                    <thead>
                        <tr class="text-base-content/70">
                            <th>Modul</th>
                            @foreach (config('rbac.actions') as $action => $label)
                                <th class="text-center">{{ $label }}</th>
                            @endforeach
                            <th class="text-right">Semua</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($modules as $module => $definition)
                            <tr wire:key="module-{{ $module }}" class="hover:bg-base-200/60">
                                <td>
                                    <div class="font-medium">{{ $definition['label'] }}</div>
                                    <div class="font-mono text-xs text-base-content/50">{{ $module }}</div>
                                </td>
                                @foreach (array_keys(config('rbac.actions')) as $action)
                                    @php($permission = "{$module}.{$action}")
                                    <td class="text-center">
                                        @isset($definition['permissions'][$permission])
                                            <input
                                                type="checkbox"
                                                class="checkbox checkbox-primary checkbox-sm"
                                                value="{{ $permission }}"
                                                wire:model="permissions"
                                                aria-label="{{ $definition['label'] }} - {{ $definition['permissions'][$permission] }}"
                                            />
                                        @else
                                            <span class="text-base-content/30">—</span>
                                        @endisset
                                    </td>
                                @endforeach
                                <td class="text-right">
                                    <button type="button" class="btn btn-ghost btn-xs" wire:click="toggleModule('{{ $module }}')">Pilih</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    @endif

    <x-ui.form-actions :cancel="$role ? route('roles.show', $role) : route('roles.index')" />
</form>
