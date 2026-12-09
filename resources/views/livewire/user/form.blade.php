<form wire:submit="save" class="space-y-6">
    <x-ui.card title="Akun Pengguna">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-2">
            <x-ui.input wire:model="name" label="Nama Lengkap" required autocomplete="off" />
            <x-ui.input wire:model="email" type="email" label="Email" icon="envelope" required autocomplete="off" />
            <x-ui.search-select wire:model="role" label="Role" :options="$roleOptions" placeholder="Pilih role" required hint="Hak akses mengikuti permission role." />
        </div>
    </x-ui.card>

    <x-ui.card title="Kata Sandi" :subtitle="$user ? 'Kosongkan bila tidak ingin mengganti kata sandi.' : 'Minimal 8 karakter.'">
        <div class="grid grid-cols-1 gap-x-6 gap-y-1 md:grid-cols-2">
            <x-ui.input wire:model="password" type="password" label="Kata Sandi" icon="lock-closed" :required="! $user" autocomplete="new-password" />
            <x-ui.input wire:model="password_confirmation" type="password" label="Konfirmasi Kata Sandi" icon="lock-closed" :required="! $user" autocomplete="new-password" />
        </div>
    </x-ui.card>

    <x-ui.form-actions :cancel="$user ? route('users.show', $user) : route('users.index')" />
</form>
