<?php

namespace App\Http\Controllers;

use App\Models\Polyclinic;
use Illuminate\View\View;

class PolyclinicController extends ModuleController
{
    protected static function module(): string
    {
        return 'polyclinic';
    }

    public function index(): View
    {
        return view('modules.polyclinic.index');
    }

    public function create(): View
    {
        return view('modules.polyclinic.create');
    }

    public function show(Polyclinic $polyclinic): View
    {
        return view('modules.polyclinic.show', ['polyclinic' => $polyclinic->loadCount(['doctors', 'visits'])]);
    }

    public function edit(Polyclinic $polyclinic): View
    {
        return view('modules.polyclinic.edit', ['polyclinic' => $polyclinic]);
    }
}
