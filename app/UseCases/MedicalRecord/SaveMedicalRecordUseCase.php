<?php

namespace App\UseCases\MedicalRecord;

use App\Actions\Visit\ChangeVisitStatusAction;
use App\DTOs\MedicalRecordData;
use App\Enums\VisitStatus;
use App\Exceptions\BusinessRuleException;
use App\Models\MedicalRecord;
use App\Models\User;
use App\Models\Visit;
use App\Repositories\MedicalRecordRepository;
use App\Repositories\VisitRepository;
use Illuminate\Support\Facades\DB;

/**
 * Menyimpan hasil pemeriksaan (SOAP) dan menuntaskan kunjungan dalam satu transaksi.
 */
class SaveMedicalRecordUseCase
{
    public function __construct(
        private readonly MedicalRecordRepository $medicalRecords,
        private readonly VisitRepository $visits,
        private readonly ChangeVisitStatusAction $changeVisitStatus,
    ) {}

    public function handle(MedicalRecordData $data, User $recorder, ?MedicalRecord $medicalRecord = null): MedicalRecord
    {
        return DB::transaction(function () use ($data, $recorder, $medicalRecord): MedicalRecord {
            /** @var Visit $visit */
            $visit = $this->visits->query()->lockForUpdate()->findOrFail($data->visitId);

            $this->ensureCanBeRecorded($visit, $medicalRecord);

            $attributes = [...$data->toArray(), 'recorded_by' => $recorder->id];

            $medicalRecord = $medicalRecord
                ? $this->medicalRecords->update($medicalRecord, $attributes)
                : $this->medicalRecords->create($attributes);

            $this->completeVisit($visit);

            return $medicalRecord;
        });
    }

    private function ensureCanBeRecorded(Visit $visit, ?MedicalRecord $medicalRecord): void
    {
        if ($visit->status === VisitStatus::Cancelled) {
            throw new BusinessRuleException('Kunjungan sudah dibatalkan sehingga tidak dapat diisi rekam medis.');
        }

        if ($medicalRecord && $medicalRecord->visit_id !== $visit->id) {
            throw new BusinessRuleException('Kunjungan pada rekam medis tidak dapat diganti.');
        }

        if (! $medicalRecord && $visit->medicalRecord()->exists()) {
            throw new BusinessRuleException('Kunjungan ini sudah memiliki rekam medis.');
        }
    }

    private function completeVisit(Visit $visit): void
    {
        if ($visit->status === VisitStatus::Waiting) {
            $visit = $this->changeVisitStatus->handle($visit, VisitStatus::InProgress);
        }

        $this->changeVisitStatus->handle($visit, VisitStatus::Completed);
    }
}
