<?php

declare(strict_types=1);

namespace App\Contact\Application\UseCase;

use App\Contact\Domain\Exception\ContactNotFoundException;
use App\Contact\Domain\Repository\ContactRepositoryInterface;

final class DeleteContactUseCase
{
    public function __construct(private readonly ContactRepositoryInterface $contactRepository) {}

    public function execute(string $id, string $companyId): void
    {
        if (null === $this->contactRepository->findById($id, $companyId)) {
            throw new ContactNotFoundException($id);
        }

        $this->contactRepository->delete($id);
    }
}
