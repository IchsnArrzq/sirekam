<?php

namespace App\Services;

use App\DTOs\DoctorData;
use App\DTOs\ListQueryData;
use App\Exceptions\BusinessRuleException;
use App\Models\Doctor;
use App\Repositories\DoctorRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DoctorService
{
    public function __construct(private readonly DoctorRepository $doctors) {}

    /**
     * @return LengthAwarePaginator<int, Doctor>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->doctors->paginate($params);
    }

    public function findOrFail(int $id): Doctor
    {
        return $this->doctors->findOrFail($id);
    }

    public function create(DoctorData $data): Doctor
    {
        return $this->doctors->create($data->toArray());
    }

    public function update(Doctor $doctor, DoctorData $data): Doctor
    {
        return $this->doctors->update($doctor, $data->toArray());
    }

    public function delete(Doctor $doctor): void
    {
        if ($this->doctors->isUsed($doctor)) {
            throw new BusinessRuleException('Dokter tidak dapat dihapus karena sudah memiliki kunjungan. Nonaktifkan saja.');
        }

        $this->doctors->delete($doctor);
    }

    /**
     * Dokter aktif pada sebuah poliklinik untuk pilihan dropdown.
     *
     * @return list<array{value: int, label: string}>
     */
    public function optionsForPolyclinic(?int $polyclinicId): array
    {
        if (! $polyclinicId) {
            return [];
        }

        return $this->doctors->activeByPolyclinic($polyclinicId)
            ->map(fn (Doctor $doctor): array => [
                'value' => $doctor->id,
                'label' => $doctor->specialization ? "{$doctor->name} ({$doctor->specialization})" : $doctor->name,
            ])
            ->all();
    }
}
