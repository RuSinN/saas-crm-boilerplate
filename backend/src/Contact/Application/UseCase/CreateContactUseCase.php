<?php

declare(strict_types=1);

namespace App\Contact\Application\UseCase;

use App\Contact\Application\DTO\ContactOutputDTO;
use App\Contact\Application\DTO\CreateContactInputDTO;
use App\Contact\Domain\Model\Contact;
use App\Contact\Domain\Repository\ContactRepositoryInterface;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;
use App\Shared\Infrastructure\UuidGenerator;

final class CreateContactUseCase
{
    public function __construct(
        private readonly ContactRepositoryInterface  $contactRepository,
        private readonly CustomerRepositoryInterface $customerRepository,
    ) {}

    public function execute(CreateContactInputDTO $input, string $companyId): ContactOutputDTO
    {
        // Validate the customer exists AND belongs to the same company.
        // Uses the scoped lookup so a customer from another tenant cannot be referenced.
        if (null === $this->customerRepository->findByIdAndCompanyId($input->customerId, $companyId)) {
            throw new CustomerNotFoundException($input->customerId);
        }

        $now     = new \DateTimeImmutable();
        $contact = new Contact(
            id:         UuidGenerator::generate(),
            customerId: $input->customerId,
            companyId:  $companyId,
            name:       $input->name,
            email:      $input->email,
            phone:      $input->phone,
            createdAt:  $now,
            updatedAt:  $now,
        );

        $this->contactRepository->save($contact);

        return ContactOutputDTO::fromDomain($contact);
    }
}
