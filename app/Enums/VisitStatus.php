<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum VisitStatus: string
{
    use HasOptions;

    case Waiting = 'waiting';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Waiting => 'Menunggu',
            self::InProgress => 'Diperiksa',
            self::Completed => 'Selesai',
            self::Cancelled => 'Batal',
        };
    }

    /**
     * Varian warna badge daisyUI.
     */
    public function color(): string
    {
        return match ($this) {
            self::Waiting => 'warning',
            self::InProgress => 'info',
            self::Completed => 'success',
            self::Cancelled => 'error',
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, match ($this) {
            self::Waiting => [self::InProgress, self::Cancelled],
            self::InProgress => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        }, true);
    }

    public function isFinal(): bool
    {
        return $this === self::Completed || $this === self::Cancelled;
    }
}
