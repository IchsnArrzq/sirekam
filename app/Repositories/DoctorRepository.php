<?php

namespace App\Repositories;

use App\DTOs\ListQueryData;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Doctor>
 */
class DoctorRepository extends BaseRepository
{
    protected array $searchable = ['name', 'license_number', 'specialization', 'polyclinic.name'];

    protected array $sortable = ['name', 'license_number', 'created_at'];

    protected array $with = ['polyclinic'];

    protected string $defaultSort = 'name';

    protected string $defaultDirection = 'asc';

    protected function model(): string
    {
        return Doctor::class;
    }

    protected function applyFilters(Builder $query, ListQueryData $params): void
    {
        $query
            ->when($params->filter('polyclinic_id'), fn (Builder $query, $id) => $query->where('polyclinic_id', $id))
            ->when(
                $params->filter('is_active') !== null,
                fn (Builder $query) => $query->where('is_active', (bool) $params->filter('is_active')),
            );
    }

    /**
     * @return Collection<int, Doctor>
     */
    public function activeByPolyclinic(int $polyclinicId): Collection
    {
        return $this->query()
            ->active()
            ->where('polyclinic_id', $polyclinicId)
            ->orderBy('name')
            ->get(['id', 'name', 'specialization']);
    }

    public function isUsed(Doctor $doctor): bool
    {
        return $doctor->visits()->exists();
    }
}
