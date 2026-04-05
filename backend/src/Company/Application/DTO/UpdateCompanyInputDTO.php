<?php

declare(strict_types=1);

namespace App\Company\Application\DTO;

final readonly class UpdateCompanyInputDTO
{
    public function __construct(
        public ?string $name,
    ) {}
}
