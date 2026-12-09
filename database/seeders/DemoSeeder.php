<?php

namespace Database\Seeders;

use App\Actions\Patient\GenerateMedicalRecordNumberAction;
use App\DTOs\MedicalRecordData;
use App\DTOs\VisitData;
use App\Enums\PaymentMethod;
use App\Models\Diagnosis;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\UseCases\MedicalRecord\SaveMedicalRecordUseCase;
use App\UseCases\Visit\RegisterVisitUseCase;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk development: pasien, kunjungan, dan rekam medis
 * yang dibuat lewat use case agar penomoran & status sesuai aturan bisnis.
 */
class DemoSeeder extends Seeder
{
    public function __construct(
        private readonly GenerateMedicalRecordNumberAction $generateMedicalRecordNumber,
        private readonly RegisterVisitUseCase $registerVisit,
        private readonly SaveMedicalRecordUseCase $saveMedicalRecord,
    ) {}

    public function run(): void
    {
        if (Patient::query()->exists()) {
            return;
        }

        $patients = collect(range(1, 40))->map(fn (): Patient => Patient::factory()->create([
            'medical_record_number' => $this->generateMedicalRecordNumber->handle(),
        ]));

        $doctors = Doctor::query()->get();
        $diagnosisIds = Diagnosis::query()->pluck('id');
        $recorder = User::query()->where('email', 'dokter@sirekam.test')->firstOrFail();

        foreach ($patients as $index => $patient) {
            $doctor = $doctors->random();
            $visitDate = CarbonImmutable::today()->subDays($index % 4 === 0 ? 0 : fake()->numberBetween(1, 30));

            $visit = $this->registerVisit->handle(new VisitData(
                patientId: $patient->id,
                polyclinicId: $doctor->polyclinic_id,
                doctorId: $doctor->id,
                visitDate: $visitDate,
                paymentMethod: fake()->randomElement(PaymentMethod::cases()),
                complaint: fake()->randomElement(['Demam dan batuk', 'Sakit kepala', 'Nyeri ulu hati', 'Gatal-gatal', 'Kontrol tekanan darah', 'Sakit gigi']),
            ));

            // Kunjungan hari ini sebagian dibiarkan menunggu agar antrean terlihat.
            if ($visitDate->isToday() && $index % 8 === 0) {
                continue;
            }

            $this->saveMedicalRecord->handle(new MedicalRecordData(
                visitId: $visit->id,
                diagnosisId: $diagnosisIds->random(),
                examinedAt: $visitDate->setTime(fake()->numberBetween(8, 14), fake()->numberBetween(0, 59)),
                subjective: 'Pasien datang dengan keluhan '.mb_strtolower((string) $visit->complaint).' sejak 2 hari.',
                plan: 'Terapi simptomatik dan edukasi. Kontrol bila keluhan menetap.',
                bloodPressure: fake()->numberBetween(100, 150).'/'.fake()->numberBetween(60, 95),
                pulse: fake()->numberBetween(60, 100),
                respiratoryRate: fake()->numberBetween(14, 22),
                temperature: fake()->randomFloat(1, 36, 38.5),
                weight: fake()->randomFloat(1, 10, 90),
                height: fake()->randomFloat(1, 80, 180),
                objective: 'Keadaan umum baik, kesadaran compos mentis.',
            ), $recorder);
        }
    }
}
