<?php

declare(strict_types=1);

namespace App\User\Application\UseCase;

use App\User\Application\DTO\UserOutputDTO;
use App\User\Domain\Exception\UserNotFoundException;
use App\User\Domain\Repository\UserRepositoryInterface;

final class GetUserUseCase
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function execute(string $id, string $companyId): UserOutputDTO
    {
        $user = $this->userRepository->findById($id, $companyId);

        if (null === $user) {
            throw new UserNotFoundException($id);
        }

        return UserOutputDTO::fromDomain($user);
    }
}
