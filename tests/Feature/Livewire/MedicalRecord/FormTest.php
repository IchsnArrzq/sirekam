<?php

namespace Tests\Feature\Livewire\MedicalRecord;

use App\Enums\VisitStatus;
use App\Livewire\MedicalRecord\Form;
use App\Livewire\MedicalRecord\Table;
use App\Models\Diagnosis;
use App\Models\MedicalRecord;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function soapInput(Visit $visit): array
    {
        return [
            'visit_id' => $visit->id,
            'diagnosis_id' => Diagnosis::factory()->create()->id,
            'examined_at' => now()->subHour()->format('Y-m-d H:i'),
            'subjective' => 'Batuk pilek 3 hari',
            'blood_pressure' => '120/80',
            'temperature' => '37.5',
            'plan' => 'Paracetamol 3x500mg',
        ];
    }

    public function test_saving_record_completes_waiting_visit_and_stores_recorder(): void
    {
        $doctor = $this->userWithRole('dokter');
        $visit = Visit::factory()->create();

        Livewire::actingAs($doctor)
            ->test(Form::class, ['visitId' => $visit->id])
            ->assertSet('visit_id', $visit->id)
            ->set($this->soapInput($visit))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('medical-records.show', MedicalRecord::query()->sole()));

        $this->assertSame(VisitStatus::Completed, $visit->fresh()->status);
        $this->assertDatabaseHas('medical_records', ['visit_id' => $visit->id, 'recorded_by' => $doctor->id, 'blood_pressure' => '120/80']);
    }

    public function test_rejects_cancelled_visit(): void
    {
        $visit = Visit::factory()->cancelled()->create();

        Livewire::actingAs($this->userWithRole('dokter'))
            ->test(Form::class)
            ->set($this->soapInput($visit))
            ->call('save')
            ->assertDispatched('notify', type: 'error');

        $this->assertDatabaseCount('medical_records', 0);
    }

    public function test_rejects_second_record_for_the_same_visit(): void
    {
        $existing = MedicalRecord::factory()->create();

        Livewire::actingAs($this->userWithRole('dokter'))
            ->test(Form::class)
            ->set($this->soapInput($existing->visit))
            ->call('save')
            ->assertHasErrors(['visit_id' => 'unique']);
    }

    public function test_rejects_malformed_vital_signs(): void
    {
        $visit = Visit::factory()->create();

        Livewire::actingAs($this->userWithRole('dokter'))
            ->test(Form::class)
            ->set([...$this->soapInput($visit), 'blood_pressure' => '120-80', 'temperature' => '60'])
            ->call('save')
            ->assertHasErrors(['blood_pressure' => 'regex', 'temperature' => 'between']);
    }

    public function test_deleting_record_returns_visit_to_in_progress(): void
    {
        $record = MedicalRecord::factory()->create();

        Livewire::actingAs($this->userWithRole('super-admin'))
            ->test(Table::class)
            ->call('confirmDelete', $record->id)
            ->call('delete');

        $this->assertModelMissing($record);
        $this->assertSame(VisitStatus::InProgress, $record->visit->fresh()->status);
    }
}
