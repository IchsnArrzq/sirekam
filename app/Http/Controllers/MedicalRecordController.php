<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Services\MedicalRecordService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicalRecordController extends ModuleController
{
    protected static function module(): string
    {
        return 'medical-record';
    }

    public function index(): View
    {
        return view('modules.medical-record.index');
    }

    public function create(Request $request): View
    {
        return view('modules.medical-record.create', ['visitId' => $request->integer('visit') ?: null]);
    }

    public function show(MedicalRecord $medicalRecord, MedicalRecordService $service): View
    {
        return view('modules.medical-record.show', ['medicalRecord' => $service->detail($medicalRecord)]);
    }

    public function edit(MedicalRecord $medicalRecord): View
    {
        return view('modules.medical-record.edit', ['medicalRecord' => $medicalRecord]);
    }
}
