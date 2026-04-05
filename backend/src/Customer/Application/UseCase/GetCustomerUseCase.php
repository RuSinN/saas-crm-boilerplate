<?php

declare(strict_types=1);

namespace App\Customer\Application\UseCase;

use App\Customer\Application\DTO\CustomerOutputDTO;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;

final class GetCustomerUseCase
{
    public function __construct(private readonly CustomerRepositoryInterface $repository) {}

    public function execute(string $id, string $companyId): CustomerOutputDTO
    {
        $customer = $this->repository->findById($id, $companyId);

        if (null === $customer) {
            throw new CustomerNotFoundException($id);
        }

        return CustomerOutputDTO::fromDomain($customer);
    }
}
