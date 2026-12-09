<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum PaymentMethod: string
{
    use HasOptions;

    case General = 'umum';
    case Bpjs = 'bpjs';
    case Insurance = 'asuransi';

    public function label(): string
    {
        return match ($this) {
            self::General => 'Umum',
            self::Bpjs => 'BPJS Kesehatan',
            self::Insurance => 'Asuransi',
        };
    }
}
