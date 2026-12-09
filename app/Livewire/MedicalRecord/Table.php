<?php

namespace App\Livewire\MedicalRecord;

use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\MedicalRecordService;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

class Table extends Component
{
    use ConfirmsDeletion, InteractsWithToast, WithDataTable;

    /**
     * Diisi saat tabel ditanam di halaman detail pasien.
     */
    #[Locked]
    public ?int $patientId = null;

    #[Url(except: '')]
    public string $examined_date = '';

    private MedicalRecordService $medicalRecords;

    public function boot(MedicalRecordService $medicalRecords): void
    {
        $this->medicalRecords = $medicalRecords;
    }

    public function mount(?int $patientId = null): void
    {
        $this->authorize('medical-record.view');

        $this->patientId = $patientId;
    }

    protected function destroy(int $id): void
    {
        $this->authorize('medical-record.delete');

        $this->medicalRecords->delete($this->medicalRecords->findOrFail($id));
    }

    public function render(): View
    {
        return view('livewire.medical-record.table', [
            'medicalRecords' => $this->medicalRecords->paginate($this->listQuery([
                'examined_date' => $this->examined_date,
                'patient_id' => $this->patientId,
            ])),
        ]);
    }
}
