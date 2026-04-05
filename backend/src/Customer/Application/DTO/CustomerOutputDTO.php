<?php

declare(strict_types=1);

namespace App\Customer\Application\DTO;

use App\Customer\Domain\Model\Customer;
use OpenApi\Attributes as OA;

final readonly class CustomerOutputDTO
{
    public function __construct(
        #[OA\Property(type: 'string', format: 'uuid', example: 'a1b2c3d4-e5f6-7890-abcd-ef1234567890')]
        public string  $id,
        #[OA\Property(type: 'string', example: 'Acme Corp')]
        public string  $name,
        #[OA\Property(type: 'string', format: 'email', example: 'contact@acme.com')]
        public string  $email,
        #[OA\Property(type: 'string', nullable: true, example: '+1-555-0100')]
        public ?string $phone,
        #[OA\Property(type: 'string', format: 'uuid', example: 'aaaaaaaa-0000-0000-0000-000000000001')]
        public string  $companyId,
        #[OA\Property(type: 'string', format: 'date-time', example: '2026-04-04T10:00:00+00:00')]
        public string  $createdAt,
        #[OA\Property(type: 'string', format: 'date-time', example: '2026-04-04T12:00:00+00:00')]
        public string  $updatedAt,
    ) {}

    public static function fromDomain(Customer $customer): self
    {
        return new self(
            id:        $customer->getId(),
            name:      $customer->getName(),
            email:     $customer->getEmail(),
            phone:     $customer->getPhone(),
            companyId: $customer->getCompanyId(),
            createdAt: $customer->getCreatedAt()->format(\DateTimeInterface::ATOM),
            updatedAt: $customer->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        );
    }
}
