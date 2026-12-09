<?php

namespace App\Livewire\Concerns;

use App\DTOs\ListQueryData;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

/**
 * State tabel bersama: pencarian, sorting, jumlah baris, dan paginasi.
 */
trait WithDataTable
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $sortBy = '';

    #[Url(except: 'asc')]
    public string $sortDirection = 'asc';

    public int $perPage = 10;

    /**
     * Setiap perubahan pencarian/filter dari UI kembali ke halaman pertama.
     */
    public function updatedWithDataTable(): void
    {
        $this->resetPage();
    }

    public function sort(string $column): void
    {
        $this->sortDirection = $this->sortBy === $column && $this->sortDirection === 'asc' ? 'desc' : 'asc';
        $this->sortBy = $column;
        $this->resetPage();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function listQuery(array $filters = []): ListQueryData
    {
        return new ListQueryData(
            search: $this->search,
            sortBy: $this->sortBy,
            sortDirection: $this->sortDirection,
            perPage: $this->perPage,
            filters: $filters,
        );
    }

    public function paginationView(): string
    {
        return 'components.ui.pagination';
    }
}
