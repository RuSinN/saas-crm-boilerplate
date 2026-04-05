<?php

declare(strict_types=1);

namespace App\User\Application\DTO;

final readonly class ListUsersInputDTO
{
    public function __construct(
        public int     $page  = 1,
        public int     $limit = 20,
        public ?string $email = null,
        public ?string $role  = null,
    ) {}
}
