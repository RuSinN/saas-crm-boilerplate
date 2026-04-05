<?php

declare(strict_types=1);

namespace App\Company\Application\UseCase;

use App\Company\Domain\Exception\CompanyNotFoundException;
use App\Company\Domain\Repository\CompanyRepositoryInterface;

final class DeleteCompanyUseCase
{
    public function __construct(private readonly CompanyRepositoryInterface $repository) {}

    public function execute(string $id): void
    {
        if (null === $this->repository->findById($id)) {
            throw new CompanyNotFoundException($id);
        }

        $this->repository->delete($id);
    }
}
