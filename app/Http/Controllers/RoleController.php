<?php

namespace App\Http\Controllers;

use App\Support\Rbac;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RoleController extends ModuleController
{
    protected static function module(): string
    {
        return 'role';
    }

    public function index(): View
    {
        return view('modules.role.index');
    }

    public function create(): View
    {
        return view('modules.role.create');
    }

    public function show(Role $role): View
    {
        return view('modules.role.show', [
            'role' => $role->loadCount('users'),
            'modules' => Rbac::grouped(),
            'granted' => $role->permissions()->pluck('name')->all(),
        ]);
    }

    public function edit(Role $role): View
    {
        return view('modules.role.edit', ['role' => $role]);
    }
}
