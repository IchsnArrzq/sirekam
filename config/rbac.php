<?php

/*
|--------------------------------------------------------------------------
| Role Based Access Control
|--------------------------------------------------------------------------
|
| Sumber tunggal (single source of truth) untuk permission dan role.
| Nama permission selalu "{modul}.{aksi}", contoh: "patient.create".
| Seeder dan halaman Role membaca konfigurasi ini, jadi menambah modul
| baru cukup dengan menambah entri pada "modules".
|
*/

return [

    'super_admin_role' => 'super-admin',

    'actions' => [
        'view' => 'Lihat',
        'create' => 'Tambah',
        'update' => 'Ubah',
        'delete' => 'Hapus',
    ],

    'modules' => [
        'dashboard' => ['label' => 'Dashboard', 'actions' => ['view']],
        'patient' => ['label' => 'Pasien'],
        'visit' => ['label' => 'Kunjungan'],
        'medical-record' => ['label' => 'Rekam Medis'],
        'polyclinic' => ['label' => 'Poliklinik'],
        'doctor' => ['label' => 'Dokter'],
        'diagnosis' => ['label' => 'Diagnosa ICD-10'],
        'user' => ['label' => 'Pengguna'],
        'role' => ['label' => 'Role & Hak Akses'],
    ],

    /*
    | Role bawaan. Gunakan "*" untuk semua aksi pada sebuah modul.
    | Super admin otomatis lolos semua pengecekan lewat Gate::before().
    */
    'roles' => [
        'super-admin' => [],

        'admin' => [
            'dashboard.view',
            'patient.*',
            'visit.*',
            'polyclinic.*',
            'doctor.*',
            'diagnosis.view',
        ],

        'dokter' => [
            'dashboard.view',
            'patient.view',
            'visit.view',
            'visit.update',
            'medical-record.view',
            'medical-record.create',
            'medical-record.update',
            'diagnosis.view',
        ],

        'perekam-medis' => [
            'dashboard.view',
            'patient.view',
            'patient.update',
            'visit.view',
            'medical-record.view',
            'medical-record.update',
            'diagnosis.*',
        ],
    ],

];
