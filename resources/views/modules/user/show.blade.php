<x-layouts.app :title="$user->name">
    <x-ui.page-header
        :title="$user->name"
        :subtitle="$user->email"
        :breadcrumbs="['Pengguna' => route('users.index'), $user->name => null]"
    >
        @can('user.update')
            <x-slot:actions>
                <x-ui.button :href="route('users.edit', $user)" variant="secondary" icon="pencil-square">Ubah</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <x-ui.card title="Detail Pengguna">
        <x-ui.detail-list :columns="4">
            <x-ui.detail-item label="Nama">{{ $user->name }}</x-ui.detail-item>
            <x-ui.detail-item label="Email">{{ $user->email }}</x-ui.detail-item>
            <x-ui.detail-item label="Role">
                @foreach ($user->roles as $role)
                    @can('role.view')
                        <a href="{{ route('roles.show', $role) }}" wire:navigate>
                            <x-ui.badge color="primary">{{ \Illuminate\Support\Str::headline($role->name) }}</x-ui.badge>
                        </a>
                    @else
                        <x-ui.badge color="primary">{{ \Illuminate\Support\Str::headline($role->name) }}</x-ui.badge>
                    @endcan
                @endforeach
            </x-ui.detail-item>
            <x-ui.detail-item label="Terdaftar">{{ $user->created_at->translatedFormat('d F Y H:i') }}</x-ui.detail-item>
        </x-ui.detail-list>
    </x-ui.card>
</x-layouts.app>
