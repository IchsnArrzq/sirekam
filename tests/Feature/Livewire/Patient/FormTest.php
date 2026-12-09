<?php

namespace Tests\Feature\Livewire\Patient;

use App\Livewire\Patient\Form;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validInput(): array
    {
        return [
            'name' => 'Siti Aminah',
            'nik' => '3201010101900001',
            'gender' => 'P',
            'birth_date' => '1990-01-01',
            'blood_type' => 'O',
        ];
    }

    public function test_creating_patient_generates_sequential_medical_record_numbers(): void
    {
        Livewire::actingAs($this->userWithRole('admin'));

        Livewire::test(Form::class)->set($this->validInput())->call('save')->assertHasNoErrors();
        Livewire::test(Form::class)
            ->set([...$this->validInput(), 'nik' => '3201010101900002'])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(
            ['RM-000001', 'RM-000002'],
            Patient::query()->orderBy('id')->pluck('medical_record_number')->all(),
        );
    }

    public function test_saved_patient_redirects_to_detail_page(): void
    {
        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Form::class)
            ->set($this->validInput())
            ->call('save')
            ->assertRedirect(route('patients.show', Patient::query()->sole()));
    }

    public function test_rejects_invalid_nik_and_future_birth_date(): void
    {
        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Form::class)
            ->set([...$this->validInput(), 'nik' => '123', 'birth_date' => now()->addDay()->toDateString()])
            ->call('save')
            ->assertHasErrors(['nik' => 'digits', 'birth_date' => 'before_or_equal']);

        $this->assertDatabaseCount('patients', 0);
    }

    public function test_rejects_duplicate_nik(): void
    {
        Patient::factory()->create(['nik' => '3201010101900001']);

        Livewire::actingAs($this->userWithRole('admin'))
            ->test(Form::class)
            ->set($this->validInput())
            ->call('save')
            ->assertHasErrors(['nik' => 'unique']);
    }

    public function test_updates_patient_without_changing_medical_record_number(): void
    {
        $patient = Patient::factory()->create(['medical_record_number' => 'RM-000777']);

        Livewire::actingAs($this->userWithRole('perekam-medis'))
            ->test(Form::class, ['patient' => $patient])
            ->set('name', 'Nama Baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'name' => 'Nama Baru', 'medical_record_number' => 'RM-000777']);
    }

    public function test_forbids_user_without_create_permission(): void
    {
        Livewire::actingAs($this->userWithRole('dokter'))
            ->test(Form::class)
            ->assertForbidden();
    }
}
