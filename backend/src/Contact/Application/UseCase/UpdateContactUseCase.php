<?php

declare(strict_types=1);

namespace App\Contact\Application\UseCase;

use App\Contact\Application\DTO\ContactOutputDTO;
use App\Contact\Application\DTO\UpdateContactInputDTO;
use App\Contact\Domain\Exception\ContactNotFoundException;
use App\Contact\Domain\Repository\ContactRepositoryInterface;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;

final class UpdateContactUseCase
{
    public function __construct(
        private readonly ContactRepositoryInterface  $contactRepository,
        private readonly CustomerRepositoryInterface $customerRepository,
    ) {}

    public function execute(string $id, UpdateContactInputDTO $input, string $companyId): ContactOutputDTO
    {
        $contact = $this->contactRepository->findById($id, $companyId);

        if (null === $contact) {
            throw new ContactNotFoundException($id);
        }

        if (null !== $input->customerId && $input->customerId !== $contact->getCustomerId()) {
            // New customer must exist and belong to the same company.
            if (null === $this->customerRepository->findByIdAndCompanyId($input->customerId, $companyId)) {
                throw new CustomerNotFoundException($input->customerId);
            }
            $contact->changeCustomer($input->customerId);
        }

        if (null !== $input->name) {
            $contact->changeName($input->name);
        }

        if (null !== $input->email) {
            $contact->changeEmail($input->email);
        }

        if (null !== $input->phone) {
            $contact->changePhone($input->phone);
        }

        $this->contactRepository->update($contact);

        return ContactOutputDTO::fromDomain($contact);
    }
}
