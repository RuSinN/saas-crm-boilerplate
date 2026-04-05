<?php

declare(strict_types=1);

namespace App\Company\Application\UseCase;

use App\Company\Application\DTO\CompanyOutputDTO;
use App\Company\Domain\Exception\CompanyNotFoundException;
use App\Company\Domain\Repository\CompanyRepositoryInterface;

final class GetCompanyUseCase
{
    public function __construct(private readonly CompanyRepositoryInterface $repository) {}

    public function execute(string $id): CompanyOutputDTO
    {
        $company = $this->repository->findById($id);

        if (null === $company) {
            throw new CompanyNotFoundException($id);
        }

        return CompanyOutputDTO::fromDomain($company);
    }
}
