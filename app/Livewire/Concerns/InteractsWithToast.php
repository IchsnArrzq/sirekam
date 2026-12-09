<?php

namespace App\Livewire\Concerns;

trait InteractsWithToast
{
    /**
     * Toast langsung di halaman saat ini.
     */
    protected function notify(string $message, string $type = 'success'): void
    {
        $this->dispatch('notify', message: $message, type: $type);
    }

    /**
     * Toast yang tampil setelah redirect.
     */
    protected function flashToast(string $message, string $type = 'success'): void
    {
        session()->flash('toast', ['message' => $message, 'type' => $type]);
    }
}
