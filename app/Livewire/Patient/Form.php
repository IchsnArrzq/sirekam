<?php

namespace App\Livewire\Patient;

use App\DTOs\PatientData;
use App\Enums\BloodType;
use App\Enums\Gender;
use App\Livewire\Concerns\InteractsWithToast;
use App\Models\Patient;
use App\Services\PatientService;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class Form extends Component
{
    use InteractsWithToast;

    public ?Patient $patient = null;

    public string $name = '';

    public string $nik = '';

    public string $bpjs_number = '';

    public string $gender = '';

    public string $birth_place = '';

    public string $birth_date = '';

    public string $blood_type = '';

    public string $phone = '';

    public string $address = '';

    public function mount(?Patient $patient = null): void
    {
        $this->authorize($patient ? 'patient.update' : 'patient.create');

        if ($patient) {
            $this->patient = $patient;
            $this->fill([
                'name' => $patient->name,
                'nik' => (string) $patient->nik,
                'bpjs_number' => (string) $patient->bpjs_number,
                'gender' => $patient->gender->value,
                'birth_place' => (string) $patient->birth_place,
                'birth_date' => $patient->birth_date->toDateString(),
                'blood_type' => (string) $patient->blood_type?->value,
                'phone' => (string) $patient->phone,
                'address' => (string) $patient->address,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'digits:16', Rule::unique('patients', 'nik')->ignore($this->patient)],
            'bpjs_number' => ['nullable', 'digits:13'],
            'gender' => ['required', Rule::enum(Gender::class)],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'blood_type' => ['nullable', Rule::enum(BloodType::class)],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'name' => 'nama',
            'nik' => 'NIK',
            'bpjs_number' => 'nomor BPJS',
            'gender' => 'jenis kelamin',
            'birth_place' => 'tempat lahir',
            'birth_date' => 'tanggal lahir',
            'blood_type' => 'golongan darah',
            'phone' => 'nomor telepon',
            'address' => 'alamat',
        ];
    }

    public function save(PatientService $patients): void
    {
        $this->authorize($this->patient ? 'patient.update' : 'patient.create');

        $data = PatientData::fromArray($this->validate());

        if ($this->patient) {
            $patient = $patients->update($this->patient, $data);
            $this->flashToast('Data pasien berhasil diperbarui.');
        } else {
            $patient = $patients->create($data);
            $this->flashToast("Pasien berhasil didaftarkan dengan nomor rekam medis {$patient->medical_record_number}.");
        }

        $this->redirectRoute('patients.show', ['patient' => $patient], navigate: true);
    }

    public function render(): View
    {
        return view('livewire.patient.form', [
            'genderOptions' => Gender::options(),
            'bloodTypeOptions' => BloodType::options(),
        ]);
    }
}
