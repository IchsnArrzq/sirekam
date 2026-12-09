<?php

namespace App\Http\Controllers;

use App\Enums\VisitStatus;
use App\Models\Visit;
use App\Services\VisitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitController extends ModuleController
{
    protected static function module(): string
    {
        return 'visit';
    }

    public function index(): View
    {
        return view('modules.visit.index');
    }

    public function create(Request $request): View
    {
        return view('modules.visit.create', ['patientId' => $request->integer('patient') ?: null]);
    }

    public function show(Visit $visit, VisitService $service): View
    {
        return view('modules.visit.show', ['visit' => $service->detail($visit)]);
    }

    public function edit(Visit $visit): View|RedirectResponse
    {
        if ($visit->status !== VisitStatus::Waiting) {
            return to_route('visits.show', $visit)->with('toast', [
                'message' => 'Hanya kunjungan berstatus Menunggu yang dapat diubah.',
                'type' => 'warning',
            ]);
        }

        return view('modules.visit.edit', ['visit' => $visit]);
    }
}
