<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Book;
use App\Model\Loan;
use App\Model\Member;
use DateTimeImmutable;
use RuntimeException;

final class LoanService
{
    public const DEFAULT_LOAN_DAYS = 14;

    public function __construct(
        private readonly PenaltyCalculator $penaltyCalculator
    ) {
    }

    public function createLoan(
        Book $book,
        Member $member,
        int $currentActiveLoansCount,
        DateTimeImmutable $loanDate
    ): Loan {
        if (!$member->isActive()) {
            throw new RuntimeException('Le compte membre est désactivé.');
        }
        if ($currentActiveLoansCount >= $member->getMaxActiveLoans()) {
            throw new RuntimeException('Quota maximal d\'emprunts simultanés atteint.');
        }
        if (!$book->isAvailable()) {
            throw new RuntimeException('Cet ouvrage n\'est pas disponible actuellement.');
        }

        $book->borrowCopy();
        $dueDate = $loanDate->modify('+' . self::DEFAULT_LOAN_DAYS . ' days');

        return new Loan(
            id: null,
            bookId: $book->getId() ?? 0,
            memberId: $member->getId() ?? 0,
            loanDate: $loanDate,
            dueDate: $dueDate
        );
    }

    public function returnLoan(Loan $loan, Book $book, DateTimeImmutable $returnDate): Loan
    {
        if ($loan->getStatus() === Loan::STATUS_RETOURNE) {
            throw new RuntimeException('Cet emprunt a déjà été clôturé.');
        }

        $penalty = $this->penaltyCalculator->calculatePenalty($loan->getDueDate(), $returnDate);
        $loan->markReturned($returnDate, $penalty);
        $book->returnCopy();

        return $loan;
    }
}
