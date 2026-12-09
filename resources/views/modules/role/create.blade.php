<x-layouts.app title="Tambah Role">
    <x-ui.page-header
        title="Tambah Role"
        :breadcrumbs="['Role & Hak Akses' => route('roles.index'), 'Tambah' => null]"
    />

    <livewire:role.form />
</x-layouts.app>
