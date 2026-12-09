<x-layouts.app title="Ubah Role">
    <x-ui.page-header
        title="Ubah Role"
        :subtitle="\Illuminate\Support\Str::headline($role->name)"
        :breadcrumbs="['Role & Hak Akses' => route('roles.index'), \Illuminate\Support\Str::headline($role->name) => route('roles.show', $role), 'Ubah' => null]"
    />

    <livewire:role.form :role="$role" />
</x-layouts.app>
