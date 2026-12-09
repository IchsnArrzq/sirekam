<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

/**
 * @extends BaseRepository<Role>
 */
class RoleRepository extends BaseRepository
{
    protected array $searchable = ['name'];

    protected array $sortable = ['name', 'users_count', 'permissions_count', 'created_at'];

    protected array $withCount = ['users', 'permissions'];

    protected string $defaultSort = 'name';

    protected string $defaultDirection = 'asc';

    protected function model(): string
    {
        return Role::class;
    }

    /**
     * @return Collection<int, Role>
     */
    public function all(): Collection
    {
        return $this->query()->orderBy('name')->get(['id', 'name']);
    }
}
