<?php

namespace App\Services;

use App\DTOs\ListQueryData;
use App\DTOs\RoleData;
use App\Exceptions\BusinessRuleException;
use App\Repositories\RoleRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function __construct(private readonly RoleRepository $roles) {}

    /**
     * @return LengthAwarePaginator<int, Role>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->roles->paginate($params);
    }

    public function findOrFail(int $id): Role
    {
        return $this->roles->findOrFail($id);
    }

    public function create(RoleData $data): Role
    {
        return DB::transaction(function () use ($data): Role {
            $role = $this->roles->create(['name' => $data->name, 'guard_name' => 'web']);
            $role->syncPermissions($data->permissions);

            return $role;
        });
    }

    public function update(Role $role, RoleData $data): Role
    {
        if ($this->isProtected($role) && $role->name !== $data->name) {
            throw new BusinessRuleException('Nama role Super Admin tidak dapat diubah.');
        }

        return DB::transaction(function () use ($role, $data): Role {
            $this->roles->update($role, ['name' => $data->name]);
            $role->syncPermissions($data->permissions);

            return $role;
        });
    }

    public function delete(Role $role): void
    {
        if ($this->isProtected($role)) {
            throw new BusinessRuleException('Role Super Admin tidak dapat dihapus.');
        }

        if ($role->users()->exists()) {
            throw new BusinessRuleException('Role tidak dapat dihapus karena masih dipakai oleh pengguna.');
        }

        $this->roles->delete($role);
    }

    public function isProtected(Role $role): bool
    {
        return $role->name === config('rbac.super_admin_role');
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function options(): array
    {
        return $this->roles->all()
            ->map(fn (Role $role): array => ['value' => $role->name, 'label' => Str::headline($role->name)])
            ->all();
    }
}
