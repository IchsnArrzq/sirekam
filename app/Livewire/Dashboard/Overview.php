<?php

namespace App\Livewire\Dashboard;

use App\Services\DashboardService;
use Illuminate\View\View;
use Livewire\Component;

class Overview extends Component
{
    public function mount(): void
    {
        $this->authorize('dashboard.view');
    }

    public function render(DashboardService $dashboard): View
    {
        $today = today();
        $visitsPerPolyclinic = $dashboard->visitsPerPolyclinic($today);

        return view('livewire.dashboard.overview', [
            'summary' => $dashboard->summary($today),
            'latestVisits' => $dashboard->latestVisits($today),
            'visitsPerPolyclinic' => $visitsPerPolyclinic,
            'maxVisits' => max(1, (int) $visitsPerPolyclinic->max('visits_count')),
        ]);
    }
}
