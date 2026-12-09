<?php

namespace App\Livewire\Role;

use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\RoleService;
use Illuminate\View\View;
use Livewire\Component;

class Table extends Component
{
    use ConfirmsDeletion, InteractsWithToast, WithDataTable;

    private RoleService $roles;

    public function boot(RoleService $roles): void
    {
        $this->roles = $roles;
    }

    public function mount(): void
    {
        $this->authorize('role.view');
    }

    protected function destroy(int $id): void
    {
        $this->authorize('role.delete');

        $this->roles->delete($this->roles->findOrFail($id));
    }

    public function render(): View
    {
        return view('livewire.role.table', [
            'roles' => $this->roles->paginate($this->listQuery()),
            'superAdminRole' => config('rbac.super_admin_role'),
        ]);
    }
}
