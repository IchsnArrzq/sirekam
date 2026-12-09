<x-layouts.app title="Role & Hak Akses">
    <x-ui.page-header
        title="Role & Hak Akses"
        subtitle="Atur role dan permission per modul (Role Based Access Control)."
        :breadcrumbs="['Role & Hak Akses' => null]"
    >
        @can('role.create')
            <x-slot:actions>
                <x-ui.button :href="route('roles.create')" icon="plus">Tambah Role</x-ui.button>
            </x-slot:actions>
        @endcan
    </x-ui.page-header>

    <livewire:role.table />
</x-layouts.app>
