<?php

namespace App\Actions\Visit;

use App\Enums\VisitStatus;
use App\Exceptions\BusinessRuleException;
use App\Models\Visit;
use App\Repositories\VisitRepository;

/**
 * Mengubah status kunjungan sesuai alur: Menunggu -> Diperiksa -> Selesai (atau Batal).
 */
class ChangeVisitStatusAction
{
    public function __construct(private readonly VisitRepository $visits) {}

    public function handle(Visit $visit, VisitStatus $status): Visit
    {
        if ($visit->status === $status) {
            return $visit;
        }

        if (! $visit->status->canTransitionTo($status)) {
            throw new BusinessRuleException(
                "Status kunjungan tidak dapat diubah dari {$visit->status->label()} menjadi {$status->label()}."
            );
        }

        return $this->visits->update($visit, ['status' => $status]);
    }
}
