<?php

namespace App\Livewire\Doctor;

use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\DoctorService;
use App\Services\PolyclinicService;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Table extends Component
{
    use ConfirmsDeletion, InteractsWithToast, WithDataTable;

    #[Url(except: '')]
    public string $polyclinic_id = '';

    private DoctorService $doctors;

    public function boot(DoctorService $doctors): void
    {
        $this->doctors = $doctors;
    }

    public function mount(): void
    {
        $this->authorize('doctor.view');
    }

    protected function destroy(int $id): void
    {
        $this->authorize('doctor.delete');

        $this->doctors->delete($this->doctors->findOrFail($id));
    }

    public function render(PolyclinicService $polyclinics): View
    {
        return view('livewire.doctor.table', [
            'doctors' => $this->doctors->paginate($this->listQuery(['polyclinic_id' => $this->polyclinic_id])),
            'polyclinicOptions' => $polyclinics->options(),
        ]);
    }
}
