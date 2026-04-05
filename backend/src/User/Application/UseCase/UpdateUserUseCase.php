<?php

declare(strict_types=1);

namespace App\User\Application\UseCase;

use App\User\Application\DTO\UpdateUserInputDTO;
use App\User\Application\DTO\UserOutputDTO;
use App\User\Domain\Exception\UserEmailAlreadyExistsException;
use App\User\Domain\Exception\UserNotFoundException;
use App\User\Domain\Repository\UserRepositoryInterface;

final class UpdateUserUseCase
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function execute(string $id, UpdateUserInputDTO $input, string $companyId): UserOutputDTO
    {
        $user = $this->userRepository->findById($id, $companyId);

        if (null === $user) {
            throw new UserNotFoundException($id);
        }

        if (null !== $input->email && $input->email !== $user->getEmail()) {
            $conflict = $this->userRepository->findByEmail($input->email);
            if (null !== $conflict) {
                throw new UserEmailAlreadyExistsException($input->email);
            }
            $user->changeEmail($input->email);
        }

        if (null !== $input->password) {
            $user->changePassword(password_hash($input->password, PASSWORD_BCRYPT));
        }

        if (null !== $input->roles) {
            $user->changeRoles($input->roles);
        }

        $this->userRepository->update($user);

        return UserOutputDTO::fromDomain($user);
    }
}
