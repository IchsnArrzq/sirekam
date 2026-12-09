<?php

namespace Tests\Feature\Livewire\Visit;

use App\Enums\VisitStatus;
use App\Livewire\Visit\Table;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TableTest extends TestCase
{
    use RefreshDatabase;

    public function test_calling_patient_moves_visit_to_in_progress(): void
    {
        $visit = Visit::factory()->create();

        Livewire::actingAs($this->userWithRole('dokter'))
            ->test(Table::class)
            ->call('startExamination', $visit->id)
            ->assertDispatched('notify', type: 'success');

        $this->assertSame(VisitStatus::InProgress, $visit->fresh()->status);
    }

    public function test_cancelling_requires_confirmation_and_marks_visit_cancelled(): void
    {
        $visit = Visit::factory()->create();

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Table::class)
            ->call('confirmCancel', $visit->id)
            ->assertSet('cancellingId', $visit->id)
            ->call('cancelVisit')
            ->assertSet('cancellingId', null);

        $this->assertSame(VisitStatus::Cancelled, $visit->fresh()->status);
    }

    public function test_rejects_invalid_status_transition(): void
    {
        $visit = Visit::factory()->completed()->create();

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Table::class)
            ->call('startExamination', $visit->id)
            ->assertDispatched('notify', type: 'error');

        $this->assertSame(VisitStatus::Completed, $visit->fresh()->status);
    }

    public function test_patient_scoped_table_lists_only_that_patients_visits(): void
    {
        $visit = Visit::factory()->create();
        $otherVisit = Visit::factory()->create();

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Table::class, ['patientId' => $visit->patient_id])
            ->assertSee($visit->visit_number)
            ->assertDontSee($otherVisit->visit_number);
    }

    public function test_filters_by_status(): void
    {
        $waiting = Visit::factory()->create();
        $completed = Visit::factory()->completed()->create();

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Table::class)
            ->set('status', VisitStatus::Completed->value)
            ->assertSee($completed->visit_number)
            ->assertDontSee($waiting->visit_number);
    }
}
