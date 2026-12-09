<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Satu akun per role bawaan. Kata sandi default: "password" (khusus development).
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            'super-admin' => ['name' => 'Super Admin', 'email' => 'superadmin@sirekam.test'],
            'admin' => ['name' => 'Admin Pendaftaran', 'email' => 'admin@sirekam.test'],
            'dokter' => ['name' => 'dr. Dokter Pemeriksa', 'email' => 'dokter@sirekam.test'],
            'perekam-medis' => ['name' => 'Petugas Rekam Medis', 'email' => 'rekammedis@sirekam.test'],
        ];

        foreach ($users as $role => $attributes) {
            $user = User::query()->where('email', $attributes['email'])->first()
                ?? User::factory()->create($attributes);

            $user->syncRoles([$role]);
        }
    }
}
