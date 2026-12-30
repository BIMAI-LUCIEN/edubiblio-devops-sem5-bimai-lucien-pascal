<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Model\Member;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class MemberTest extends TestCase
{
    public function testLoanQuotasByRole(): void
    {
        $student = new Member(1, 'IUT-2025-002', 'Nadia Kamga', 'nadia@edubiblio.local', Member::ROLE_ETUDIANT);
        $teacher = new Member(2, 'IUT-2025-004', 'Dr. Joel Minka', 'joelminka@ccntechnologies.com', Member::ROLE_ENSEIGNANT);

        self::assertSame(1, $student->getId());
        self::assertSame('IUT-2025-002', $student->getMatricule());
        self::assertSame('Nadia Kamga', $student->getFullName());
        self::assertSame('nadia@edubiblio.local', $student->getEmail());
        self::assertSame(Member::ROLE_ETUDIANT, $student->getRole());
        self::assertSame(3, $student->getMaxActiveLoans());
        self::assertSame(5, $teacher->getMaxActiveLoans());
        self::assertTrue($student->isActive());

        $student->deactivate();
        self::assertFalse($student->isActive());
    }

    public function testInvalidEmailThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Member(null, 'IUT-2025-010', 'Test User', 'email-invalide', Member::ROLE_ETUDIANT);
    }

    public function testInvalidRoleThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Member(null, 'IUT-2025-011', 'Test User', 'user@edubiblio.local', 'VISITEUR');
    }
}
