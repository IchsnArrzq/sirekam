<?php

namespace App\Repositories;

use App\Models\Diagnosis;

/**
 * @extends BaseRepository<Diagnosis>
 */
class DiagnosisRepository extends BaseRepository
{
    protected array $searchable = ['code', 'name'];

    protected array $sortable = ['code', 'name', 'medical_records_count'];

    protected array $withCount = ['medicalRecords'];

    protected string $defaultSort = 'code';

    protected string $defaultDirection = 'asc';

    protected function model(): string
    {
        return Diagnosis::class;
    }

    public function isUsed(Diagnosis $diagnosis): bool
    {
        return $diagnosis->medicalRecords()->exists();
    }
}
