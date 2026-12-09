<x-ui.card>
    <form wire:submit="login" class="space-y-2">
        <h2 class="text-lg font-semibold">Masuk ke akun Anda</h2>

        <x-ui.input wire:model="email" type="email" label="Email" icon="envelope" autocomplete="username" autofocus required />
        <x-ui.input wire:model="password" type="password" label="Kata Sandi" icon="lock-closed" autocomplete="current-password" required />

        <label class="flex w-fit cursor-pointer items-center gap-2 py-2 text-sm">
            <input type="checkbox" wire:model="remember" class="checkbox checkbox-primary checkbox-sm" />
            Ingat saya
        </label>

        <x-ui.button type="submit" icon="arrow-right-end-on-rectangle" loading="login" class="w-full">Masuk</x-ui.button>
    </form>
</x-ui.card>
