<?php

namespace App\Livewire\User;

use App\DTOs\UserData;
use App\Livewire\Concerns\InteractsWithToast;
use App\Models\User;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Livewire\Component;

class Form extends Component
{
    use InteractsWithToast;

    public ?User $user = null;

    public string $name = '';

    public string $email = '';

    public string $role = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(?User $user = null): void
    {
        $this->authorize($user ? 'user.update' : 'user.create');

        if ($user) {
            $this->user = $user;
            $this->fill([
                'name' => $user->name,
                'email' => $user->email,
                'role' => (string) $user->getRoleNames()->first(),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user)],
            'role' => ['required', 'string', Rule::exists('roles', 'name')],
            'password' => [$this->user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'name' => 'nama',
            'email' => 'email',
            'role' => 'role',
            'password' => 'kata sandi',
        ];
    }

    public function save(UserService $users): void
    {
        $this->authorize($this->user ? 'user.update' : 'user.create');

        $data = UserData::fromArray($this->validate());

        $user = $this->user ? $users->update($this->user, $data) : $users->create($data);

        $this->flashToast($this->user ? 'Data pengguna berhasil diperbarui.' : 'Pengguna berhasil ditambahkan.');
        $this->redirectRoute('users.show', ['user' => $user], navigate: true);
    }

    public function render(RoleService $roles): View
    {
        return view('livewire.user.form', [
            'roleOptions' => $roles->options(),
        ]);
    }
}
