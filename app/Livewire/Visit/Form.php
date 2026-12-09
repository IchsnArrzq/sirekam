<?php

namespace App\Livewire\Visit;

use App\DTOs\VisitData;
use App\Enums\PaymentMethod;
use App\Exceptions\BusinessRuleException;
use App\Livewire\Concerns\InteractsWithToast;
use App\Models\Visit;
use App\Services\DoctorService;
use App\Services\PatientService;
use App\Services\PolyclinicService;
use App\Services\VisitService;
use App\UseCases\Visit\RegisterVisitUseCase;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Renderless;
use Livewire\Component;

class Form extends Component
{
    use InteractsWithToast;

    public ?Visit $visit = null;

    public ?int $patient_id = null;

    public ?int $polyclinic_id = null;

    public ?int $doctor_id = null;

    public string $visit_date = '';

    public string $payment_method = '';

    public string $complaint = '';

    private PatientService $patients;

    public function boot(PatientService $patients): void
    {
        $this->patients = $patients;
    }

    public function mount(?Visit $visit = null, ?int $patientId = null): void
    {
        $this->authorize($visit ? 'visit.update' : 'visit.create');

        if ($visit) {
            $this->visit = $visit;
            $this->fill([
                'patient_id' => $visit->patient_id,
                'polyclinic_id' => $visit->polyclinic_id,
                'doctor_id' => $visit->doctor_id,
                'visit_date' => $visit->visit_date->toDateString(),
                'payment_method' => $visit->payment_method->value,
                'complaint' => (string) $visit->complaint,
            ]);

            return;
        }

        $this->patient_id = $patientId;
        $this->visit_date = today()->toDateString();
        $this->payment_method = PaymentMethod::General->value;
    }

    public function updatedPolyclinicId(): void
    {
        $this->doctor_id = null;
    }

    /**
     * Pencarian pasien untuk search-select (mode remote).
     *
     * @return list<array{value: int, label: string}>
     */
    #[Renderless]
    public function searchPatients(string $term = ''): array
    {
        return $this->patients->options($term);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', Rule::exists('patients', 'id')],
            'polyclinic_id' => ['required', 'integer', Rule::exists('polyclinics', 'id')->where('is_active', true)],
            'doctor_id' => ['required', 'integer', Rule::exists('doctors', 'id')->where('polyclinic_id', $this->polyclinic_id)],
            'visit_date' => ['required', 'date', Rule::when(! $this->visit, ['after_or_equal:today'])],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'complaint' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'patient_id' => 'pasien',
            'polyclinic_id' => 'poliklinik',
            'doctor_id' => 'dokter',
            'visit_date' => 'tanggal kunjungan',
            'payment_method' => 'cara bayar',
            'complaint' => 'keluhan',
        ];
    }

    public function save(RegisterVisitUseCase $registerVisit, VisitService $visits): void
    {
        $this->authorize($this->visit ? 'visit.update' : 'visit.create');

        $data = VisitData::fromArray($this->validate());

        try {
            $visit = $this->visit ? $visits->update($this->visit, $data) : $registerVisit->handle($data);
        } catch (BusinessRuleException $exception) {
            $this->notify($exception->getMessage(), 'error');

            return;
        }

        $this->flashToast($this->visit
            ? 'Data kunjungan berhasil diperbarui.'
            : "Kunjungan {$visit->visit_number} berhasil didaftarkan.");

        $this->redirectRoute('visits.show', ['visit' => $visit], navigate: true);
    }

    public function render(PolyclinicService $polyclinics, DoctorService $doctors): View
    {
        return view('livewire.visit.form', [
            'selectedPatient' => $this->patients->option($this->patient_id),
            'polyclinicOptions' => $polyclinics->options(),
            'doctorOptions' => $doctors->optionsForPolyclinic($this->polyclinic_id),
            'paymentOptions' => PaymentMethod::options(),
        ]);
    }
}
