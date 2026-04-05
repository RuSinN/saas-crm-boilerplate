<?php

declare(strict_types=1);

namespace App\User\Application\UseCase;

use App\User\Domain\Exception\UserNotFoundException;
use App\User\Domain\Repository\UserRepositoryInterface;

final class DeleteUserUseCase
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function execute(string $id, string $companyId): void
    {
        if (null === $this->userRepository->findById($id, $companyId)) {
            throw new UserNotFoundException($id);
        }

        $this->userRepository->delete($id);
    }
}
