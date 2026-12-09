<?php

namespace App\Repositories;

use App\DTOs\ListQueryData;
use App\Enums\VisitStatus;
use App\Models\Visit;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends BaseRepository<Visit>
 */
class VisitRepository extends BaseRepository
{
    protected array $searchable = ['visit_number', 'patient.name', 'patient.medical_record_number'];

    protected array $sortable = ['visit_number', 'visit_date', 'status', 'created_at'];

    protected array $with = ['patient', 'polyclinic', 'doctor'];

    protected string $defaultSort = 'visit_date';

    protected function model(): string
    {
        return Visit::class;
    }

    protected function listQuery(): Builder
    {
        return parent::listQuery()->withExists('medicalRecord');
    }

    protected function applyFilters(Builder $query, ListQueryData $params): void
    {
        $query
            ->when($params->filter('status'), fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($params->filter('visit_date'), fn (Builder $query, string $date) => $query->whereDate('visit_date', $date))
            ->when($params->filter('polyclinic_id'), fn (Builder $query, $id) => $query->where('polyclinic_id', $id))
            ->when($params->filter('patient_id'), fn (Builder $query, $id) => $query->where('patient_id', $id));
    }

    /**
     * Pasien masih punya kunjungan aktif di poli yang sama pada tanggal tersebut.
     */
    public function hasActiveVisit(int $patientId, int $polyclinicId, CarbonInterface $date, ?int $exceptVisitId = null): bool
    {
        return $this->query()
            ->where('patient_id', $patientId)
            ->where('polyclinic_id', $polyclinicId)
            ->whereDate('visit_date', $date)
            ->whereIn('status', [VisitStatus::Waiting, VisitStatus::InProgress])
            ->when($exceptVisitId, fn (Builder $query, int $id) => $query->whereKeyNot($id))
            ->exists();
    }

    /**
     * Kunjungan yang belum memiliki rekam medis dan belum dibatalkan.
     *
     * @return Collection<int, Visit>
     */
    public function searchAwaitingExamination(string $term, int $limit = 20): Collection
    {
        $query = $this->query()
            ->with(['patient:id,name,medical_record_number', 'polyclinic:id,name'])
            ->whereIn('status', [VisitStatus::Waiting, VisitStatus::InProgress])
            ->whereDoesntHave('medicalRecord');

        $this->applySearch($query, $term);

        return $query->orderByDesc('visit_date')->orderByDesc('id')->limit($limit)->get();
    }

    public function countOn(CarbonInterface $date, ?VisitStatus $status = null): int
    {
        return $this->query()
            ->whereDate('visit_date', $date)
            ->when($status, fn (Builder $query, VisitStatus $status) => $query->where('status', $status))
            ->count();
    }

    /**
     * @return Collection<int, Visit>
     */
    public function latestOn(CarbonInterface $date, int $limit = 8): Collection
    {
        return $this->query()
            ->with(['patient:id,name,medical_record_number', 'polyclinic:id,name', 'doctor:id,name'])
            ->whereDate('visit_date', $date)
            ->latest('id')
            ->limit($limit)
            ->get();
    }
}
