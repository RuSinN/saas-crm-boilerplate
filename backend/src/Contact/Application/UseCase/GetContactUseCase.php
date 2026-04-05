<?php

declare(strict_types=1);

namespace App\Contact\Application\UseCase;

use App\Contact\Application\DTO\ContactOutputDTO;
use App\Contact\Domain\Exception\ContactNotFoundException;
use App\Contact\Domain\Repository\ContactRepositoryInterface;

final class GetContactUseCase
{
    public function __construct(private readonly ContactRepositoryInterface $contactRepository) {}

    public function execute(string $id, string $companyId): ContactOutputDTO
    {
        $contact = $this->contactRepository->findById($id, $companyId);

        if (null === $contact) {
            throw new ContactNotFoundException($id);
        }

        return ContactOutputDTO::fromDomain($contact);
    }
}
