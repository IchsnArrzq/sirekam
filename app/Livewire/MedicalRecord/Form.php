<?php

namespace App\Livewire\MedicalRecord;

use App\DTOs\MedicalRecordData;
use App\Exceptions\BusinessRuleException;
use App\Livewire\Concerns\InteractsWithToast;
use App\Models\MedicalRecord;
use App\Models\Visit;
use App\Services\DiagnosisService;
use App\Services\VisitService;
use App\UseCases\MedicalRecord\SaveMedicalRecordUseCase;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Renderless;
use Livewire\Component;

class Form extends Component
{
    use InteractsWithToast;

    public ?MedicalRecord $medicalRecord = null;

    public ?int $visit_id = null;

    public ?int $diagnosis_id = null;

    public string $examined_at = '';

    public string $subjective = '';

    public string $blood_pressure = '';

    public string $pulse = '';

    public string $respiratory_rate = '';

    public string $temperature = '';

    public string $weight = '';

    public string $height = '';

    public string $objective = '';

    public string $assessment = '';

    public string $plan = '';

    private VisitService $visits;

    private DiagnosisService $diagnoses;

    public function boot(VisitService $visits, DiagnosisService $diagnoses): void
    {
        $this->visits = $visits;
        $this->diagnoses = $diagnoses;
    }

    public function mount(?MedicalRecord $medicalRecord = null, ?int $visitId = null): void
    {
        $this->authorize($medicalRecord ? 'medical-record.update' : 'medical-record.create');

        if ($medicalRecord) {
            $this->medicalRecord = $medicalRecord;
            $this->fill([
                'visit_id' => $medicalRecord->visit_id,
                'diagnosis_id' => $medicalRecord->diagnosis_id,
                'examined_at' => $medicalRecord->examined_at->format('Y-m-d H:i'),
                'subjective' => $medicalRecord->subjective,
                'blood_pressure' => (string) $medicalRecord->blood_pressure,
                'pulse' => (string) $medicalRecord->pulse,
                'respiratory_rate' => (string) $medicalRecord->respiratory_rate,
                'temperature' => (string) $medicalRecord->temperature,
                'weight' => (string) $medicalRecord->weight,
                'height' => (string) $medicalRecord->height,
                'objective' => (string) $medicalRecord->objective,
                'assessment' => (string) $medicalRecord->assessment,
                'plan' => $medicalRecord->plan,
            ]);

            return;
        }

        $this->visit_id = $visitId;
        $this->examined_at = now()->format('Y-m-d H:i');
    }

    /**
     * Ringkasan kunjungan terpilih untuk panel info pasien.
     */
    #[Computed]
    public function selectedVisit(): ?Visit
    {
        return $this->visit_id
            ? $this->visits->detail($this->visits->findOrFail($this->visit_id))
            : null;
    }

    /**
     * @return list<array{value: int, label: string}>
     */
    #[Renderless]
    public function searchVisits(string $term = ''): array
    {
        return $this->visits->awaitingExaminationOptions($term);
    }

    /**
     * @return list<array{value: int, label: string}>
     */
    #[Renderless]
    public function searchDiagnoses(string $term = ''): array
    {
        return $this->diagnoses->options($term);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'visit_id' => [
                'required',
                'integer',
                Rule::exists('visits', 'id'),
                Rule::unique('medical_records', 'visit_id')->ignore($this->medicalRecord),
            ],
            'diagnosis_id' => ['required', 'integer', Rule::exists('diagnoses', 'id')],
            'examined_at' => ['required', 'date_format:Y-m-d H:i', 'before_or_equal:now'],
            'subjective' => ['required', 'string', 'max:2000'],
            'blood_pressure' => ['nullable', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'pulse' => ['nullable', 'integer', 'between:20,250'],
            'respiratory_rate' => ['nullable', 'integer', 'between:5,80'],
            'temperature' => ['nullable', 'numeric', 'between:30,45'],
            'weight' => ['nullable', 'numeric', 'between:0.5,400'],
            'height' => ['nullable', 'numeric', 'between:20,250'],
            'objective' => ['nullable', 'string', 'max:2000'],
            'assessment' => ['nullable', 'string', 'max:2000'],
            'plan' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'visit_id.unique' => 'Kunjungan ini sudah memiliki rekam medis.',
            'blood_pressure.regex' => 'Format tekanan darah harus sistolik/diastolik, contoh 120/80.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'visit_id' => 'kunjungan',
            'diagnosis_id' => 'diagnosa',
            'examined_at' => 'waktu periksa',
            'subjective' => 'anamnesis',
            'blood_pressure' => 'tekanan darah',
            'pulse' => 'nadi',
            'respiratory_rate' => 'pernapasan',
            'temperature' => 'suhu',
            'weight' => 'berat badan',
            'height' => 'tinggi badan',
            'objective' => 'pemeriksaan fisik',
            'assessment' => 'asesmen',
            'plan' => 'rencana/terapi',
        ];
    }

    public function save(SaveMedicalRecordUseCase $saveMedicalRecord): void
    {
        $this->authorize($this->medicalRecord ? 'medical-record.update' : 'medical-record.create');

        $data = MedicalRecordData::fromArray($this->validate());

        try {
            $medicalRecord = $saveMedicalRecord->handle($data, auth()->user(), $this->medicalRecord);
        } catch (BusinessRuleException $exception) {
            $this->notify($exception->getMessage(), 'error');

            return;
        }

        $this->flashToast($this->medicalRecord
            ? 'Rekam medis berhasil diperbarui.'
            : 'Rekam medis tersimpan dan kunjungan ditandai selesai.');

        $this->redirectRoute('medical-records.show', ['medical_record' => $medicalRecord], navigate: true);
    }

    public function render(): View
    {
        return view('livewire.medical-record.form', [
            'selectedVisitOption' => $this->visits->option($this->visit_id),
            'selectedDiagnosis' => $this->diagnoses->option($this->diagnosis_id),
        ]);
    }
}
