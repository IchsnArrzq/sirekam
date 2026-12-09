<?php

namespace App\Actions\Visit;

use App\Actions\GenerateSequenceNumberAction;
use Carbon\CarbonInterface;

/**
 * Nomor kunjungan harian, format: KJ-20261201-0001.
 */
class GenerateVisitNumberAction
{
    public function __construct(private readonly GenerateSequenceNumberAction $sequence) {}

    public function handle(CarbonInterface $visitDate): string
    {
        $date = $visitDate->format('Ymd');
        $number = $this->sequence->handle("visit:{$date}");

        return "KJ-{$date}-".str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
