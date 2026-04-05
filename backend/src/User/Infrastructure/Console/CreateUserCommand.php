<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Console;

use App\Company\Domain\Repository\CompanyRepositoryInterface;
use App\User\Application\DTO\CreateUserInputDTO;
use App\User\Application\UseCase\CreateUserUseCase;
use App\User\Domain\Exception\UserEmailAlreadyExistsException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:user:create',
    description: 'Create a user (dev/seeding use). Not for production user management.',
)]
final class CreateUserCommand extends Command
{
    public function __construct(
        private readonly CreateUserUseCase          $createUserUseCase,
        private readonly CompanyRepositoryInterface $companyRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email',      InputArgument::REQUIRED, 'User email address')
            ->addArgument('password',   InputArgument::REQUIRED, 'Plain-text password (will be hashed)')
            ->addArgument('company-id', InputArgument::REQUIRED, 'UUID of the company this user belongs to');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email     = $input->getArgument('email');
        $password  = $input->getArgument('password');
        $companyId = $input->getArgument('company-id');

        // UI-level guards — keep here so the use case stays free of CLI concerns.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error(sprintf('"%s" is not a valid email address.', $email));
            return Command::FAILURE;
        }

        if (strlen($password) < 6) {
            $io->error('Password must be at least 6 characters.');
            return Command::FAILURE;
        }

        if (null === $this->companyRepository->findById($companyId)) {
            $io->error(sprintf('Company "%s" does not exist.', $companyId));
            return Command::FAILURE;
        }

        try {
            $this->createUserUseCase->execute(new CreateUserInputDTO($email, $password, $companyId));
            $io->success(sprintf('User "%s" created successfully.', $email));
            return Command::SUCCESS;
        } catch (UserEmailAlreadyExistsException $e) {
            $io->error($e->getMessage());
            return Command::FAILURE;
        }
    }
}
