<?php

declare(strict_types=1);

namespace App\Customer\Application\DTO;

final readonly class CreateCustomerInputDTO
{
    public function __construct(
        public string  $name,
        public string  $email,
        public ?string $phone = null,
    ) {}
}
