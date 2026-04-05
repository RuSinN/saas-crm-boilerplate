<?php

declare(strict_types=1);

namespace App\User\Application\UseCase;

use App\User\Application\DTO\ListUsersInputDTO;
use App\User\Application\DTO\PaginatedUsersOutputDTO;
use App\User\Application\DTO\UserOutputDTO;
use App\User\Domain\Repository\UserRepositoryInterface;

final class ListUsersUseCase
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function execute(ListUsersInputDTO $input, string $companyId): PaginatedUsersOutputDTO
    {
        $filters = [];
        if (null !== $input->email) {
            $filters['email'] = $input->email;
        }
        if (null !== $input->role) {
            $filters['role'] = $input->role;
        }

        $users = $this->userRepository->findPaginated($input->page, $input->limit, $filters, $companyId);
        $total = $this->userRepository->countAll($filters, $companyId);

        return new PaginatedUsersOutputDTO(
            users: array_map(UserOutputDTO::fromDomain(...), $users),
            total: $total,
            page:  $input->page,
            limit: $input->limit,
            pages: $total > 0 ? (int) ceil($total / $input->limit) : 0,
        );
    }
}
