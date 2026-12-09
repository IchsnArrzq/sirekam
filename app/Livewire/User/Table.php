<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\ConfirmsDeletion;
use App\Livewire\Concerns\InteractsWithToast;
use App\Livewire\Concerns\WithDataTable;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Table extends Component
{
    use ConfirmsDeletion, InteractsWithToast, WithDataTable;

    #[Url(except: '')]
    public string $role = '';

    private UserService $users;

    public function boot(UserService $users): void
    {
        $this->users = $users;
    }

    public function mount(): void
    {
        $this->authorize('user.view');
    }

    protected function destroy(int $id): void
    {
        $this->authorize('user.delete');

        $this->users->delete($this->users->findOrFail($id), auth()->user());
    }

    public function render(RoleService $roles): View
    {
        return view('livewire.user.table', [
            'users' => $this->users->paginate($this->listQuery(['role' => $this->role])),
            'roleOptions' => $roles->options(),
        ]);
    }
}
