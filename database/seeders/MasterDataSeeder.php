<?php

namespace Database\Seeders;

use App\Models\Diagnosis;
use App\Models\Doctor;
use App\Models\Polyclinic;
use Illuminate\Database\Seeder;

/**
 * Master data awal: poliklinik, dokter, dan diagnosa ICD-10 yang umum di layanan primer.
 */
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $polyclinics = [
            ['code' => 'UMUM', 'name' => 'Poli Umum', 'specialization' => null],
            ['code' => 'GIGI', 'name' => 'Poli Gigi', 'specialization' => 'Dokter Gigi'],
            ['code' => 'ANAK', 'name' => 'Poli Anak', 'specialization' => 'Sp.A'],
            ['code' => 'PDL', 'name' => 'Poli Penyakit Dalam', 'specialization' => 'Sp.PD'],
            ['code' => 'KIA', 'name' => 'Poli KIA & Kandungan', 'specialization' => 'Sp.OG'],
        ];

        foreach ($polyclinics as $data) {
            $polyclinic = Polyclinic::query()->updateOrCreate(
                ['code' => $data['code']],
                ['name' => $data['name'], 'description' => "Pelayanan rawat jalan {$data['name']}.", 'is_active' => true],
            );

            if ($polyclinic->doctors()->doesntExist()) {
                Doctor::factory()->count(2)->for($polyclinic)->create(['specialization' => $data['specialization']]);
            }
        }

        foreach ($this->diagnoses() as $code => $name) {
            Diagnosis::query()->updateOrCreate(['code' => $code], ['name' => $name]);
        }
    }

    /**
     * @return array<string, string>
     */
    private function diagnoses(): array
    {
        return [
            'A01.0' => 'Demam tifoid',
            'A09' => 'Diare dan gastroenteritis yang diduga infeksi',
            'A90' => 'Demam dengue',
            'A91' => 'Demam berdarah dengue',
            'B35.4' => 'Tinea korporis',
            'B86' => 'Skabies',
            'D64.9' => 'Anemia',
            'E11.9' => 'Diabetes melitus tipe 2 tanpa komplikasi',
            'E78.5' => 'Hiperlipidemia',
            'F41.9' => 'Gangguan cemas',
            'G43.9' => 'Migrain',
            'H10.9' => 'Konjungtivitis',
            'H66.9' => 'Otitis media',
            'I10' => 'Hipertensi esensial (primer)',
            'J00' => 'Nasofaringitis akut (common cold)',
            'J02.9' => 'Faringitis akut',
            'J03.9' => 'Tonsilitis akut',
            'J06.9' => 'Infeksi saluran pernapasan atas akut',
            'J18.9' => 'Pneumonia',
            'J30.4' => 'Rinitis alergi',
            'J45.9' => 'Asma',
            'K02.9' => 'Karies gigi',
            'K04.0' => 'Pulpitis',
            'K05.1' => 'Gingivitis kronis',
            'K29.7' => 'Gastritis',
            'K30' => 'Dispepsia',
            'K59.0' => 'Konstipasi',
            'L20.9' => 'Dermatitis atopik',
            'L30.9' => 'Dermatitis',
            'M54.5' => 'Nyeri punggung bawah',
            'M79.1' => 'Mialgia',
            'N39.0' => 'Infeksi saluran kemih',
            'N94.6' => 'Dismenore',
            'R50.9' => 'Demam',
            'R51' => 'Sakit kepala',
            'S93.4' => 'Keseleo pergelangan kaki',
            'T14.1' => 'Luka terbuka',
            'Z00.0' => 'Pemeriksaan kesehatan umum',
            'Z34.9' => 'Pengawasan kehamilan normal',
        ];
    }
}
