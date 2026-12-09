<?php

namespace App\Livewire\Auth;

use App\Actions\Auth\AuthenticateUserAction;
use Illuminate\View\View;
use Livewire\Component;

class LoginForm extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'password' => 'kata sandi',
        ];
    }

    public function login(AuthenticateUserAction $authenticate): void
    {
        $this->validate();

        $authenticate->handle($this->email, $this->password, $this->remember, request()->ip());

        session()->regenerate();

        $this->redirectIntended(route('dashboard'), navigate: false);
    }

    public function render(): View
    {
        return view('livewire.auth.login-form');
    }
}
