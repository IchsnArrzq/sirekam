<?php

namespace App\Services;

use App\DTOs\ListQueryData;
use App\Enums\VisitStatus;
use App\Models\MedicalRecord;
use App\Repositories\MedicalRecordRepository;
use App\Repositories\VisitRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class MedicalRecordService
{
    public function __construct(
        private readonly MedicalRecordRepository $medicalRecords,
        private readonly VisitRepository $visits,
    ) {}

    /**
     * @return LengthAwarePaginator<int, MedicalRecord>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->medicalRecords->paginate($params);
    }

    public function findOrFail(int $id): MedicalRecord
    {
        return $this->medicalRecords->findOrFail($id);
    }

    public function detail(MedicalRecord $medicalRecord): MedicalRecord
    {
        return $medicalRecord->load(['visit.patient', 'visit.polyclinic', 'visit.doctor', 'diagnosis', 'recorder']);
    }

    /**
     * Hapus rekam medis dan kembalikan kunjungan ke status Diperiksa.
     */
    public function delete(MedicalRecord $medicalRecord): void
    {
        DB::transaction(function () use ($medicalRecord): void {
            $visit = $medicalRecord->visit;

            $this->medicalRecords->delete($medicalRecord);
            $this->visits->update($visit, ['status' => VisitStatus::InProgress]);
        });
    }
}
