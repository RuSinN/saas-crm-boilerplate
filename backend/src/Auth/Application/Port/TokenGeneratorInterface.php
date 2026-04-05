<?php

declare(strict_types=1);

namespace App\Auth\Application\Port;

interface TokenGeneratorInterface
{
    public function generate(string $userIdentifier, array $roles, string $companyId): string;
}
