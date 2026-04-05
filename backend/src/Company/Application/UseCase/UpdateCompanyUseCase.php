<?php

declare(strict_types=1);

namespace App\Company\Application\UseCase;

use App\Company\Application\DTO\CompanyOutputDTO;
use App\Company\Application\DTO\UpdateCompanyInputDTO;
use App\Company\Domain\Exception\CompanyNotFoundException;
use App\Company\Domain\Repository\CompanyRepositoryInterface;

final class UpdateCompanyUseCase
{
    public function __construct(private readonly CompanyRepositoryInterface $repository) {}

    public function execute(string $id, UpdateCompanyInputDTO $input): CompanyOutputDTO
    {
        $company = $this->repository->findById($id);

        if (null === $company) {
            throw new CompanyNotFoundException($id);
        }

        if (null !== $input->name) {
            $company->changeName($input->name);
        }

        $this->repository->update($company);

        return CompanyOutputDTO::fromDomain($company);
    }
}
