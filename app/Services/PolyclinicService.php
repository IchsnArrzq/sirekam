<?php

namespace App\Services;

use App\DTOs\ListQueryData;
use App\DTOs\PolyclinicData;
use App\Exceptions\BusinessRuleException;
use App\Models\Polyclinic;
use App\Repositories\PolyclinicRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PolyclinicService
{
    public function __construct(private readonly PolyclinicRepository $polyclinics) {}

    /**
     * @return LengthAwarePaginator<int, Polyclinic>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->polyclinics->paginate($params);
    }

    public function findOrFail(int $id): Polyclinic
    {
        return $this->polyclinics->findOrFail($id);
    }

    public function create(PolyclinicData $data): Polyclinic
    {
        return $this->polyclinics->create($data->toArray());
    }

    public function update(Polyclinic $polyclinic, PolyclinicData $data): Polyclinic
    {
        return $this->polyclinics->update($polyclinic, $data->toArray());
    }

    public function delete(Polyclinic $polyclinic): void
    {
        if ($this->polyclinics->isUsed($polyclinic)) {
            throw new BusinessRuleException('Poliklinik tidak dapat dihapus karena masih memiliki dokter atau kunjungan. Nonaktifkan saja.');
        }

        $this->polyclinics->delete($polyclinic);
    }

    /**
     * Poliklinik aktif untuk pilihan dropdown.
     *
     * @return list<array{value: int, label: string}>
     */
    public function options(): array
    {
        return $this->polyclinics->active()
            ->map(fn (Polyclinic $polyclinic): array => ['value' => $polyclinic->id, 'label' => $polyclinic->name])
            ->all();
    }
}
