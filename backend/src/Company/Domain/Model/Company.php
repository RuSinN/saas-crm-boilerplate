<?php

declare(strict_types=1);

namespace App\Company\Domain\Model;

/**
 * Pure domain model — no Symfony or Doctrine dependencies.
 */
final class Company
{
    public function __construct(
        private readonly string    $id,
        private string             $name,
        private \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt,
    ) {}

    public function getId(): string { return $this->id; }

    public function getName(): string { return $this->name; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }

    public function changeName(string $name): void
    {
        $this->name      = $name;
        $this->updatedAt = new \DateTimeImmutable();
    }
}
