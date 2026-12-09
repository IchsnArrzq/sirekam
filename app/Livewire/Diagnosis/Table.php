<?php

namespace App\Livewire\Diagnosis;

use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\DiagnosisService;
use Illuminate\View\View;
use Livewire\Component;

class Table extends Component
{
    use ConfirmsDeletion, InteractsWithToast, WithDataTable;

    private DiagnosisService $diagnoses;

    public function boot(DiagnosisService $diagnoses): void
    {
        $this->diagnoses = $diagnoses;
    }

    public function mount(): void
    {
        $this->authorize('diagnosis.view');
    }

    protected function destroy(int $id): void
    {
        $this->authorize('diagnosis.delete');

        $this->diagnoses->delete($this->diagnoses->findOrFail($id));
    }

    public function render(): View
    {
        return view('livewire.diagnosis.table', [
            'diagnoses' => $this->diagnoses->paginate($this->listQuery()),
        ]);
    }
}
