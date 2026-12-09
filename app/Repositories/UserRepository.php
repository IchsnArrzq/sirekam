<?php

namespace App\Repositories;

use App\DTOs\ListQueryData;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends BaseRepository<User>
 */
class UserRepository extends BaseRepository
{
    protected array $searchable = ['name', 'email'];

    protected array $sortable = ['name', 'email', 'created_at'];

    protected array $with = ['roles'];

    protected string $defaultSort = 'name';

    protected string $defaultDirection = 'asc';

    protected function model(): string
    {
        return User::class;
    }

    protected function applyFilters(Builder $query, ListQueryData $params): void
    {
        $query->when($params->filter('role'), fn (Builder $query, string $role) => $query->role($role));
    }
}
