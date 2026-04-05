<?php

declare(strict_types=1);

namespace App\Customer\Application\DTO;

final readonly class UpdateCustomerInputDTO
{
    public function __construct(
        public ?string $name  = null,
        public ?string $email = null,
        public ?string $phone = null,
    ) {}
}
