<?php

namespace Tests\Unit\Enums;

use App\Enums\VisitStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class VisitStatusTest extends TestCase
{
    /**
     * @return array<string, array{VisitStatus, VisitStatus, bool}>
     */
    public static function transitions(): array
    {
        return [
            'menunggu ke diperiksa' => [VisitStatus::Waiting, VisitStatus::InProgress, true],
            'menunggu ke batal' => [VisitStatus::Waiting, VisitStatus::Cancelled, true],
            'menunggu langsung selesai' => [VisitStatus::Waiting, VisitStatus::Completed, false],
            'diperiksa ke selesai' => [VisitStatus::InProgress, VisitStatus::Completed, true],
            'diperiksa kembali menunggu' => [VisitStatus::InProgress, VisitStatus::Waiting, false],
            'selesai ke batal' => [VisitStatus::Completed, VisitStatus::Cancelled, false],
            'batal ke menunggu' => [VisitStatus::Cancelled, VisitStatus::Waiting, false],
        ];
    }

    #[DataProvider('transitions')]
    public function test_allows_only_the_defined_status_flow(VisitStatus $from, VisitStatus $to, bool $allowed): void
    {
        $this->assertSame($allowed, $from->canTransitionTo($to));
    }
}
