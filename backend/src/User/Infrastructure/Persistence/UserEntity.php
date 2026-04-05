<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Persistence;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Doctrine entity that also serves as the Symfony Security user.
 * Lives in Infrastructure — it is allowed to depend on Doctrine and Symfony.
 */
#[ORM\Entity]
#[ORM\Table(name: 'users')]
class UserEntity implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column]
    private string $password;

    #[ORM\Column(type: 'json')]
    private array $roles;

    #[ORM\Column(name: 'company_id', type: 'string', length: 36)]
    private string $companyId;

    public function __construct(string $id, string $email, string $password, string $companyId, array $roles = ['ROLE_USER'])
    {
        $this->id        = $id;
        $this->email     = $email;
        $this->password  = $password;
        $this->companyId = $companyId;
        $this->roles     = $roles;
    }

    public function getId(): string { return $this->id; }

    public function getEmail(): string { return $this->email; }

    public function getPassword(): string { return $this->password; }

    public function getCompanyId(): string { return $this->companyId; }

    public function getRoles(): array { return array_unique([...$this->roles, 'ROLE_USER']); }

    public function getUserIdentifier(): string { return $this->email; }

    public function eraseCredentials(): void {}

    // Setters used by DoctrineUserRepository::update()

    public function setEmail(string $email): void { $this->email = $email; }

    public function setPassword(string $password): void { $this->password = $password; }

    public function setRoles(array $roles): void { $this->roles = $roles; }
}
