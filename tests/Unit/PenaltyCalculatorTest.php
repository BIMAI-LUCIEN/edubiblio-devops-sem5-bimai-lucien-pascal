<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Service\PenaltyCalculator;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class PenaltyCalculatorTest extends TestCase
{
    private PenaltyCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new PenaltyCalculator();
    }

    public function testNoPenaltyWhenReturnedOnOrBeforeDueDate(): void
    {
        $due = new DateTimeImmutable('2025-01-20');
        $returnedEarly = new DateTimeImmutable('2025-01-18');
        $returnedOnTime = new DateTimeImmutable('2025-01-20');

        self::assertSame(0, $this->calculator->calculateLateDays($due, $returnedEarly));
        self::assertSame(0.0, $this->calculator->calculatePenalty($due, $returnedOnTime));
    }

    public function testStandardDailyPenaltyCalculation(): void
    {
        $due = new DateTimeImmutable('2025-01-20');
        $returnedLate = new DateTimeImmutable('2025-01-24');

        self::assertSame(4, $this->calculator->calculateLateDays($due, $returnedLate));
        self::assertSame(1000.0, $this->calculator->calculatePenalty($due, $returnedLate));
    }

    public function testPenaltyIsCappedAtMaximum(): void
    {
        $due = new DateTimeImmutable('2025-01-01');
        $returnedVeryLate = new DateTimeImmutable('2025-03-01');

        self::assertSame(PenaltyCalculator::MAX_PENALTY_FCFA, $this->calculator->calculatePenalty($due, $returnedVeryLate));
    }
}
