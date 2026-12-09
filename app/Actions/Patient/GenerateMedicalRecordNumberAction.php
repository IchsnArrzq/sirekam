<?php

namespace App\Actions\Patient;

use App\Actions\GenerateSequenceNumberAction;

/**
 * Nomor Rekam Medis pasien, format: RM-000001.
 */
class GenerateMedicalRecordNumberAction
{
    public function __construct(private readonly GenerateSequenceNumberAction $sequence) {}

    public function handle(): string
    {
        return 'RM-'.str_pad((string) $this->sequence->handle('patient'), 6, '0', STR_PAD_LEFT);
    }
}
