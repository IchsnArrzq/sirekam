<?php

/*
|--------------------------------------------------------------------------
| Sidebar Navigation
|--------------------------------------------------------------------------
|
| Menu hanya tampil bila user memiliki permission terkait.
| "active" adalah pola nama route untuk menandai menu aktif.
|
*/

return [
    ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home', 'permission' => 'dashboard.view'],
    ['label' => 'Pasien', 'route' => 'patients.index', 'active' => 'patients.*', 'icon' => 'users', 'permission' => 'patient.view'],
    ['label' => 'Kunjungan', 'route' => 'visits.index', 'active' => 'visits.*', 'icon' => 'calendar-days', 'permission' => 'visit.view'],
    ['label' => 'Rekam Medis', 'route' => 'medical-records.index', 'active' => 'medical-records.*', 'icon' => 'clipboard-document-list', 'permission' => 'medical-record.view'],
    ['label' => 'Poliklinik', 'route' => 'polyclinics.index', 'active' => 'polyclinics.*', 'icon' => 'building-office-2', 'permission' => 'polyclinic.view'],
    ['label' => 'Dokter', 'route' => 'doctors.index', 'active' => 'doctors.*', 'icon' => 'user-circle', 'permission' => 'doctor.view'],
    ['label' => 'Diagnosa ICD-10', 'route' => 'diagnoses.index', 'active' => 'diagnoses.*', 'icon' => 'document-magnifying-glass', 'permission' => 'diagnosis.view'],
    ['label' => 'Pengguna', 'route' => 'users.index', 'active' => 'users.*', 'icon' => 'user-group', 'permission' => 'user.view'],
    ['label' => 'Role & Hak Akses', 'route' => 'roles.index', 'active' => 'roles.*', 'icon' => 'shield-check', 'permission' => 'role.view'],
];
