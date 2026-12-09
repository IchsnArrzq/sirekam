<?php

namespace App\DTOs;

/**
 * Parameter listing tabel (search, sort, paging, filter) dari Livewire ke repository.
 */
final readonly class ListQueryData
{
    public const array PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public string $search;

    public ?string $sortBy;

    public string $sortDirection;

    public int $perPage;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function __construct(
        string $search = '',
        ?string $sortBy = null,
        string $sortDirection = 'asc',
        int $perPage = 10,
        public array $filters = [],
    ) {
        $this->search = trim($search);
        $this->sortBy = $sortBy ?: null;
        $this->sortDirection = $sortDirection === 'desc' ? 'desc' : 'asc';
        $this->perPage = in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : self::PER_PAGE_OPTIONS[0];
    }

    /**
     * Nilai filter, atau null bila kosong.
     */
    public function filter(string $key): mixed
    {
        $value = $this->filters[$key] ?? null;

        return filled($value) ? $value : null;
    }
}
