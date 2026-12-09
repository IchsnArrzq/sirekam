<?php

namespace App\Services;

use App\Actions\Patient\GenerateMedicalRecordNumberAction;
use App\DTOs\ListQueryData;
use App\DTOs\PatientData;
use App\Exceptions\BusinessRuleException;
use App\Models\Patient;
use App\Repositories\PatientRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PatientService
{
    public function __construct(
        private readonly PatientRepository $patients,
        private readonly GenerateMedicalRecordNumberAction $generateMedicalRecordNumber,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Patient>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->patients->paginate($params);
    }

    public function findOrFail(int $id): Patient
    {
        return $this->patients->findOrFail($id);
    }

    public function create(PatientData $data): Patient
    {
        return DB::transaction(fn (): Patient => $this->patients->create([
            ...$data->toArray(),
            'medical_record_number' => $this->generateMedicalRecordNumber->handle(),
        ]));
    }

    public function update(Patient $patient, PatientData $data): Patient
    {
        return $this->patients->update($patient, $data->toArray());
    }

    public function delete(Patient $patient): void
    {
        if ($this->patients->hasVisits($patient)) {
            throw new BusinessRuleException('Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan.');
        }

        $this->patients->delete($patient);
    }

    /**
     * @return list<array{value: int, label: string}>
     */
    public function options(string $term = ''): array
    {
        return $this->patients->search($term, orderBy: 'name')
            ->map(fn (Patient $patient): array => ['value' => $patient->id, 'label' => $patient->displayName()])
            ->all();
    }

    /**
     * @return array{value: int, label: string}|null
     */
    public function option(?int $id): ?array
    {
        $patient = $id ? $this->patients->query()->find($id) : null;

        return $patient ? ['value' => $patient->id, 'label' => $patient->displayName()] : null;
    }
}
