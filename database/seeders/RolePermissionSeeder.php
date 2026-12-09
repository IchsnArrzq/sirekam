<?php

namespace Database\Seeders;

use App\Support\Rbac;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Sinkronisasi permission & role bawaan dari config/rbac.php (aman dijalankan ulang).
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Rbac::permissions() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        foreach (config('rbac.roles') as $name => $patterns) {
            Role::findOrCreate($name, 'web')->syncPermissions(Rbac::expand($patterns));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
