<x-layouts.app title="Pengguna">
    <x-ui.page-header
        title="Pengguna"
        subtitle="Kelola akun dan role pengguna aplikasi."
        :breadcrumbs="['Pengguna' => null]"
    >
        @can('user.create')
            <x-slot:actions>
                <x-ui.button :href="route('users.create')" icon="plus">Tambah Pengguna</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:user.table />
</x-layouts.app>
