<?php

namespace App\Services;

use App\Enums\VisitStatus;
use App\Models\Polyclinic;
use App\Models\Visit;
use App\Repositories\PatientRepository;
use App\Repositories\PolyclinicRepository;
use App\Repositories\VisitRepository;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class DashboardService
{
    public function __construct(
        private readonly PatientRepository $patients,
        private readonly VisitRepository $visits,
        private readonly PolyclinicRepository $polyclinics,
    ) {}

    /**
     * @return array{patients: int, visits: int, waiting: int, completed: int}
     */
    public function summary(CarbonInterface $date): array
    {
        return [
            'patients' => $this->patients->query()->count(),
            'visits' => $this->visits->countOn($date),
            'waiting' => $this->visits->countOn($date, VisitStatus::Waiting),
            'completed' => $this->visits->countOn($date, VisitStatus::Completed),
        ];
    }

    /**
     * @return Collection<int, Visit>
     */
    public function latestVisits(CarbonInterface $date): Collection
    {
        return $this->visits->latestOn($date);
    }

    /**
     * Jumlah kunjungan per poliklinik aktif pada tanggal tertentu.
     *
     * @return Collection<int, Polyclinic>
     */
    public function visitsPerPolyclinic(CarbonInterface $date): Collection
    {
        return $this->polyclinics->query()
            ->active()
            ->withCount(['visits' => fn (Builder $query) => $query->whereDate('visit_date', $date)])
            ->orderByDesc('visits_count')
            ->orderBy('name')
            ->get(['id', 'name']);
    }
}
