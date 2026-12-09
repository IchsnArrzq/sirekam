<?php

namespace Tests\Feature\Livewire\Patient;

use App\Livewire\Patient\Table;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TableTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_filters_patients_by_name_case_insensitively(): void
    {
        Patient::factory()->create(['name' => 'Budi Santoso']);
        Patient::factory()->create(['name' => 'Siti Aminah']);

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Table::class)
            ->set('search', 'budi')
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah');
    }

    public function test_deletes_patient_without_visits(): void
    {
        $patient = Patient::factory()->create();

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Table::class)
            ->call('confirmDelete', $patient->id)
            ->call('delete')
            ->assertDispatched('notify', type: 'success');

        $this->assertModelMissing($patient);
    }

    public function test_keeps_patient_that_already_has_visits(): void
    {
        $patient = Visit::factory()->create()->patient;

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Table::class)
            ->call('confirmDelete', $patient->id)
            ->call('delete')
            ->assertDispatched('notify', type: 'error');

        $this->assertModelExists($patient);
    }

    public function test_forbids_delete_without_permission(): void
    {
        $patient = Patient::factory()->create();

        Livewire::actingAs($this->userWithRole('perekam-medis'))
            ->test(Table::class)
            ->call('confirmDelete', $patient->id)
            ->call('delete')
            ->assertForbidden();

        $this->assertModelExists($patient);
    }
}
