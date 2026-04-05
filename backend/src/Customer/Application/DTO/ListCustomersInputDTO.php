<?php

declare(strict_types=1);

namespace App\Customer\Application\DTO;

final readonly class ListCustomersInputDTO
{
    public function __construct(
        public int     $page  = 1,
        public int     $limit = 20,
        public ?string $name  = null,
        public ?string $email = null,
        public ?string $phone = null,
    ) {}
}
