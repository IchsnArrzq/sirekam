<x-layouts.app title="Ubah Pengguna">
    <x-ui.page-header
        title="Ubah Pengguna"
        :subtitle="$user->email"
        :breadcrumbs="['Pengguna' => route('users.index'), $user->name => route('users.show', $user), 'Ubah' => null]"
    />

    <livewire:user.form :user="$user" />
</x-layouts.app>
