<?php

declare(strict_types=1);

namespace App\Customer\Domain\Repository;

use App\Customer\Domain\Model\Customer;

interface CustomerRepositoryInterface
{
    public function findById(string $id, string $companyId): ?Customer;

    /**
     * Alias kept for cross-module use by Contact use cases. Delegates to findById.
     */
    public function findByIdAndCompanyId(string $id, string $companyId): ?Customer;

    public function findByEmail(string $email): ?Customer;

    /** @return Customer[] */
    public function findPaginated(int $page, int $limit, array $filters, string $companyId): array;

    public function countAll(array $filters, string $companyId): int;

    public function save(Customer $customer): void;

    public function update(Customer $customer): void;

    public function delete(string $id): void;
}
