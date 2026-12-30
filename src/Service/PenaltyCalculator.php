<?php

declare(strict_types=1);

namespace App\Service;

use DateTimeImmutable;

final class PenaltyCalculator
{
    public const DAILY_RATE_FCFA = 250.0;
    public const MAX_PENALTY_FCFA = 5000.0;

    public function calculateLateDays(DateTimeImmutable $dueDate, DateTimeImmutable $returnDate): int
    {
        if ($returnDate <= $dueDate) {
            return 0;
        }
        $diff = $dueDate->diff($returnDate);
        return (int)$diff->days;
    }

    public function calculatePenalty(DateTimeImmutable $dueDate, DateTimeImmutable $returnDate): float
    {
        $lateDays = $this->calculateLateDays($dueDate, $returnDate);
        if ($lateDays === 0) {
            return 0.0;
        }
        return min(self::MAX_PENALTY_FCFA, $lateDays * self::DAILY_RATE_FCFA);
    }
}
