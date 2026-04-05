<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Security;

use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Minimal UserInterface adapter used only when generating JWT tokens.
 * Not persisted — exists only in-memory during the token creation step.
 */
final class SecurityUser implements UserInterface
{
    public function __construct(
        private readonly string $identifier,
        private readonly array $roles = ['ROLE_USER'],
    ) {}

    public function getUserIdentifier(): string
    {
        return $this->identifier;
    }

    public function getRoles(): array
    {
        return array_unique([...$this->roles, 'ROLE_USER']);
    }

    public function eraseCredentials(): void {}
}
