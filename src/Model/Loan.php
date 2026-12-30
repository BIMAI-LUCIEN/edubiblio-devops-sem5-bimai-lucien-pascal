<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Loan
{
    public const STATUS_EN_COURS = 'EN_COURS';
    public const STATUS_RETOURNE = 'RETOURNE';
    public const STATUS_EN_RETARD = 'EN_RETARD';

    public function __construct(
        private readonly ?int $id,
        private readonly int $bookId,
        private readonly int $memberId,
        private readonly DateTimeImmutable $loanDate,
        private readonly DateTimeImmutable $dueDate,
        private ?DateTimeImmutable $returnDate = null,
        private float $penaltyAmount = 0.0,
        private string $status = self::STATUS_EN_COURS
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBookId(): int
    {
        return $this->bookId;
    }

    public function getMemberId(): int
    {
        return $this->memberId;
    }

    public function getLoanDate(): DateTimeImmutable
    {
        return $this->loanDate;
    }

    public function getDueDate(): DateTimeImmutable
    {
        return $this->dueDate;
    }

    public function getReturnDate(): ?DateTimeImmutable
    {
        return $this->returnDate;
    }

    public function getPenaltyAmount(): float
    {
        return $this->penaltyAmount;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function isOverdue(DateTimeImmutable $referenceDate): bool
    {
        if ($this->status === self::STATUS_RETOURNE) {
            return false;
        }
        return $referenceDate > $this->dueDate;
    }

    public function markReturned(DateTimeImmutable $returnDate, float $penaltyAmount): void
    {
        $this->returnDate = $returnDate;
        $this->penaltyAmount = max(0.0, $penaltyAmount);
        $this->status = self::STATUS_RETOURNE;
    }
}
