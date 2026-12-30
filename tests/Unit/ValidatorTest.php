<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Service\Validator;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    private Validator $validator;

    protected function setUp(): void
    {
        $this->validator = new Validator();
    }

    public function testIsbnValidation(): void
    {
        self::assertTrue($this->validator->isValidIsbn('978-0132350884'));
        self::assertTrue($this->validator->isValidIsbn('0132350882'));
        self::assertFalse($this->validator->isValidIsbn('INVALID-123'));
    }

    public function testPublicationYearValidation(): void
    {
        self::assertTrue($this->validator->isValidPublicationYear(2024));
        self::assertFalse($this->validator->isValidPublicationYear(1200));
        self::assertFalse($this->validator->isValidPublicationYear(2099));
    }

    public function testMatriculeValidation(): void
    {
        self::assertTrue($this->validator->isValidMatricule('IUT-2025-001'));
        self::assertFalse($this->validator->isValidMatricule('2025-001'));
    }
}
