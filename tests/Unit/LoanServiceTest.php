<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Model\Book;
use App\Model\Loan;
use App\Model\Member;
use App\Service\LoanService;
use App\Service\PenaltyCalculator;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class LoanServiceTest extends TestCase
{
    private LoanService $service;

    protected function setUp(): void
    {
        $this->service = new LoanService(new PenaltyCalculator());
    }

    public function testCreateAndReturnLoanWithLatePenalty(): void
    {
        $book = new Book(1, '978-1942788003', 'The DevOps Handbook', 'Gene Kim', 2016, 2, 2, 3);
        $member = new Member(2, 'IUT-2025-002', 'Nadia Kamga', 'nadia@edubiblio.local', Member::ROLE_ETUDIANT);
        $loanDate = new DateTimeImmutable('2025-01-01');

        $loan = $this->service->createLoan($book, $member, 1, $loanDate);

        self::assertNull($loan->getId());
        self::assertSame(1, $loan->getBookId());
        self::assertSame(2, $loan->getMemberId());
        self::assertSame('2025-01-01', $loan->getLoanDate()->format('Y-m-d'));
        self::assertSame(1, $book->getAvailableCopies());
        self::assertSame('2025-01-15', $loan->getDueDate()->format('Y-m-d'));
        self::assertTrue($loan->isOverdue(new DateTimeImmutable('2025-01-18')));

        $returned = $this->service->returnLoan($loan, $book, new DateTimeImmutable('2025-01-18'));

        self::assertSame('2025-01-18', $returned->getReturnDate()?->format('Y-m-d'));
        self::assertSame(Loan::STATUS_RETOURNE, $returned->getStatus());
        self::assertSame(750.0, $returned->getPenaltyAmount());
        self::assertSame(2, $book->getAvailableCopies());
        self::assertFalse($returned->isOverdue(new DateTimeImmutable('2025-02-01')));
    }

    public function testCreateLoanFailsWhenQuotaReached(): void
    {
        $book = new Book(1, '978-1942788003', 'The DevOps Handbook', 'Gene Kim', 2016, 2, 2, 3);
        $member = new Member(2, 'IUT-2025-002', 'Nadia Kamga', 'nadia@edubiblio.local', Member::ROLE_ETUDIANT);

        $this->expectException(RuntimeException::class);
        $this->service->createLoan($book, $member, 3, new DateTimeImmutable('2025-01-01'));
    }

    public function testCreateLoanFailsForInactiveMember(): void
    {
        $book = new Book(1, '978-1942788003', 'The DevOps Handbook', 'Gene Kim', 2016, 2, 2, 3);
        $member = new Member(2, 'IUT-2025-002', 'Nadia Kamga', 'nadia@edubiblio.local', Member::ROLE_ETUDIANT, false);

        $this->expectException(RuntimeException::class);
        $this->service->createLoan($book, $member, 0, new DateTimeImmutable('2025-01-01'));
    }

    public function testDoubleReturnThrowsException(): void
    {
        $book = new Book(1, '978-1942788003', 'The DevOps Handbook', 'Gene Kim', 2016, 2, 2, 3);
        $member = new Member(2, 'IUT-2025-002', 'Nadia Kamga', 'nadia@edubiblio.local', Member::ROLE_ETUDIANT);
        $loan = $this->service->createLoan($book, $member, 0, new DateTimeImmutable('2025-01-01'));

        $this->service->returnLoan($loan, $book, new DateTimeImmutable('2025-01-10'));

        $this->expectException(RuntimeException::class);
        $this->service->returnLoan($loan, $book, new DateTimeImmutable('2025-01-12'));
    }
}
