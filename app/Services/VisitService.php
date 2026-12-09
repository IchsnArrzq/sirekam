<?php

namespace App\Services;

use App\Actions\Visit\ChangeVisitStatusAction;
use App\DTOs\ListQueryData;
use App\DTOs\VisitData;
use App\Enums\VisitStatus;
use App\Exceptions\BusinessRuleException;
use App\Models\Visit;
use App\Repositories\DoctorRepository;
use App\Repositories\VisitRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VisitService
{
    public function __construct(
        private readonly VisitRepository $visits,
        private readonly DoctorRepository $doctors,
        private readonly ChangeVisitStatusAction $changeVisitStatus,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Visit>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->visits->paginate($params);
    }

    public function findOrFail(int $id): Visit
    {
        return $this->visits->findOrFail($id);
    }

    public function detail(Visit $visit): Visit
    {
        return $visit->load(['patient', 'polyclinic', 'doctor', 'medicalRecord.diagnosis']);
    }

    /**
     * Aturan jadwal: dokter harus aktif & bertugas di poli terpilih, dan
     * pasien tidak boleh punya kunjungan aktif ganda di poli yang sama pada hari itu.
     */
    public function ensureSchedulable(VisitData $data, ?Visit $except = null): void
    {
        $doctor = $this->doctors->query()->find($data->doctorId);

        if (! $doctor || ! $doctor->is_active || $doctor->polyclinic_id !== $data->polyclinicId) {
            throw new BusinessRuleException('Dokter yang dipilih tidak bertugas di poliklinik tersebut.');
        }

        if ($this->visits->hasActiveVisit($data->patientId, $data->polyclinicId, $data->visitDate, $except?->id)) {
            throw new BusinessRuleException('Pasien sudah memiliki kunjungan aktif di poliklinik ini pada tanggal tersebut.');
        }
    }

    public function update(Visit $visit, VisitData $data): Visit
    {
        if ($visit->status !== VisitStatus::Waiting) {
            throw new BusinessRuleException('Hanya kunjungan berstatus Menunggu yang dapat diubah.');
        }

        $this->ensureSchedulable($data, $visit);

        return $this->visits->update($visit, $data->toArray());
    }

    public function changeStatus(Visit $visit, VisitStatus $status): Visit
    {
        return $this->changeVisitStatus->handle($visit, $status);
    }

    public function delete(Visit $visit): void
    {
        if ($visit->status === VisitStatus::InProgress || $visit->status === VisitStatus::Completed) {
            throw new BusinessRuleException('Kunjungan yang sedang/sudah diperiksa tidak dapat dihapus. Batalkan saja.');
        }

        $this->visits->delete($visit);
    }

    /**
     * Kunjungan yang siap diperiksa untuk pilihan di form rekam medis.
     *
     * @return list<array{value: int, label: string}>
     */
    public function awaitingExaminationOptions(string $term = ''): array
    {
        return $this->visits->searchAwaitingExamination($term)
            ->map(fn (Visit $visit): array => ['value' => $visit->id, 'label' => $this->optionLabel($visit)])
            ->all();
    }

    /**
     * @return array{value: int, label: string}|null
     */
    public function option(?int $id): ?array
    {
        $visit = $id ? $this->visits->query()->with(['patient', 'polyclinic'])->find($id) : null;

        return $visit ? ['value' => $visit->id, 'label' => $this->optionLabel($visit)] : null;
    }

    private function optionLabel(Visit $visit): string
    {
        return "{$visit->visit_number} · {$visit->patient->name} ({$visit->patient->medical_record_number}) · {$visit->polyclinic->name}";
    }
}
