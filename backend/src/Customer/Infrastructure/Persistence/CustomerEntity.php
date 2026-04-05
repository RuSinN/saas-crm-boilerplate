<?php

declare(strict_types=1);

namespace App\Customer\Infrastructure\Persistence;

use Doctrine\ORM\Mapping as ORM;

/**
 * Doctrine entity for the Customer aggregate.
 * Lives in Infrastructure — allowed to depend on Doctrine.
 */
#[ORM\Entity]
#[ORM\Table(name: 'customers')]
class CustomerEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $phone;

    #[ORM\Column(name: 'company_id', type: 'string', length: 36)]
    private string $companyId;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        string             $id,
        string             $name,
        string             $email,
        ?string            $phone,
        string             $companyId,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt,
    ) {
        $this->id        = $id;
        $this->name      = $name;
        $this->email     = $email;
        $this->phone     = $phone;
        $this->companyId = $companyId;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): string { return $this->id; }

    public function getName(): string { return $this->name; }

    public function getEmail(): string { return $this->email; }

    public function getPhone(): ?string { return $this->phone; }

    public function getCompanyId(): string { return $this->companyId; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }

    public function setName(string $name): void { $this->name = $name; }

    public function setEmail(string $email): void { $this->email = $email; }

    public function setPhone(?string $phone): void { $this->phone = $phone; }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): void { $this->updatedAt = $updatedAt; }
}
