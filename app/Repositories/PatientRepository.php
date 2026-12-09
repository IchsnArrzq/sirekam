<?php

namespace App\Repositories;

use App\DTOs\ListQueryData;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends BaseRepository<Patient>
 */
class PatientRepository extends BaseRepository
{
    protected array $searchable = ['medical_record_number', 'name', 'nik', 'bpjs_number'];

    protected array $sortable = ['medical_record_number', 'name', 'birth_date', 'created_at'];

    protected function model(): string
    {
        return Patient::class;
    }

    protected function applyFilters(Builder $query, ListQueryData $params): void
    {
        $query->when($params->filter('gender'), fn (Builder $query, string $gender) => $query->where('gender', $gender));
    }

    public function hasVisits(Patient $patient): bool
    {
        return $patient->visits()->exists();
    }
}
