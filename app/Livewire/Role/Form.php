<?php

namespace App\Livewire\Role;

use App\DTOs\RoleData;
use App\Exceptions\BusinessRuleException;
use App\Livewire\Concerns\InteractsWithToast;
use App\Services\RoleService;
use App\Support\Rbac;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Form extends Component
{
    use InteractsWithToast;

    public ?Role $role = null;

    public string $name = '';

    /**
     * @var list<string>
     */
    public array $permissions = [];

    public function mount(?Role $role = null): void
    {
        $this->authorize($role ? 'role.update' : 'role.create');

        if ($role) {
            $this->role = $role;
            $this->name = $role->name;
            $this->permissions = $role->permissions()->pluck('name')->all();
        }
    }

    /**
     * Centang/hapus semua permission pada satu modul.
     */
    public function toggleModule(string $module): void
    {
        $modulePermissions = array_keys(Rbac::grouped()[$module]['permissions'] ?? []);
        $allSelected = array_diff($modulePermissions, $this->permissions) === [];

        $this->permissions = $allSelected
            ? array_values(array_diff($this->permissions, $modulePermissions))
            : array_values(array_unique([...$this->permissions, ...$modulePermissions]));
    }

    public function toggleAll(): void
    {
        $all = Rbac::permissions();

        $this->permissions = count($this->permissions) === count($all) ? [] : $all;
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'name')->ignore($this->role),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::in(Rbac::permissions())],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'name' => 'nama role',
            'permissions' => 'hak akses',
        ];
    }

    public function save(RoleService $roles): void
    {
        $this->authorize($this->role ? 'role.update' : 'role.create');

        $this->name = Str::slug($this->name);
        $data = RoleData::fromArray($this->validate());

        try {
            $role = $this->role ? $roles->update($this->role, $data) : $roles->create($data);
        } catch (BusinessRuleException $exception) {
            $this->notify($exception->getMessage(), 'error');

            return;
        }

        $this->flashToast($this->role ? 'Role berhasil diperbarui.' : 'Role berhasil ditambahkan.');
        $this->redirectRoute('roles.show', ['role' => $role], navigate: true);
    }

    public function render(): View
    {
        return view('livewire.role.form', [
            'modules' => Rbac::grouped(),
            'isSuperAdmin' => $this->role?->name === config('rbac.super_admin_role'),
        ]);
    }
}
