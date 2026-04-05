<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase;

use App\Auth\Application\DTO\LoginInputDTO;
use App\Auth\Application\DTO\LoginOutputDTO;
use App\Auth\Application\Port\TokenGeneratorInterface;
use App\User\Domain\Repository\UserRepositoryInterface;

final class LoginUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly TokenGeneratorInterface $tokenGenerator,
    ) {}

    public function execute(LoginInputDTO $input): LoginOutputDTO
    {
        $user = $this->userRepository->findByEmail($input->email);

        // Use pure PHP password_verify — no Symfony dependency needed
        if (null === $user || !password_verify($input->password, $user->getHashedPassword())) {
            throw new \InvalidArgumentException('Invalid credentials.');
        }

        $token = $this->tokenGenerator->generate($user->getEmail(), $user->getRoles(), $user->getCompanyId());

        return new LoginOutputDTO($token);
    }
}
