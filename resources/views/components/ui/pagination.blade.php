{{-- View paginasi Livewire bergaya daisyUI (dipakai lewat WithDataTable::paginationView()). --}}
@php
    $pageName = $paginator->getPageName();
@endphp

<div class="flex flex-col items-center justify-between gap-3 border-t border-base-300 px-4 py-3 sm:flex-row">
    <p class="text-sm text-base-content/60">
        @if ($paginator->total() > 0)
            Menampilkan
            <span class="font-medium text-base-content">{{ $paginator->firstItem() }}</span>–<span class="font-medium text-base-content">{{ $paginator->lastItem() }}</span>
            dari <span class="font-medium text-base-content">{{ $paginator->total() }}</span> data
        @else
            Tidak ada data
        @endif
    </p>

    @if ($paginator->hasPages())
        <nav class="join" role="navigation" aria-label="Navigasi halaman">
            <button
                type="button"
                class="join-item btn btn-sm"
                wire:click="previousPage('{{ $pageName }}')"
                wire:loading.attr="disabled"
                @disabled($paginator->onFirstPage())
                aria-label="Sebelumnya"
            >
                <x-ui.icon name="chevron-left" class="size-4" />
            </button>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <button type="button" class="join-item btn btn-sm btn-disabled" disabled>{{ $element }}</button>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <button
                            type="button"
                            wire:key="paginator-{{ $pageName }}-{{ $page }}"
                            @class(['join-item btn btn-sm', 'btn-primary' => $page == $paginator->currentPage()])
                            wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                            @if ($page == $paginator->currentPage()) aria-current="page" @endif
                        >
                            {{ $page }}
                        </button>
                    @endforeach
                @endif
            @endforeach

            <button
                type="button"
                class="join-item btn btn-sm"
                wire:click="nextPage('{{ $pageName }}')"
                wire:loading.attr="disabled"
                @disabled(! $paginator->hasMorePages())
                aria-label="Berikutnya"
            >
                <x-ui.icon name="chevron-right" class="size-4" />
            </button>
        </nav>
    @endif
</div>
