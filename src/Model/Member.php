<?php

declare(strict_types=1);

namespace App\Model;

use InvalidArgumentException;

final class Member
{
    public const ROLE_ETUDIANT = 'ETUDIANT';
    public const ROLE_ENSEIGNANT = 'ENSEIGNANT';
    public const ROLE_BIBLIOTHECAIRE = 'BIBLIOTHECAIRE';

    private const ALLOWED_ROLES = [
        self::ROLE_ETUDIANT,
        self::ROLE_ENSEIGNANT,
        self::ROLE_BIBLIOTHECAIRE,
    ];

    public function __construct(
        private readonly ?int $id,
        private readonly string $matricule,
        private readonly string $fullName,
        private readonly string $email,
        private readonly string $role = self::ROLE_ETUDIANT,
        private bool $isActive = true
    ) {
        if (!in_array($role, self::ALLOWED_ROLES, true)) {
            throw new InvalidArgumentException('Rôle membre invalide : ' . $role);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse email invalide.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getMaxActiveLoans(): int
    {
        return $this->role === self::ROLE_ENSEIGNANT ? 5 : 3;
    }

    public function deactivate(): void
    {
        $this->isActive = false;
    }
}
