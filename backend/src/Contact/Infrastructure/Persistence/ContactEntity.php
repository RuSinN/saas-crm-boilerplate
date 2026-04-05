<?php

declare(strict_types=1);

namespace App\Contact\Infrastructure\Persistence;

use Doctrine\ORM\Mapping as ORM;

/**
 * Doctrine entity for the Contact aggregate.
 * customer_id is stored as a plain string — no ManyToOne association —
 * keeping the Contact and Customer modules decoupled at the ORM level.
 * The FK constraint lives in the migration only.
 */
#[ORM\Entity]
#[ORM\Table(name: 'contacts')]
class ContactEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(name: 'customer_id', type: 'string', length: 36)]
    private string $customerId;

    #[ORM\Column(name: 'company_id', type: 'string', length: 36)]
    private string $companyId;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $email;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $phone;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        string             $id,
        string             $customerId,
        string             $companyId,
        string             $name,
        ?string            $email,
        ?string            $phone,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt,
    ) {
        $this->id         = $id;
        $this->customerId = $customerId;
        $this->companyId  = $companyId;
        $this->name       = $name;
        $this->email      = $email;
        $this->phone      = $phone;
        $this->createdAt  = $createdAt;
        $this->updatedAt  = $updatedAt;
    }

    public function getId(): string { return $this->id; }

    public function getCustomerId(): string { return $this->customerId; }

    public function getCompanyId(): string { return $this->companyId; }

    public function getName(): string { return $this->name; }

    public function getEmail(): ?string { return $this->email; }

    public function getPhone(): ?string { return $this->phone; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }

    public function setCustomerId(string $customerId): void { $this->customerId = $customerId; }

    public function setName(string $name): void { $this->name = $name; }

    public function setEmail(?string $email): void { $this->email = $email; }

    public function setPhone(?string $phone): void { $this->phone = $phone; }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): void { $this->updatedAt = $updatedAt; }
}
