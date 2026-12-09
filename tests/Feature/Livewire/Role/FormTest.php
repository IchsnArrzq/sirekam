<?php

namespace Tests\Feature\Livewire\Role;

use App\Livewire\Role\Form;
use App\Livewire\Role\Table;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FormTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_role_with_selected_permissions(): void
    {
        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Form::class)
            ->set('name', 'Petugas Farmasi')
            ->call('toggleModule', 'patient')
            ->call('save')
            ->assertHasNoErrors();

        $role = Role::findByName('petugas-farmasi');
        $this->assertEqualsCanonicalizing(
            ['patient.view', 'patient.create', 'patient.update', 'patient.delete'],
            $role->permissions->pluck('name')->all(),
        );
    }

    public function test_toggle_module_twice_clears_its_permissions(): void
    {
        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Form::class)
            ->call('toggleModule', 'visit')
            ->call('toggleModule', 'visit')
            ->assertSet('permissions', []);
    }

    public function test_rejects_unknown_permission(): void
    {
        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Form::class)
            ->set('name', 'kasir')
            ->set('permissions', ['billing.view'])
            ->call('save')
            ->assertHasErrors(['permissions.0' => 'in']);
    }

    public function test_super_admin_role_cannot_be_deleted(): void
    {
        $role = Role::findByName('super-admin');

        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Table::class)
            ->call('confirmDelete', $role->id)
            ->call('delete')
            ->assertDispatched('notify', type: 'error');

        $this->assertModelExists($role);
    }

    public function test_role_in_use_cannot_be_deleted(): void
    {
        $this->userWithRole('dokter');
        $role = Role::findByName('dokter');

        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Table::class)
            ->call('confirmDelete', $role->id)
            ->call('delete')
            ->assertDispatched('notify', type: 'error');

        $this->assertModelExists($role);
    }
}
