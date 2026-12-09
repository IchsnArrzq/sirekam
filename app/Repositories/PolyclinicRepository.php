<?php

namespace App\Repositories;

use App\DTOs\ListQueryData;
use App\Models\Polyclinic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Polyclinic>
 */
class PolyclinicRepository extends BaseRepository
{
    protected array $searchable = ['code', 'name'];

    protected array $sortable = ['code', 'name', 'doctors_count', 'created_at'];

    protected array $withCount = ['doctors'];

    protected string $defaultSort = 'name';

    protected string $defaultDirection = 'asc';

    protected function model(): string
    {
        return Polyclinic::class;
    }

    protected function applyFilters(Builder $query, ListQueryData $params): void
    {
        $query->when(
            $params->filter('is_active') !== null,
            fn (Builder $query) => $query->where('is_active', (bool) $params->filter('is_active')),
        );
    }

    /**
     * @return Collection<int, Polyclinic>
     */
    public function active(): Collection
    {
        return $this->query()->active()->orderBy('name')->get(['id', 'code', 'name']);
    }

    public function isUsed(Polyclinic $polyclinic): bool
    {
        return $polyclinic->doctors()->exists() || $polyclinic->visits()->exists();
    }
}
