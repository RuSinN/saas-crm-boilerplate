<?php

declare(strict_types=1);

namespace App\Customer\Application\UseCase;

use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;

final class DeleteCustomerUseCase
{
    public function __construct(private readonly CustomerRepositoryInterface $repository) {}

    public function execute(string $id, string $companyId): void
    {
        if (null === $this->repository->findById($id, $companyId)) {
            throw new CustomerNotFoundException($id);
        }

        $this->repository->delete($id);
    }
}
