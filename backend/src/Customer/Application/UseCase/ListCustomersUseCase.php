<?php

declare(strict_types=1);

namespace App\Customer\Application\UseCase;

use App\Customer\Application\DTO\CustomerOutputDTO;
use App\Customer\Application\DTO\ListCustomersInputDTO;
use App\Customer\Application\DTO\PaginatedCustomersOutputDTO;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;

final class ListCustomersUseCase
{
    public function __construct(private readonly CustomerRepositoryInterface $repository) {}

    public function execute(ListCustomersInputDTO $input, string $companyId): PaginatedCustomersOutputDTO
    {
        $filters = array_filter([
            'name'  => $input->name,
            'email' => $input->email,
            'phone' => $input->phone,
        ], fn(?string $v) => null !== $v && '' !== $v);

        $customers = $this->repository->findPaginated($input->page, $input->limit, $filters, $companyId);
        $total     = $this->repository->countAll($filters, $companyId);

        return new PaginatedCustomersOutputDTO(
            customers: array_map(CustomerOutputDTO::fromDomain(...), $customers),
            total:     $total,
            page:      $input->page,
            limit:     $input->limit,
            pages:     $total > 0 ? (int) ceil($total / $input->limit) : 0,
        );
    }
}
