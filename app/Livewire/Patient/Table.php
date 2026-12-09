<?php

namespace App\Livewire\Patient;

use App\Enums\Gender;
use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\PatientService;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Table extends Component
{
    use ConfirmsDeletion, InteractsWithToast, WithDataTable;

    #[Url(except: '')]
    public string $gender = '';

    private PatientService $patients;

    public function boot(PatientService $patients): void
    {
        $this->patients = $patients;
    }

    public function mount(): void
    {
        $this->authorize('patient.view');
    }

    protected function destroy(int $id): void
    {
        $this->authorize('patient.delete');

        $this->patients->delete($this->patients->findOrFail($id));
    }

    public function render(): View
    {
        return view('livewire.patient.table', [
            'patients' => $this->patients->paginate($this->listQuery(['gender' => $this->gender])),
            'genderOptions' => Gender::options(),
        ]);
    }
}
