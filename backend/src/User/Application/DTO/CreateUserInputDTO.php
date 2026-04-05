<?php

declare(strict_types=1);

namespace App\User\Application\DTO;

final readonly class CreateUserInputDTO
{
    public function __construct(
        public string $email,
        public string $password,
        public string $companyId,
        public array  $roles = [],
    ) {}
}
