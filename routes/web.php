<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PolyclinicController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)
        ->middleware('can:dashboard.view')
        ->name('dashboard');

    // Halaman CRUD: aksi tulis ditangani komponen Livewire Modul/Form & Modul/Table.
    $pages = ['index', 'create', 'show', 'edit'];

    Route::resource('patients', PatientController::class)->only($pages);
    Route::resource('visits', VisitController::class)->only($pages);
    Route::resource('medical-records', MedicalRecordController::class)->only($pages);
    Route::resource('polyclinics', PolyclinicController::class)->only($pages);
    Route::resource('doctors', DoctorController::class)->only($pages);
    Route::resource('diagnoses', DiagnosisController::class)->only($pages);
    Route::resource('users', UserController::class)->only($pages);
    Route::resource('roles', RoleController::class)->only($pages);
});
