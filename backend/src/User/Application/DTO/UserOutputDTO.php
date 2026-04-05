<?php

declare(strict_types=1);

namespace App\User\Application\DTO;

use App\User\Domain\Model\User;
use OpenApi\Attributes as OA;

final readonly class UserOutputDTO
{
    public function __construct(
        #[OA\Property(type: 'string', format: 'uuid', example: 'a1b2c3d4-e5f6-7890-abcd-ef1234567890')]
        public string $id,
        #[OA\Property(type: 'string', format: 'email', example: 'user@example.com')]
        public string $email,
        #[OA\Property(type: 'string', format: 'uuid', example: 'b2c3d4e5-f6a7-8901-bcde-f12345678901')]
        public string $companyId,
        #[OA\Property(type: 'array', items: new OA\Items(type: 'string'), example: ['ROLE_USER'])]
        public array  $roles,
    ) {}

    public static function fromDomain(User $user): self
    {
        return new self(
            id:        $user->getId(),
            email:     $user->getEmail(),
            companyId: $user->getCompanyId(),
            roles:     $user->getRoles(),
        );
    }
}
