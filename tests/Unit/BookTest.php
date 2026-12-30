<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Model\Book;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class BookTest extends TestCase
{
    public function testCreateValidBookAndBorrowReturnCycle(): void
    {
        $book = new Book(1, '978-0132350884', 'Clean Code', 'Robert C. Martin', 2008, 2, 2, 1);

        self::assertTrue($book->isAvailable());
        self::assertSame(1, $book->getId());
        self::assertSame('978-0132350884', $book->getIsbn());
        self::assertSame('Clean Code', $book->getTitle());
        self::assertSame('Robert C. Martin', $book->getAuthor());
        self::assertSame(2008, $book->getPublicationYear());
        self::assertSame(2, $book->getTotalCopies());
        self::assertSame(2, $book->getAvailableCopies());
        self::assertSame(1, $book->getCategoryId());

        $book->borrowCopy();
        self::assertSame(1, $book->getAvailableCopies());

        $book->returnCopy();
        self::assertSame(2, $book->getAvailableCopies());
    }

    public function testBorrowThrowsWhenNoCopyAvailable(): void
    {
        $book = new Book(2, '978-0132350884', 'Clean Code', 'Robert C. Martin', 2008, 1, 0, 1);

        $this->expectException(InvalidArgumentException::class);
        $book->borrowCopy();
    }

    public function testReturnThrowsWhenAlreadyFull(): void
    {
        $book = new Book(3, '978-0132350884', 'Clean Code', 'Robert C. Martin', 2008, 2, 2, 1);

        $this->expectException(InvalidArgumentException::class);
        $book->returnCopy();
    }

    public function testEmptyIsbnThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Book(null, '   ', 'Clean Code', 'Robert C. Martin', 2008, 1, 1, 1);
    }
}
