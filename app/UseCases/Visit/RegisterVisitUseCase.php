<?php

namespace App\UseCases\Visit;

use App\Actions\Visit\GenerateVisitNumberAction;
use App\DTOs\VisitData;
use App\Enums\VisitStatus;
use App\Models\Visit;
use App\Repositories\VisitRepository;
use App\Services\VisitService;
use Illuminate\Support\Facades\DB;

/**
 * Pendaftaran kunjungan pasien: validasi jadwal, penomoran, lalu antre dengan status Menunggu.
 */
class RegisterVisitUseCase
{
    public function __construct(
        private readonly VisitService $visitService,
        private readonly VisitRepository $visits,
        private readonly GenerateVisitNumberAction $generateVisitNumber,
    ) {}

    public function handle(VisitData $data): Visit
    {
        return DB::transaction(function () use ($data): Visit {
            $this->visitService->ensureSchedulable($data);

            return $this->visits->create([
                ...$data->toArray(),
                'visit_number' => $this->generateVisitNumber->handle($data->visitDate),
                'status' => VisitStatus::Waiting,
            ]);
        });
    }
}
