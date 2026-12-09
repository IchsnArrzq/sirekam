<div>
    <x-ui.card flush>
        <x-ui.table-toolbar search-placeholder="Cari nama atau email...">
            <x-ui.filter-select wire:model.live="role" :options="$roleOptions" placeholder="Semua role" aria-label="Filter role" />
        </x-ui.table-toolbar>

        <x-ui.table>
            <x-slot:head>
                <x-ui.th column="name" :$sortBy :$sortDirection>Nama</x-ui.th>
                <x-ui.th column="email" :$sortBy :$sortDirection>Email</x-ui.th>
                <x-ui.th>Role</x-ui.th>
                <x-ui.th column="created_at" :$sortBy :$sortDirection>Dibuat</x-ui.th>
                <x-ui.th class="text-right">Aksi</x-ui.th>
            </x-slot:head>

            @forelse ($users as $user)
                <tr wire:key="user-{{ $user->id }}" class="hover:bg-base-200/60">
                    <td class="font-medium">
                        {{ $user->name }}
                        @if ($user->is(auth()->user()))
                            <x-ui.badge color="info" class="ml-1">Anda</x-ui.badge>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @foreach ($user->roles as $role)
                            <x-ui.badge color="primary">{{ \Illuminate\Support\Str::headline($role->name) }}</x-ui.badge>
                        @endforeach
                    </td>
                    <td class="whitespace-nowrap">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <x-ui.row-actions
                            module="user"
                            :show="route('users.show', $user)"
                            :edit="route('users.edit', $user)"
                            :delete-id="$user->is(auth()->user()) ? null : $user->id"
                        />
                    </td>
                </tr>
            @empty
                <x-ui.empty-row colspan="5" :message="$search ? 'Pengguna tidak ditemukan.' : 'Belum ada data pengguna.'" />
            @endforelse
        </x-ui.table>

        {{ $users->links() }}
    </x-ui.card>

    <x-ui.confirm-modal :show="$deletingId !== null" title="Hapus pengguna?">
        Pengguna tidak dapat login lagi setelah dihapus.
    </x-ui.confirm-modal>
</div>
