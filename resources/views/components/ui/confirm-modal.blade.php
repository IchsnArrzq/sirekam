@props([
    'show' => false,
    'title' => 'Hapus data?',
    'confirm' => 'delete',
    'cancel' => 'cancelDelete',
    'confirmLabel' => 'Ya, hapus',
    'variant' => 'danger',
    'icon' => 'exclamation-triangle',
])

{{-- Modal konfirmasi yang dikendalikan state Livewire (mis. $deletingId !== null). --}}
@if ($show)
    <div
        class="modal modal-open"
        role="dialog"
        aria-modal="true"
        x-data
        x-on:keydown.escape.window="$wire.{{ $cancel }}()"
        wire:key="confirm-modal-{{ $confirm }}"
    >
        <div class="modal-box max-w-md">
            <div class="flex gap-4">
                <div @class([
                    'grid size-10 shrink-0 place-items-center rounded-full',
                    'bg-error/10 text-error' => $variant === 'danger',
                    'bg-warning/10 text-warning' => $variant === 'warning',
                    'bg-primary/10 text-primary' => $variant === 'primary',
                ])>
                    <x-ui.icon :name="$icon" class="size-5" />
                </div>
                <div class="min-w-0">
                    <h3 class="text-lg font-semibold">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-base-content/70">
                        @if ($slot->hasActualContent())
                            {{ $slot }}
                        @else
                            Data yang dihapus tidak dapat dikembalikan.
                        @endif
                    </p>
                </div>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" wire:click="{{ $cancel }}">Batal</button>
                <button
                    type="button"
                    @class([
                        'btn',
                        'btn-error' => $variant === 'danger',
                        'btn-warning' => $variant === 'warning',
                        'btn-primary' => $variant === 'primary',
                    ])
                    wire:click="{{ $confirm }}"
                    wire:loading.attr="disabled"
                    wire:target="{{ $confirm }}"
                >
                    <span wire:loading wire:target="{{ $confirm }}" class="loading loading-spinner loading-sm"></span>
                    {{ $confirmLabel }}
                </button>
            </div>
        </div>
        <div class="modal-backdrop" wire:click="{{ $cancel }}"></div>
    </div>
@endif
