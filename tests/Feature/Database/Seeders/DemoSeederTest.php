<?php

namespace Tests\Feature\Database\Seeders;

use App\Enums\VisitStatus;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Menjalankan seeder seperti `db:seed` + DemoSeeder pada 10 Desember 2026 pukul 10.30.
     */
    private function seedDemoData(): void
    {
        $this->travelTo('2026-12-10 10:30:00');

        $this->seed([RolePermissionSeeder::class, MasterDataSeeder::class, UserSeeder::class, DemoSeeder::class]);
    }

    public function test_creates_patients_with_numbered_medical_records_and_visit_history(): void
    {
        $this->seedDemoData();

        $this->assertSame(60, Patient::query()->count());
        $this->assertSame('RM-000001', Patient::query()->orderBy('id')->value('medical_record_number'));
        $this->assertFalse(Patient::query()->doesntHave('visits')->exists());
        $this->assertTrue(Patient::query()->has('visits', '>=', 3)->exists());
    }

    public function test_creates_visits_in_every_status_and_keeps_open_visits_on_today(): void
    {
        $this->seedDemoData();

        foreach (VisitStatus::cases() as $status) {
            $this->assertTrue(
                Visit::query()->where('status', $status)->exists(),
                "Tidak ada kunjungan berstatus {$status->label()}.",
            );
        }

        $this->assertFalse(
            Visit::query()
                ->whereIn('status', [VisitStatus::Waiting, VisitStatus::InProgress])
                ->whereDate('visit_date', '!=', '2026-12-10')
                ->exists(),
        );
    }

    public function test_only_completed_visits_have_a_medical_record(): void
    {
        $this->seedDemoData();

        $this->assertSame(
            Visit::query()->where('status', VisitStatus::Completed)->count(),
            MedicalRecord::query()->count(),
        );
        $this->assertFalse(
            Visit::query()->where('status', '!=', VisitStatus::Completed)->has('medicalRecord')->exists(),
        );
        $this->assertFalse(MedicalRecord::query()->where('examined_at', '>', '2026-12-10 10:30:00')->exists());
    }

    public function test_registers_only_children_to_the_pediatric_clinic(): void
    {
        $this->seedDemoData();

        $pediatricVisits = Visit::query()->whereRelation('polyclinic', 'code', 'ANAK');

        $this->assertTrue($pediatricVisits->clone()->exists());
        $this->assertFalse(
            $pediatricVisits->whereRelation('patient', 'birth_date', '<=', '2012-12-10')->exists(),
        );
    }

    public function test_adds_extra_staff_per_role_and_running_again_creates_no_duplicates(): void
    {
        $this->seedDemoData();

        $this->seed(DemoSeeder::class);

        $this->assertSame(60, Patient::query()->count());
        $this->assertSame(3, User::role('admin')->count());
        $this->assertSame(3, User::role('dokter')->count());
        $this->assertSame(2, User::role('perekam-medis')->count());
    }
}
