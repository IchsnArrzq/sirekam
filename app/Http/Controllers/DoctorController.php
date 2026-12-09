<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\View\View;

class DoctorController extends ModuleController
{
    protected static function module(): string
    {
        return 'doctor';
    }

    public function index(): View
    {
        return view('modules.doctor.index');
    }

    public function create(): View
    {
        return view('modules.doctor.create');
    }

    public function show(Doctor $doctor): View
    {
        return view('modules.doctor.show', ['doctor' => $doctor->load('polyclinic')->loadCount('visits')]);
    }

    public function edit(Doctor $doctor): View
    {
        return view('modules.doctor.edit', ['doctor' => $doctor]);
    }
}
