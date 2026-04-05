<?php

declare(strict_types=1);

namespace App\Contact\Domain\Repository;

use App\Contact\Domain\Model\Contact;

interface ContactRepositoryInterface
{
    public function findById(string $id, string $companyId): ?Contact;

    /** @return Contact[] */
    public function findPaginated(int $page, int $limit, array $filters, string $companyId): array;

    public function countAll(array $filters, string $companyId): int;

    public function save(Contact $contact): void;

    public function update(Contact $contact): void;

    public function delete(string $id): void;
}
