<?php

namespace App\Models;

use Database\Factories\MedicalRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'visit_id', 'diagnosis_id', 'recorded_by', 'examined_at',
    'subjective', 'blood_pressure', 'pulse', 'respiratory_rate', 'temperature',
    'weight', 'height', 'objective', 'assessment', 'plan',
])]
class MedicalRecord extends Model
{
    /** @use HasFactory<MedicalRecordFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'examined_at' => 'datetime',
            'pulse' => 'integer',
            'respiratory_rate' => 'integer',
            'temperature' => 'decimal:1',
            'weight' => 'decimal:2',
            'height' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Visit, $this>
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * @return BelongsTo<Diagnosis, $this>
     */
    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(Diagnosis::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Indeks Massa Tubuh, null bila berat/tinggi belum diisi.
     *
     * @return Attribute<float|null, never>
     */
    protected function bodyMassIndex(): Attribute
    {
        return Attribute::get(function (): ?float {
            if (! $this->weight || ! $this->height) {
                return null;
            }

            $heightInMeter = (float) $this->height / 100;

            return round((float) $this->weight / ($heightInMeter ** 2), 1);
        });
    }
}
