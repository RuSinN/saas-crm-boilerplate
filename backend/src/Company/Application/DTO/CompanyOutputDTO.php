<?php

declare(strict_types=1);

namespace App\Company\Application\DTO;

use App\Company\Domain\Model\Company;
use OpenApi\Attributes as OA;

final readonly class CompanyOutputDTO
{
    public function __construct(
        #[OA\Property(type: 'string', format: 'uuid', example: 'a1b2c3d4-e5f6-7890-abcd-ef1234567890')]
        public string $id,
        #[OA\Property(type: 'string', example: 'Globex Corporation')]
        public string $name,
        #[OA\Property(type: 'string', format: 'date-time', example: '2026-04-05T10:00:00+00:00')]
        public string $createdAt,
        #[OA\Property(type: 'string', format: 'date-time', example: '2026-04-05T12:00:00+00:00')]
        public string $updatedAt,
    ) {}

    public static function fromDomain(Company $company): self
    {
        return new self(
            id:        $company->getId(),
            name:      $company->getName(),
            createdAt: $company->getCreatedAt()->format(\DateTimeInterface::ATOM),
            updatedAt: $company->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        );
    }
}
