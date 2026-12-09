<x-layouts.app title="Tambah Pengguna">
    <x-ui.page-header
        title="Tambah Pengguna"
        :breadcrumbs="['Pengguna' => route('users.index'), 'Tambah' => null]"
    />

    <livewire:user.form />
</x-layouts.app>
