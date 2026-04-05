<?php

declare(strict_types=1);

namespace App\Customer\Application\UseCase;

use App\Customer\Application\DTO\CreateCustomerInputDTO;
use App\Customer\Application\DTO\CustomerOutputDTO;
use App\Customer\Domain\Exception\CustomerEmailAlreadyExistsException;
use App\Customer\Domain\Model\Customer;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;
use App\Shared\Infrastructure\UuidGenerator;

final class CreateCustomerUseCase
{
    public function __construct(private readonly CustomerRepositoryInterface $repository) {}

    public function execute(CreateCustomerInputDTO $input, string $companyId): CustomerOutputDTO
    {
        if (null !== $this->repository->findByEmail($input->email)) {
            throw new CustomerEmailAlreadyExistsException($input->email);
        }

        $now      = new \DateTimeImmutable();
        $customer = new Customer(
            id:        UuidGenerator::generate(),
            name:      $input->name,
            email:     $input->email,
            phone:     $input->phone,
            companyId: $companyId,
            createdAt: $now,
            updatedAt: $now,
        );

        $this->repository->save($customer);

        return CustomerOutputDTO::fromDomain($customer);
    }
}
