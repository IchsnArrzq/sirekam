<?php

namespace Tests\Feature\Livewire\User;

use App\Livewire\User\Form;
use App\Livewire\User\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class FormTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_user_with_hashed_password_and_role(): void
    {
        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Form::class)
            ->set([
                'name' => 'Petugas Baru',
                'email' => 'Petugas@Sirekam.test',
                'role' => 'admin',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->call('save')
            ->assertHasNoErrors();

        $user = User::query()->where('email', 'petugas@sirekam.test')->sole();
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertTrue($user->hasRole('admin'));
    }

    public function test_blank_password_on_update_keeps_existing_password(): void
    {
        $user = $this->userWithRole('admin');
        $originalHash = $user->password;

        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Form::class, ['user' => $user])
            ->set('role', 'dokter')
            ->call('save')
            ->assertHasNoErrors();

        $user->refresh();
        $this->assertSame($originalHash, $user->password);
        $this->assertTrue($user->hasRole('dokter'));
        $this->assertFalse($user->hasRole('admin'));
    }

    public function test_user_cannot_delete_own_account(): void
    {
        $admin = $this->userWithRole('super-admin');

        Livewire::actingAs($admin)
            ->test(Table::class)
            ->call('confirmDelete', $admin->id)
            ->call('delete')
            ->assertDispatched('notify', type: 'error');

        $this->assertModelExists($admin);
    }
}
