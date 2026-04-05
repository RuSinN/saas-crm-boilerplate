<?php

declare(strict_types=1);

namespace App\Auth\Application\DTO;

final readonly class LoginOutputDTO
{
    public function __construct(
        public string $token,
    ) {}
}
