<?php

declare(strict_types=1);

namespace App\Customer\Application\UseCase;

use App\Customer\Application\DTO\CustomerOutputDTO;
use App\Customer\Application\DTO\UpdateCustomerInputDTO;
use App\Customer\Domain\Exception\CustomerEmailAlreadyExistsException;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;

final class UpdateCustomerUseCase
{
    public function __construct(private readonly CustomerRepositoryInterface $repository) {}

    public function execute(string $id, UpdateCustomerInputDTO $input, string $companyId): CustomerOutputDTO
    {
        $customer = $this->repository->findById($id, $companyId);

        if (null === $customer) {
            throw new CustomerNotFoundException($id);
        }

        if (null !== $input->name) {
            $customer->changeName($input->name);
        }

        if (null !== $input->email && $input->email !== $customer->getEmail()) {
            if (null !== $this->repository->findByEmail($input->email)) {
                throw new CustomerEmailAlreadyExistsException($input->email);
            }
            $customer->changeEmail($input->email);
        }

        if (null !== $input->phone) {
            $customer->changePhone($input->phone);
        }

        $this->repository->update($customer);

        return CustomerOutputDTO::fromDomain($customer);
    }
}
