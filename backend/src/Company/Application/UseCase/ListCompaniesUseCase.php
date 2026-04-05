<?php

declare(strict_types=1);

namespace App\Company\Application\UseCase;

use App\Company\Application\DTO\CompanyOutputDTO;
use App\Company\Application\DTO\ListCompaniesInputDTO;
use App\Company\Application\DTO\PaginatedCompaniesOutputDTO;
use App\Company\Domain\Repository\CompanyRepositoryInterface;

final class ListCompaniesUseCase
{
    public function __construct(private readonly CompanyRepositoryInterface $repository) {}

    public function execute(ListCompaniesInputDTO $input): PaginatedCompaniesOutputDTO
    {
        $filters = array_filter([
            'name' => $input->name,
        ], fn(?string $v) => null !== $v && '' !== $v);

        $companies = $this->repository->findPaginated($input->page, $input->limit, $filters);
        $total     = $this->repository->countAll($filters);

        return new PaginatedCompaniesOutputDTO(
            companies: array_map(CompanyOutputDTO::fromDomain(...), $companies),
            total:     $total,
            page:      $input->page,
            limit:     $input->limit,
            pages:     $total > 0 ? (int) ceil($total / $input->limit) : 0,
        );
    }
}
