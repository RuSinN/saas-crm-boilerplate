<?php

declare(strict_types=1);

namespace App\User\Domain\Repository;

use App\User\Domain\Model\User;

interface UserRepositoryInterface
{
    public function findById(string $id, string $companyId): ?User;

    public function findByEmail(string $email): ?User;

    /** @return User[] */
    public function findPaginated(int $page, int $limit, array $filters, string $companyId): array;

    public function countAll(array $filters, string $companyId): int;

    public function save(User $user): void;

    public function update(User $user): void;

    public function delete(string $id): void;
}
