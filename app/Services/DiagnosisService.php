<?php

namespace App\Services;

use App\DTOs\DiagnosisData;
use App\DTOs\ListQueryData;
use App\Exceptions\BusinessRuleException;
use App\Models\Diagnosis;
use App\Repositories\DiagnosisRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DiagnosisService
{
    public function __construct(private readonly DiagnosisRepository $diagnoses) {}

    /**
     * @return LengthAwarePaginator<int, Diagnosis>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->diagnoses->paginate($params);
    }

    public function findOrFail(int $id): Diagnosis
    {
        return $this->diagnoses->findOrFail($id);
    }

    public function create(DiagnosisData $data): Diagnosis
    {
        return $this->diagnoses->create($data->toArray());
    }

    public function update(Diagnosis $diagnosis, DiagnosisData $data): Diagnosis
    {
        return $this->diagnoses->update($diagnosis, $data->toArray());
    }

    public function delete(Diagnosis $diagnosis): void
    {
        if ($this->diagnoses->isUsed($diagnosis)) {
            throw new BusinessRuleException('Diagnosa tidak dapat dihapus karena sudah dipakai pada rekam medis.');
        }

        $this->diagnoses->delete($diagnosis);
    }

    /**
     * @return list<array{value: int, label: string}>
     */
    public function options(string $term = ''): array
    {
        return $this->diagnoses->search($term, orderBy: 'code')
            ->map(fn (Diagnosis $diagnosis): array => ['value' => $diagnosis->id, 'label' => $diagnosis->displayName()])
            ->all();
    }

    /**
     * @return array{value: int, label: string}|null
     */
    public function option(?int $id): ?array
    {
        $diagnosis = $id ? $this->diagnoses->query()->find($id) : null;

        return $diagnosis ? ['value' => $diagnosis->id, 'label' => $diagnosis->displayName()] : null;
    }
}
