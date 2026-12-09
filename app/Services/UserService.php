<?php

namespace App\Services;

use App\DTOs\ListQueryData;
use App\DTOs\UserData;
use App\Exceptions\BusinessRuleException;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(private readonly UserRepository $users) {}

    /**
     * @return LengthAwarePaginator<int, User>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        return $this->users->paginate($params);
    }

    public function findOrFail(int $id): User
    {
        return $this->users->findOrFail($id);
    }

    public function create(UserData $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = $this->users->create($data->toArray());
            $user->syncRoles([$data->role]);

            return $user;
        });
    }

    public function update(User $user, UserData $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $this->users->update($user, $data->toArray());
            $user->syncRoles([$data->role]);

            return $user;
        });
    }

    public function delete(User $user, User $actor): void
    {
        if ($user->is($actor)) {
            throw new BusinessRuleException('Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->users->delete($user);
    }
}
