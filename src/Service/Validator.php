<?php

declare(strict_types=1);

namespace App\Service;

final class Validator
{
    public function isValidIsbn(string $isbn): bool
    {
        $clean = str_replace(['-', ' '], '', trim($isbn));
        return preg_match('/^(\d{10}|\d{13})$/', $clean) === 1;
    }

    public function isValidPublicationYear(int $year): bool
    {
        $currentYear = (int)date('Y');
        return $year >= 1450 && $year <= $currentYear + 1;
    }

    public function isValidMatricule(string $matricule): bool
    {
        return preg_match('/^[A-Z]{2,6}-\d{4}-\d{3,5}$/', trim($matricule)) === 1;
    }
}
