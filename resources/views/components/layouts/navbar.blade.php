@php
    $user = auth()->user();
    $roleName = $user->getRoleNames()->first();
    $initials = collect(explode(' ', $user->name))->take(2)->map(fn (string $word): string => mb_substr($word, 0, 1))->implode('');
@endphp

<header class="navbar sticky top-0 z-30 h-16 gap-2 border-b border-base-300 bg-base-100/90 px-4 backdrop-blur lg:px-6">
    <div class="flex-none lg:hidden">
        <label for="app-drawer" class="btn btn-square btn-ghost" aria-label="Buka menu">
            <x-ui.icon name="bars-3" class="size-6" />
        </label>
    </div>

    <div class="flex-1">
        <p class="hidden text-sm text-base-content/60 sm:block">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    <div class="flex items-center gap-1">
        <button type="button" x-data="themeToggle" x-on:click="toggle()" class="btn btn-square btn-ghost" aria-label="Ganti tema terang/gelap">
            <x-ui.icon name="moon" class="size-5" x-show="!dark" />
            <x-ui.icon name="sun" class="size-5" x-show="dark" x-cloak />
        </button>

        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost gap-2 px-2">
                <div class="avatar avatar-placeholder">
                    <div class="w-8 rounded-full bg-primary/15 text-primary">
                        <span class="text-xs font-semibold uppercase">{{ $initials }}</span>
                    </div>
                </div>
                <span class="hidden text-left leading-tight sm:block">
                    <span class="block text-sm font-medium">{{ $user->name }}</span>
                    <span class="block text-xs font-normal text-base-content/60">{{ $roleName ? \Illuminate\Support\Str::headline($roleName) : '-' }}</span>
                </span>
                <x-ui.icon name="chevron-down" class="size-4 opacity-60" />
            </div>

            <ul tabindex="0" class="dropdown-content menu z-40 mt-2 w-56 rounded-box border border-base-300 bg-base-100 p-2 shadow-lg">
                <li class="menu-title truncate">{{ $user->email }}</li>
                <li>
                    <button type="submit" form="logout-form" class="text-error">
                        <x-ui.icon name="arrow-right-start-on-rectangle" class="size-4" />
                        Keluar
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
        @csrf
    </form>
</header>
