<?php

namespace Tests\Feature\UseCases\Visit;

use App\DTOs\VisitData;
use App\Enums\PaymentMethod;
use App\Enums\VisitStatus;
use App\Exceptions\BusinessRuleException;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Visit;
use App\UseCases\Visit\RegisterVisitUseCase;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterVisitUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private function visitData(Patient $patient, Doctor $doctor, ?int $polyclinicId = null): VisitData
    {
        return new VisitData(
            patientId: $patient->id,
            polyclinicId: $polyclinicId ?? $doctor->polyclinic_id,
            doctorId: $doctor->id,
            visitDate: CarbonImmutable::parse('2026-12-01'),
            paymentMethod: PaymentMethod::Bpjs,
        );
    }

    public function test_registers_waiting_visit_with_daily_sequence_number(): void
    {
        $doctor = Doctor::factory()->create();
        $useCase = app(RegisterVisitUseCase::class);

        $first = $useCase->handle($this->visitData(Patient::factory()->create(), $doctor));
        $second = $useCase->handle($this->visitData(Patient::factory()->create(), $doctor));

        $this->assertSame('KJ-20261201-0001', $first->visit_number);
        $this->assertSame('KJ-20261201-0002', $second->visit_number);
        $this->assertSame(VisitStatus::Waiting, $first->status);
    }

    public function test_rejects_doctor_from_another_polyclinic(): void
    {
        $doctor = Doctor::factory()->create();
        $otherPolyclinicId = Doctor::factory()->create()->polyclinic_id;

        $this->expectException(BusinessRuleException::class);

        app(RegisterVisitUseCase::class)->handle($this->visitData(Patient::factory()->create(), $doctor, $otherPolyclinicId));
    }

    public function test_rejects_inactive_doctor(): void
    {
        $doctor = Doctor::factory()->inactive()->create();

        $this->expectException(BusinessRuleException::class);

        app(RegisterVisitUseCase::class)->handle($this->visitData(Patient::factory()->create(), $doctor));
    }

    public function test_rejects_second_active_visit_at_same_polyclinic_and_date(): void
    {
        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();
        app(RegisterVisitUseCase::class)->handle($this->visitData($patient, $doctor));

        try {
            app(RegisterVisitUseCase::class)->handle($this->visitData($patient, $doctor));
            $this->fail('Kunjungan ganda seharusnya ditolak.');
        } catch (BusinessRuleException) {
            $this->assertSame(1, Visit::query()->count());
        }
    }

    public function test_allows_new_visit_after_previous_one_is_cancelled(): void
    {
        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();
        $useCase = app(RegisterVisitUseCase::class);

        $useCase->handle($this->visitData($patient, $doctor))->update(['status' => VisitStatus::Cancelled]);
        $useCase->handle($this->visitData($patient, $doctor));

        $this->assertSame(2, Visit::query()->count());
    }
}
