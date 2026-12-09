<?php

namespace App\Repositories;

use App\DTOs\ListQueryData;
use App\Models\MedicalRecord;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends BaseRepository<MedicalRecord>
 */
class MedicalRecordRepository extends BaseRepository
{
    protected array $searchable = [
        'visit.visit_number',
        'visit.patient.name',
        'visit.patient.medical_record_number',
        'diagnosis.code',
        'diagnosis.name',
    ];

    protected array $sortable = ['examined_at', 'created_at'];

    protected array $with = ['visit.patient', 'visit.polyclinic', 'visit.doctor', 'diagnosis'];

    protected string $defaultSort = 'examined_at';

    protected function model(): string
    {
        return MedicalRecord::class;
    }

    protected function applyFilters(Builder $query, ListQueryData $params): void
    {
        $query
            ->when($params->filter('patient_id'), fn (Builder $query, $id) => $query->whereRelation('visit', 'patient_id', $id))
            ->when($params->filter('diagnosis_id'), fn (Builder $query, $id) => $query->where('diagnosis_id', $id))
            ->when($params->filter('examined_date'), fn (Builder $query, string $date) => $query->whereDate('examined_at', $date));
    }
}
