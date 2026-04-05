<?php

declare(strict_types=1);

namespace App\Contact\Application\DTO;

use App\Contact\Domain\Model\Contact;
use OpenApi\Attributes as OA;

final readonly class ContactOutputDTO
{
    public function __construct(
        #[OA\Property(type: 'string', format: 'uuid', example: 'a1b2c3d4-e5f6-7890-abcd-ef1234567890')]
        public string  $id,
        #[OA\Property(type: 'string', format: 'uuid', example: 'b2c3d4e5-f6a7-8901-bcde-f12345678901')]
        public string  $customerId,
        #[OA\Property(type: 'string', format: 'uuid', example: 'aaaaaaaa-0000-0000-0000-000000000001')]
        public string  $companyId,
        #[OA\Property(type: 'string', example: 'Homer Simpson')]
        public string  $name,
        #[OA\Property(type: 'string', format: 'email', nullable: true, example: 'homer@globex.com')]
        public ?string $email,
        #[OA\Property(type: 'string', nullable: true, example: '+1-555-7777')]
        public ?string $phone,
        #[OA\Property(type: 'string', format: 'date-time', example: '2026-04-04T10:00:00+00:00')]
        public string  $createdAt,
        #[OA\Property(type: 'string', format: 'date-time', example: '2026-04-04T12:00:00+00:00')]
        public string  $updatedAt,
    ) {}

    public static function fromDomain(Contact $contact): self
    {
        return new self(
            id:         $contact->getId(),
            customerId: $contact->getCustomerId(),
            companyId:  $contact->getCompanyId(),
            name:       $contact->getName(),
            email:      $contact->getEmail(),
            phone:      $contact->getPhone(),
            createdAt:  $contact->getCreatedAt()->format(\DateTimeInterface::ATOM),
            updatedAt:  $contact->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        );
    }
}
