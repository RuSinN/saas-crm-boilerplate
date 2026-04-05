<?php

declare(strict_types=1);

namespace App\Contact\Application\DTO;

final readonly class CreateContactInputDTO
{
    public function __construct(
        public string  $customerId,
        public string  $name,
        public ?string $email = null,
        public ?string $phone = null,
    ) {}
}
