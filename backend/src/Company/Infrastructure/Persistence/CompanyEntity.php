<?php

declare(strict_types=1);

namespace App\Company\Infrastructure\Persistence;

use Doctrine\ORM\Mapping as ORM;

/**
 * Doctrine entity for the Company aggregate.
 * Lives in Infrastructure — allowed to depend on Doctrine.
 */
#[ORM\Entity]
#[ORM\Table(name: 'companies')]
class CompanyEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        string             $id,
        string             $name,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt,
    ) {
        $this->id        = $id;
        $this->name      = $name;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): string { return $this->id; }

    public function getName(): string { return $this->name; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }

    public function setName(string $name): void { $this->name = $name; }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): void { $this->updatedAt = $updatedAt; }
}
