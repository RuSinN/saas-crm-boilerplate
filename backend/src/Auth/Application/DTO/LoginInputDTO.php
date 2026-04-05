<?php

declare(strict_types=1);

namespace App\Auth\Application\DTO;

final readonly class LoginInputDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
