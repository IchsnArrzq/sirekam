<?php

namespace App\Livewire\Polyclinic;

use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\PolyclinicService;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Table extends Component
{
    use ConfirmsDeletion, InteractsWithToast, WithDataTable;

    #[Url(except: '')]
    public string $is_active = '';

    private PolyclinicService $polyclinics;

    public function boot(PolyclinicService $polyclinics): void
    {
        $this->polyclinics = $polyclinics;
    }

    public function mount(): void
    {
        $this->authorize('polyclinic.view');
    }

    protected function destroy(int $id): void
    {
        $this->authorize('polyclinic.delete');

        $this->polyclinics->delete($this->polyclinics->findOrFail($id));
    }

    public function render(): View
    {
        return view('livewire.polyclinic.table', [
            'polyclinics' => $this->polyclinics->paginate($this->listQuery(['is_active' => $this->is_active])),
            'statusOptions' => [
                ['value' => '1', 'label' => 'Aktif'],
                ['value' => '0', 'label' => 'Nonaktif'],
            ],
        ]);
    }
}
