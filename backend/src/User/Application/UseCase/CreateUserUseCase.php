<?php

declare(strict_types=1);

namespace App\User\Application\UseCase;

use App\Shared\Infrastructure\UuidGenerator;
use App\User\Application\DTO\CreateUserInputDTO;
use App\User\Application\DTO\UserOutputDTO;
use App\User\Domain\Exception\UserEmailAlreadyExistsException;
use App\User\Domain\Model\User;
use App\User\Domain\Repository\UserRepositoryInterface;

final class CreateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(CreateUserInputDTO $input): UserOutputDTO
    {
        if (null !== $this->userRepository->findByEmail($input->email)) {
            throw new UserEmailAlreadyExistsException($input->email);
        }

        $user = new User(
            id:             UuidGenerator::generate(),
            email:          $input->email,
            hashedPassword: password_hash($input->password, PASSWORD_BCRYPT),
            companyId:      $input->companyId,
            roles:          $input->roles ?: ['ROLE_USER'],
        );

        $this->userRepository->save($user);

        return UserOutputDTO::fromDomain($user);
    }
}
