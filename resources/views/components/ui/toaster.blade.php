{{--
    Toast global. Dari Livewire: $this->dispatch('notify', message: '...', type: 'success')
    Setelah redirect: session()->flash('toast', ['message' => '...', 'type' => 'success'])
--}}
<div
    x-data="toaster(@js(session('toast')))"
    x-on:notify.window="add($event.detail)"
    class="toast toast-end toast-top z-60"
    aria-live="polite"
>
    <template x-for="item in items" :key="item.id">
        <div
            role="alert"
            class="alert alert-soft max-w-sm shadow-lg"
            :class="{
                'alert-success': item.type === 'success',
                'alert-error': item.type === 'error',
                'alert-warning': item.type === 'warning',
                'alert-info': item.type === 'info',
            }"
            x-transition.opacity
        >
            <span class="whitespace-normal text-sm" x-text="item.message"></span>
            <button type="button" class="btn btn-circle btn-ghost btn-xs" x-on:click="remove(item.id)" aria-label="Tutup">
                <x-ui.icon name="x-mark" class="size-4" />
            </button>
        </div>
    </template>
</div>
