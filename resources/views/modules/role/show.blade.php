@php
    $roleLabel = \Illuminate\Support\Str::headline($role->name);
    $isSuperAdmin = $role->name === config('rbac.super_admin_role');
@endphp

<x-layouts.app :title="$roleLabel">
    <x-ui.page-header
        :title="$roleLabel"
        :subtitle="$role->users_count.' pengguna memakai role ini'"
        :breadcrumbs="['Role & Hak Akses' => route('roles.index'), $roleLabel => null]"
    >
        @can('role.update')
            <x-slot:actions>
                <x-ui.button :href="route('roles.edit', $role)" variant="secondary" icon="pencil-square">Ubah</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    @if ($isSuperAdmin)
        <x-ui.alert type="info">Role ini memiliki seluruh hak akses aplikasi.</x-ui.alert>
    @else
        <x-ui.card title="Hak Akses" flush>
            <x-ui.table>
                <x-slot:head>
                    <x-ui.th>Modul</x-ui.th>
                    @foreach (config('rbac.actions') as $label)
                        <x-ui.th class="text-center">{{ $label }}</x-ui.th>
                    @endforeach
                </x-slot:head>

                @foreach ($modules as $module => $definition)
                    <tr>
                        <td class="font-medium">{{ $definition['label'] }}</td>
                        @foreach (array_keys(config('rbac.actions')) as $action)
                            @php($permission = "{$module}.{$action}")
                            <td class="text-center">
                                @if (! isset($definition['permissions'][$permission]))
                                    <span class="text-base-content/30">—</span>
                                @elseif (in_array($permission, $granted, true))
                                    <x-ui.icon name="check-circle" class="mx-auto size-5 text-success" />
                                @else
                                    <x-ui.icon name="x-circle" class="mx-auto size-5 text-base-content/25" />
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    @endif
</x-layouts.app>
