<?php

namespace Database\Seeders;

use App\Actions\Patient\GenerateMedicalRecordNumberAction;
use App\Actions\Visit\ChangeVisitStatusAction;
use App\DTOs\MedicalRecordData;
use App\DTOs\VisitData;
use App\Enums\Gender;
use App\Enums\PaymentMethod;
use App\Enums\VisitStatus;
use App\Models\Diagnosis;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use App\UseCases\MedicalRecord\SaveMedicalRecordUseCase;
use App\UseCases\Visit\RegisterVisitUseCase;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Data dummy untuk demo: akun petugas tambahan, pasien, riwayat kunjungan, dan rekam medis.
 *
 * Kunjungan dibuat lewat use case agar penomoran dan perubahan status mengikuti aturan bisnis.
 * Kunjungan lampau berstatus Selesai atau Batal; kunjungan hari ini campuran Menunggu,
 * Diperiksa, dan Selesai. Pasien hanya diisi bila tabel pasien masih kosong.
 */
class DemoSeeder extends Seeder
{
    private const int PATIENT_COUNT = 60;

    private const int HISTORY_DAYS = 60;

    private const int CHILD_AGE_LIMIT = 14;

    /**
     * Akun petugas tambahan per role, berkata sandi "password".
     *
     * @var array<string, list<string>>
     */
    private const array STAFF = [
        'admin' => ['admin2@sirekam.test', 'admin3@sirekam.test'],
        'dokter' => ['dokter2@sirekam.test', 'dokter3@sirekam.test'],
        'perekam-medis' => ['rekammedis2@sirekam.test'],
    ];

    /**
     * Keluhan contoh beserta poliklinik tujuan, kode ICD-10, dan rencana terapi yang sesuai.
     * "patient" membatasi pasien yang cocok: child, adult, female (perempuan 17-45 tahun), atau any.
     *
     * @var list<array{complaint: string, polyclinic: string, diagnoses: list<string>, plan: string, patient: string}>
     */
    private const array CASES = [
        ['complaint' => 'Demam dan batuk pilek', 'polyclinic' => 'UMUM', 'diagnoses' => ['J06.9', 'J00'], 'plan' => 'Paracetamol 3x500 mg bila demam, istirahat cukup, dan perbanyak minum air putih.', 'patient' => 'adult'],
        ['complaint' => 'Nyeri menelan', 'polyclinic' => 'UMUM', 'diagnoses' => ['J02.9', 'J03.9'], 'plan' => 'Analgetik, kumur air garam hangat, dan kontrol bila keluhan menetap 3 hari.', 'patient' => 'adult'],
        ['complaint' => 'Sakit kepala', 'polyclinic' => 'UMUM', 'diagnoses' => ['R51', 'G43.9'], 'plan' => 'Analgetik, tidur cukup, dan hindari pemicu seperti telat makan.', 'patient' => 'adult'],
        ['complaint' => 'Gatal-gatal pada kulit', 'polyclinic' => 'UMUM', 'diagnoses' => ['L30.9', 'B86', 'B35.4'], 'plan' => 'Salep topikal 2x sehari, jaga kebersihan kulit, dan cuci pakaian serta sprei.', 'patient' => 'adult'],
        ['complaint' => 'Nyeri punggung bawah', 'polyclinic' => 'UMUM', 'diagnoses' => ['M54.5'], 'plan' => 'Analgetik, kompres hangat, dan edukasi posisi duduk serta mengangkat beban.', 'patient' => 'adult'],
        ['complaint' => 'Sakit gigi berlubang', 'polyclinic' => 'GIGI', 'diagnoses' => ['K02.9', 'K04.0'], 'plan' => 'Tumpatan sementara dan analgetik. Kontrol 1 minggu untuk tumpatan tetap.', 'patient' => 'any'],
        ['complaint' => 'Gusi bengkak dan mudah berdarah', 'polyclinic' => 'GIGI', 'diagnoses' => ['K05.1'], 'plan' => 'Scaling, obat kumur antiseptik, dan edukasi cara menyikat gigi.', 'patient' => 'adult'],
        ['complaint' => 'Demam tinggi sejak tiga hari', 'polyclinic' => 'ANAK', 'diagnoses' => ['R50.9', 'A90'], 'plan' => 'Paracetamol sirup sesuai berat badan, cek darah lengkap, dan pantau tanda bahaya.', 'patient' => 'child'],
        ['complaint' => 'Diare dan muntah', 'polyclinic' => 'ANAK', 'diagnoses' => ['A09'], 'plan' => 'Oralit setiap kali diare, zinc 10 hari, dan lanjutkan ASI atau makan.', 'patient' => 'child'],
        ['complaint' => 'Batuk pilek', 'polyclinic' => 'ANAK', 'diagnoses' => ['J06.9', 'J00'], 'plan' => 'Obat simptomatik, cukup minum, dan kontrol bila sesak atau demam tinggi.', 'patient' => 'child'],
        ['complaint' => 'Nyeri ulu hati', 'polyclinic' => 'PDL', 'diagnoses' => ['K29.7', 'K30'], 'plan' => 'Antasida, makan teratur porsi kecil, dan hindari makanan pedas serta kopi.', 'patient' => 'adult'],
        ['complaint' => 'Kontrol tekanan darah', 'polyclinic' => 'PDL', 'diagnoses' => ['I10'], 'plan' => 'Lanjutkan amlodipin 1x5 mg, diet rendah garam, dan kontrol bulan depan.', 'patient' => 'adult'],
        ['complaint' => 'Kontrol gula darah', 'polyclinic' => 'PDL', 'diagnoses' => ['E11.9'], 'plan' => 'Lanjutkan metformin 2x500 mg, diet diabetes, dan cek gula darah puasa bulan depan.', 'patient' => 'adult'],
        ['complaint' => 'Nyeri haid', 'polyclinic' => 'KIA', 'diagnoses' => ['N94.6'], 'plan' => 'Analgetik saat nyeri, kompres hangat, dan catat siklus haid.', 'patient' => 'female'],
        ['complaint' => 'Pemeriksaan kehamilan rutin', 'polyclinic' => 'KIA', 'diagnoses' => ['Z34.9'], 'plan' => 'Tablet tambah darah 1x1, asam folat, dan kontrol kehamilan 4 minggu lagi.', 'patient' => 'female'],
    ];

    /**
     * Penghitung kunjungan per kelompok (lampau / hari ini) untuk membagi status secara merata.
     *
     * @var array{past: int, today: int}
     */
    private array $sequence = ['past' => 0, 'today' => 0];

    public function __construct(
        private readonly GenerateMedicalRecordNumberAction $generateMedicalRecordNumber,
        private readonly RegisterVisitUseCase $registerVisit,
        private readonly SaveMedicalRecordUseCase $saveMedicalRecord,
        private readonly ChangeVisitStatusAction $changeVisitStatus,
    ) {}

    public function run(): void
    {
        $this->seedStaff();

        if (Patient::query()->exists()) {
            return;
        }

        /** @var Collection<string, Collection<int, Doctor>> $doctorsByPolyclinic */
        $doctorsByPolyclinic = Doctor::query()->active()->with('polyclinic')->get()
            ->groupBy(fn (Doctor $doctor): string => $doctor->polyclinic->code);
        /** @var Collection<string, Diagnosis> $diagnoses */
        $diagnoses = Diagnosis::query()->get()->keyBy('code');
        $recorders = User::role('dokter')->get();

        foreach (range(0, self::PATIENT_COUNT - 1) as $index) {
            $patient = $this->createPatient($index);
            $cases = $this->casesFor($patient, $doctorsByPolyclinic, $diagnoses);

            if ($cases === []) {
                continue;
            }

            foreach ($this->visitDates($index) as $visitDate) {
                $case = fake()->randomElement($cases);
                $doctor = $doctorsByPolyclinic[$case['polyclinic']]->random();

                $visit = $this->registerVisit->handle(new VisitData(
                    patientId: $patient->id,
                    polyclinicId: $doctor->polyclinic_id,
                    doctorId: $doctor->id,
                    visitDate: $visitDate,
                    paymentMethod: $this->paymentMethodFor($patient),
                    complaint: $case['complaint'],
                ));

                $status = $this->targetStatus($visitDate);

                if ($status === VisitStatus::Completed) {
                    $this->recordExamination($visit, $patient, $case, $diagnoses, $recorders->random());
                } elseif ($status !== VisitStatus::Waiting) {
                    $this->changeVisitStatus->handle($visit, $status);
                }
            }
        }
    }

    private function seedStaff(): void
    {
        foreach (self::STAFF as $role => $emails) {
            foreach ($emails as $email) {
                $user = User::query()->where('email', $email)->first()
                    ?? User::factory()->create([
                        'email' => $email,
                        'name' => $role === 'dokter' ? 'dr. '.fake()->name() : fake()->name(),
                    ]);

                $user->syncRoles([$role]);
            }
        }
    }

    /**
     * Setiap pasien kelima adalah anak-anak agar Poli Anak memiliki pasien.
     */
    private function createPatient(int $index): Patient
    {
        $attributes = ['medical_record_number' => $this->generateMedicalRecordNumber->handle()];

        if ($index % 5 === 0) {
            $attributes['birth_date'] = fake()->dateTimeBetween('-12 years', '-1 year')->format('Y-m-d');
        }

        return Patient::factory()->create($attributes);
    }

    /**
     * Kasus yang cocok dengan usia dan jenis kelamin pasien, serta poliklinik dan diagnosanya tersedia.
     *
     * @param  Collection<string, Collection<int, Doctor>>  $doctorsByPolyclinic
     * @param  Collection<string, Diagnosis>  $diagnoses
     * @return list<array{complaint: string, polyclinic: string, diagnoses: list<string>, plan: string, patient: string}>
     */
    private function casesFor(Patient $patient, Collection $doctorsByPolyclinic, Collection $diagnoses): array
    {
        $isChild = $patient->age < self::CHILD_AGE_LIMIT;

        return array_values(array_filter(self::CASES, fn (array $case): bool => match ($case['patient']) {
            'child' => $isChild,
            'adult' => ! $isChild,
            'female' => $patient->gender === Gender::Female && $patient->age >= 17 && $patient->age <= 45,
            default => true,
        } && $doctorsByPolyclinic->has($case['polyclinic'])
            && collect($case['diagnoses'])->every(fn (string $code): bool => $diagnoses->has($code))));
    }

    /**
     * Tanggal kunjungan pasien (1-3 kunjungan, urut dari yang terlama).
     * Setiap pasien keempat juga berkunjung hari ini.
     *
     * @return Collection<int, CarbonImmutable>
     */
    private function visitDates(int $index): Collection
    {
        $visitCount = 1 + $index % 3;
        $visitsToday = $index % 4 === 0 ? 1 : 0;

        return collect(range(1, self::HISTORY_DAYS))
            ->random($visitCount - $visitsToday)
            ->when($visitsToday === 1, fn (Collection $daysAgo): Collection => $daysAgo->push(0))
            ->sortDesc()
            ->map(fn (int $daysAgo): CarbonImmutable => CarbonImmutable::today()->subDays($daysAgo))
            ->values();
    }

    /**
     * Kunjungan lampau: Selesai, sebagian Batal. Kunjungan hari ini: Menunggu, Diperiksa, atau Selesai.
     */
    private function targetStatus(CarbonImmutable $visitDate): VisitStatus
    {
        if (! $visitDate->isToday()) {
            return $this->sequence['past']++ % 10 === 0 ? VisitStatus::Cancelled : VisitStatus::Completed;
        }

        return match ($this->sequence['today']++ % 5) {
            0, 3 => VisitStatus::Waiting,
            1 => VisitStatus::InProgress,
            default => VisitStatus::Completed,
        };
    }

    private function paymentMethodFor(Patient $patient): PaymentMethod
    {
        return $patient->bpjs_number
            ? fake()->randomElement([PaymentMethod::Bpjs, PaymentMethod::Bpjs, PaymentMethod::General])
            : fake()->randomElement([PaymentMethod::General, PaymentMethod::Insurance]);
    }

    /**
     * @param  array{complaint: string, polyclinic: string, diagnoses: list<string>, plan: string, patient: string}  $case
     * @param  Collection<string, Diagnosis>  $diagnoses
     */
    private function recordExamination(Visit $visit, Patient $patient, array $case, Collection $diagnoses, User $recorder): void
    {
        $diagnosis = $diagnoses[fake()->randomElement($case['diagnoses'])];
        $isChild = $patient->age < self::CHILD_AGE_LIMIT;
        $hasFever = str_contains($case['complaint'], 'Demam');
        $height = $isChild ? fake()->randomFloat(1, 75, 150) : fake()->randomFloat(1, 145, 182);
        $bodyMassIndex = $isChild ? fake()->randomFloat(1, 14, 19) : fake()->randomFloat(1, 18, 30);

        $examinedAt = $visit->visit_date->toImmutable()->setTime(fake()->numberBetween(8, 14), fake()->numberBetween(0, 59));

        $this->saveMedicalRecord->handle(new MedicalRecordData(
            visitId: $visit->id,
            diagnosisId: $diagnosis->id,
            examinedAt: $examinedAt->isFuture() ? CarbonImmutable::now() : $examinedAt,
            subjective: 'Pasien datang dengan keluhan '.mb_strtolower($case['complaint']).' sejak '.fake()->numberBetween(1, 7).' hari.',
            plan: $case['plan'],
            bloodPressure: $isChild ? null : ($diagnosis->code === 'I10'
                ? fake()->numberBetween(140, 170).'/'.fake()->numberBetween(90, 105)
                : fake()->numberBetween(105, 135).'/'.fake()->numberBetween(65, 85)),
            pulse: $isChild ? fake()->numberBetween(80, 120) : fake()->numberBetween(64, 96),
            respiratoryRate: $isChild ? fake()->numberBetween(20, 30) : fake()->numberBetween(14, 20),
            temperature: $hasFever ? fake()->randomFloat(1, 37.8, 39.5) : fake()->randomFloat(1, 36.2, 37.2),
            weight: round($bodyMassIndex * ($height / 100) ** 2, 1),
            height: $height,
            objective: 'Keadaan umum baik, kesadaran compos mentis.',
            assessment: $diagnosis->name.'.',
        ), $recorder);
    }
}
