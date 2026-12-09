@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
])

{{-- $breadcrumbs: ['Pasien' => route('patients.index'), 'Tambah' => null] --}}
<div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
    <div class="min-w-0 flex-1 space-y-1">
        @if ($breadcrumbs)
            <nav class="breadcrumbs p-0 text-sm text-base-content/60" aria-label="Breadcrumb">
                <ul>
                    <li><a href="{{ route('dashboard') }}" wire:navigate>Beranda</a></li>
                    @foreach ($breadcrumbs as $label => $url)
                        <li>
                            @if ($url)
                                <a href="{{ $url }}" wire:navigate>{{ $label }}</a>
                            @else
                                <span class="text-base-content/80">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif

        <h1 class="text-2xl font-semibold tracking-tight">{{ $title }}</h1>

        @if ($subtitle)
            <p class="text-sm text-base-content/60">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
