<?php

namespace App\Livewire\Doctor;

use App\DTOs\DoctorData;
use App\Livewire\Concerns\InteractsWithToast;
use App\Models\Doctor;
use App\Services\DoctorService;
use App\Services\PolyclinicService;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class Form extends Component
{
    use InteractsWithToast;

    public ?Doctor $doctor = null;

    public ?int $polyclinic_id = null;

    public string $name = '';

    public string $license_number = '';

    public string $specialization = '';

    public string $phone = '';

    public bool $is_active = true;

    public function mount(?Doctor $doctor = null): void
    {
        $this->authorize($doctor ? 'doctor.update' : 'doctor.create');

        if ($doctor) {
            $this->doctor = $doctor;
            $this->fill([
                'polyclinic_id' => $doctor->polyclinic_id,
                'name' => $doctor->name,
                'license_number' => $doctor->license_number,
                'specialization' => (string) $doctor->specialization,
                'phone' => (string) $doctor->phone,
                'is_active' => $doctor->is_active,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'polyclinic_id' => ['required', 'integer', Rule::exists('polyclinics', 'id')],
            'name' => ['required', 'string', 'max:150'],
            'license_number' => ['required', 'string', 'max:50', Rule::unique('doctors', 'license_number')->ignore($this->doctor)],
            'specialization' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'polyclinic_id' => 'poliklinik',
            'name' => 'nama dokter',
            'license_number' => 'nomor SIP',
            'specialization' => 'spesialisasi',
            'phone' => 'nomor telepon',
        ];
    }

    public function save(DoctorService $doctors): void
    {
        $this->authorize($this->doctor ? 'doctor.update' : 'doctor.create');

        $data = DoctorData::fromArray($this->validate());

        $doctor = $this->doctor ? $doctors->update($this->doctor, $data) : $doctors->create($data);

        $this->flashToast($this->doctor ? 'Data dokter berhasil diperbarui.' : 'Dokter berhasil ditambahkan.');
        $this->redirectRoute('doctors.show', ['doctor' => $doctor], navigate: true);
    }

    public function render(PolyclinicService $polyclinics): View
    {
        return view('livewire.doctor.form', [
            'polyclinicOptions' => $polyclinics->options(),
        ]);
    }
}
