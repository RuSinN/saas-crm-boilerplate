<?php

declare(strict_types=1);

namespace App\Company\Application\DTO;

final readonly class ListCompaniesInputDTO
{
    public function __construct(
        public int     $page,
        public int     $limit,
        public ?string $name,
    ) {}
}
