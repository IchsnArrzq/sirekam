<?php

namespace Tests\Feature\Http;

use App\Models\Diagnosis;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Memastikan setiap blade wrapper (index/create/show/edit) dan komponen Livewire-nya
 * ter-render tanpa error untuk super admin.
 */
class ModulePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_module_page_renders_for_super_admin(): void
    {
        $this->actingAs($this->userWithRole('super-admin'));

        $record = MedicalRecord::factory()->create();
        $waitingVisit = Visit::factory()->create();

        $models = [
            'patients' => ['patient', Patient::factory()->create()],
            'visits' => ['visit', $waitingVisit],
            'medical-records' => ['medical_record', $record],
            'polyclinics' => ['polyclinic', Polyclinic::factory()->create()],
            'doctors' => ['doctor', Doctor::factory()->create()],
            'diagnoses' => ['diagnosis', Diagnosis::factory()->create()],
            'users' => ['user', User::factory()->create()],
            'roles' => ['role', Role::findByName('dokter')],
        ];

        $this->get(route('dashboard'))->assertOk();

        foreach ($models as $resource => [$parameter, $model]) {
            $this->get(route("{$resource}.index"))->assertOk();
            $this->get(route("{$resource}.create"))->assertOk();
            $this->get(route("{$resource}.show", [$parameter => $model]))->assertOk();
            $this->get(route("{$resource}.edit", [$parameter => $model]))->assertOk();
        }
    }

    public function test_editing_finished_visit_redirects_to_detail(): void
    {
        $visit = Visit::factory()->completed()->create();

        $this->actingAs($this->userWithRole('admin'))
            ->get(route('visits.edit', $visit))
            ->assertRedirect(route('visits.show', $visit));
    }
}
