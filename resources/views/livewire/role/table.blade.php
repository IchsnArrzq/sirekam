<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari nama role..." />

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="name" :$sortBy :$sortDirection>Role</x-ui.th>
                <x-ui.th column="permissions_count" :$sortBy :$sortDirection>Hak Akses</x-ui.th>
                <x-ui.th column="users_count" :$sortBy :$sortDirection>Pengguna</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($roles as $role)
                <tr wire:key="role-{{ $role->id }}" class="hover:bg-base-200/60">
                    <td>
                        <div class="font-medium">{{ \Illuminate\Support\Str::headline($role->name) }}</div>
                        <div class="font-mono text-xs text-base-content/60">{{ $role->name }}</div>
                    </td>
                    <td>
                        @if ($role->name === $superAdminRole)
                            <x-ui.badge color="success">Semua akses</x-ui.badge>
                        @else
                            <span class="tabular-nums">{{ $role->permissions_count }} permission</span>
                        @endif
                    </td>
                    <td class="tabular-nums">{{ $role->users_count }}</td>
                    <td>
                        <x-ui.row-actions
                            module="role"
                            :show="route('roles.show', $role)"
                            :edit="route('roles.edit', $role)"
                            :delete-id="$role->name === $superAdminRole ? null : $role->id"
                        />
                    </td>
                </tr>
            @empty
                <x-ui.empty-row colspan="4" :message="$search ? 'Role tidak ditemukan.' : 'Belum ada role.'" />
            @endforelse
        </x-ui.table>

        {{ $roles->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus role?">
        Role hanya dapat dihapus bila tidak sedang dipakai pengguna.
    </x-ui.confirm-modal>
</div>
