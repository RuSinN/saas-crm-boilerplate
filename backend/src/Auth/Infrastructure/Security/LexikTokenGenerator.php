<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Security;

use App\Auth\Application\Port\TokenGeneratorInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;

final class LexikTokenGenerator implements TokenGeneratorInterface
{
    public function __construct(private readonly JWTTokenManagerInterface $jwtManager) {}

    public function generate(string $userIdentifier, array $roles, string $companyId): string
    {
        return $this->jwtManager->createFromPayload(
            new SecurityUser($userIdentifier, $roles),
            ['companyId' => $companyId, 'roles' => $roles],
        );
    }
}
