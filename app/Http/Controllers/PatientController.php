<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\View\View;

class PatientController extends ModuleController
{
    protected static function module(): string
    {
        return 'patient';
    }

    public function index(): View
    {
        return view('modules.patient.index');
    }

    public function create(): View
    {
        return view('modules.patient.create');
    }

    public function show(Patient $patient): View
    {
        return view('modules.patient.show', ['patient' => $patient]);
    }

    public function edit(Patient $patient): View
    {
        return view('modules.patient.edit', ['patient' => $patient]);
    }
}
