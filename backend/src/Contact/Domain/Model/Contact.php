<?php

declare(strict_types=1);

namespace App\Contact\Domain\Model;

/**
 * Pure domain model — no Symfony or Doctrine dependencies.
 * Relation to Customer is expressed as a plain customerId string,
 * keeping the Contact and Customer modules fully decoupled.
 */
final class Contact
{
    public function __construct(
        private readonly string    $id,
        private string             $customerId,
        private readonly string    $companyId,
        private string             $name,
        private ?string            $email,
        private ?string            $phone,
        private \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt,
    ) {}

    public function getId(): string { return $this->id; }

    public function getCustomerId(): string { return $this->customerId; }

    public function getCompanyId(): string { return $this->companyId; }

    public function getName(): string { return $this->name; }

    public function getEmail(): ?string { return $this->email; }

    public function getPhone(): ?string { return $this->phone; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }

    public function changeName(string $name): void
    {
        $this->name      = $name;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function changeEmail(?string $email): void
    {
        $this->email     = $email;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function changePhone(?string $phone): void
    {
        $this->phone     = $phone;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function changeCustomer(string $customerId): void
    {
        $this->customerId = $customerId;
        $this->updatedAt  = new \DateTimeImmutable();
    }
}
