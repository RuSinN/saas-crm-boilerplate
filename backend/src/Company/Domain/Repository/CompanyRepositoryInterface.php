<?php

declare(strict_types=1);

namespace App\Company\Domain\Repository;

use App\Company\Domain\Model\Company;

interface CompanyRepositoryInterface
{
    public function findById(string $id): ?Company;

    /** @return Company[] */
    public function findPaginated(int $page, int $limit, array $filters): array;

    public function countAll(array $filters): int;

    public function save(Company $company): void;

    public function update(Company $company): void;

    public function delete(string $id): void;
}
