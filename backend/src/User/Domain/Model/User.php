<?php

declare(strict_types=1);

namespace App\User\Domain\Model;

/**
 * Pure domain model — no Symfony or Doctrine dependencies.
 */
final class User
{
    public function __construct(
        private readonly string $id,
        private string $email,
        private string $hashedPassword,
        private readonly string $companyId,
        private array $roles = ['ROLE_USER'],
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getHashedPassword(): string
    {
        return $this->hashedPassword;
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    public function getRoles(): array
    {
        return array_unique([...$this->roles, 'ROLE_USER']);
    }

    public function changeEmail(string $email): void
    {
        $this->email = $email;
    }

    public function changePassword(string $hashedPassword): void
    {
        $this->hashedPassword = $hashedPassword;
    }

    public function changeRoles(array $roles): void
    {
        $this->roles = $roles;
    }
}
