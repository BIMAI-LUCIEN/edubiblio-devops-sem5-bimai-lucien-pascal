<?php

declare(strict_types=1);

namespace App\Model;

use InvalidArgumentException;

final class Book
{
    public function __construct(
        private readonly ?int $id,
        private readonly string $isbn,
        private string $title,
        private string $author,
        private readonly int $publicationYear,
        private int $totalCopies,
        private int $availableCopies,
        private readonly int $categoryId
    ) {
        if (trim($isbn) === '') {
            throw new InvalidArgumentException('L\'ISBN est obligatoire.');
        }
        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }
        if ($totalCopies < 1) {
            throw new InvalidArgumentException('Le nombre total d\'exemplaires doit être au moins 1.');
        }
        if ($availableCopies < 0 || $availableCopies > $totalCopies) {
            throw new InvalidArgumentException('Le nombre d\'exemplaires disponibles est invalide.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getPublicationYear(): int
    {
        return $this->publicationYear;
    }

    public function getTotalCopies(): int
    {
        return $this->totalCopies;
    }

    public function getAvailableCopies(): int
    {
        return $this->availableCopies;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function isAvailable(): bool
    {
        return $this->availableCopies > 0;
    }

    public function borrowCopy(): void
    {
        if (!$this->isAvailable()) {
            throw new InvalidArgumentException('Aucun exemplaire disponible pour cet ouvrage.');
        }
        $this->availableCopies--;
    }

    public function returnCopy(): void
    {
        if ($this->availableCopies >= $this->totalCopies) {
            throw new InvalidArgumentException('Tous les exemplaires sont déjà en rayon.');
        }
        $this->availableCopies++;
    }
}
