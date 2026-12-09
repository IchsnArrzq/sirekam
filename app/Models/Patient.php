<?php

namespace App\Models;

use App\Enums\BloodType;
use App\Enums\Gender;
use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'medical_record_number', 'nik', 'bpjs_number', 'name', 'gender',
    'birth_place', 'birth_date', 'blood_type', 'phone', 'address',
])]
class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'blood_type' => BloodType::class,
            'birth_date' => 'date',
        ];
    }

    /**
     * @return HasMany<Visit, $this>
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /**
     * Umur pasien dalam tahun.
     *
     * @return Attribute<int, never>
     */
    protected function age(): Attribute
    {
        return Attribute::get(fn (): int => (int) $this->birth_date?->age);
    }

    public function displayName(): string
    {
        return "{$this->medical_record_number} - {$this->name}";
    }
}
