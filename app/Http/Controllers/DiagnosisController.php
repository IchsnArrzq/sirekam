<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use Illuminate\View\View;

class DiagnosisController extends ModuleController
{
    protected static function module(): string
    {
        return 'diagnosis';
    }

    public function index(): View
    {
        return view('modules.diagnosis.index');
    }

    public function create(): View
    {
        return view('modules.diagnosis.create');
    }

    public function show(Diagnosis $diagnosis): View
    {
        return view('modules.diagnosis.show', ['diagnosis' => $diagnosis->loadCount('medicalRecords')]);
    }

    public function edit(Diagnosis $diagnosis): View
    {
        return view('modules.diagnosis.edit', ['diagnosis' => $diagnosis]);
    }
}
