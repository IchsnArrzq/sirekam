<?php

namespace App\Livewire\Concerns;

use App\Exceptions\BusinessRuleException;

/**
 * Alur hapus dengan modal konfirmasi. Komponen cukup mengimplementasikan destroy().
 */
trait ConfirmsDeletion
{
    public ?int $deletingId = null;

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function delete(): void
    {
        if ($this->deletingId === null) {
            return;
        }

        try {
            $this->destroy($this->deletingId);
            $this->notify('Data berhasil dihapus.');
        } catch (BusinessRuleException $exception) {
            $this->notify($exception->getMessage(), 'error');
        } finally {
            $this->deletingId = null;
        }
    }

    /**
     * Otorisasi lalu hapus data melalui service.
     */
    abstract protected function destroy(int $id): void;
}
