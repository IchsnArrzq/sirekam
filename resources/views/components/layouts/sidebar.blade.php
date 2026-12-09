{{-- Menu dari config/navigation.php, tampil sesuai permission user. --}}
<aside class="flex min-h-full w-64 flex-col border-r border-base-300 bg-base-100">
    <a href="{{ route('dashboard') }}" wire:navigate class="flex h-16 shrink-0 items-center gap-3 border-b border-base-300 px-5">
        <span class="grid size-9 place-items-center rounded-box bg-primary text-primary-content">
            <x-ui.icon name="heart" class="size-5" />
        </span>
        <span class="leading-tight">
            <span class="block font-semibold">{{ config('app.name') }}</span>
            <span class="block text-xs text-base-content/60">Sistem Informasi Rekam Medis</span>
        </span>
    </a>

    <ul class="menu w-full flex-1 gap-1 p-3">
        @foreach (config('navigation') as $item)
            @can($item['permission'])
                <x-layouts.nav-link :item="$item" />
            @endcan
        @endforeach
    </ul>

    <p class="border-t border-base-300 px-5 py-3 text-xs text-base-content/40">
        &copy; {{ now()->year }} {{ config('app.name') }}
    </p>
</aside>
