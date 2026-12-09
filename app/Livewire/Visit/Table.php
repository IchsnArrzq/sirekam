<?php

namespace App\Livewire\Visit;

use App\Enums\VisitStatus;
use App\Exceptions\BusinessRuleException;
use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\PolyclinicService;
use App\Services\VisitService;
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
    public string $status = '';

    #[Url(except: '')]
    public string $visit_date = '';

    #[Url(except: '')]
    public string $polyclinic_id = '';

    public ?int $cancellingId = null;

    private VisitService $visits;

    public function boot(VisitService $visits): void
    {
        $this->visits = $visits;
    }

    public function mount(?int $patientId = null): void
    {
        $this->authorize('visit.view');

        $this->patientId = $patientId;
    }

    public function startExamination(int $id): void
    {
        $this->authorize('visit.update');

        $this->changeStatus($id, VisitStatus::InProgress, 'Pasien dipanggil, status kunjungan menjadi Diperiksa.');
    }

    public function confirmCancel(int $id): void
    {
        $this->cancellingId = $id;
    }

    public function cancelVisit(): void
    {
        $this->authorize('visit.update');

        if ($this->cancellingId !== null) {
            $this->changeStatus($this->cancellingId, VisitStatus::Cancelled, 'Kunjungan berhasil dibatalkan.');
        }

        $this->cancellingId = null;
    }

    public function keepVisit(): void
    {
        $this->cancellingId = null;
    }

    protected function destroy(int $id): void
    {
        $this->authorize('visit.delete');

        $this->visits->delete($this->visits->findOrFail($id));
    }

    private function changeStatus(int $id, VisitStatus $status, string $message): void
    {
        try {
            $this->visits->changeStatus($this->visits->findOrFail($id), $status);
            $this->notify($message);
        } catch (BusinessRuleException $exception) {
            $this->notify($exception->getMessage(), 'error');
        }
    }

    public function render(PolyclinicService $polyclinics): View
    {
        return view('livewire.visit.table', [
            'visits' => $this->visits->paginate($this->listQuery([
                'status' => $this->status,
                'visit_date' => $this->visit_date,
                'polyclinic_id' => $this->polyclinic_id,
                'patient_id' => $this->patientId,
            ])),
            'statusOptions' => VisitStatus::options(),
            'polyclinicOptions' => $polyclinics->options(),
        ]);
    }
}
