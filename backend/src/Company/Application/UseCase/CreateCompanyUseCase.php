<?php

declare(strict_types=1);

namespace App\Company\Application\UseCase;

use App\Company\Application\DTO\CompanyOutputDTO;
use App\Company\Application\DTO\CreateCompanyInputDTO;
use App\Company\Domain\Model\Company;
use App\Company\Domain\Repository\CompanyRepositoryInterface;
use App\Shared\Infrastructure\UuidGenerator;

final class CreateCompanyUseCase
{
    public function __construct(private readonly CompanyRepositoryInterface $repository) {}

    public function execute(CreateCompanyInputDTO $input): CompanyOutputDTO
    {
        $now     = new \DateTimeImmutable();
        $company = new Company(
            id:        UuidGenerator::generate(),
            name:      $input->name,
            createdAt: $now,
            updatedAt: $now,
        );

        $this->repository->save($company);

        return CompanyOutputDTO::fromDomain($company);
    }
}
