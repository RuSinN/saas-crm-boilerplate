<?php

declare(strict_types=1);

namespace App\Contact\Application\UseCase;

use App\Contact\Application\DTO\ContactOutputDTO;
use App\Contact\Application\DTO\ListContactsInputDTO;
use App\Contact\Application\DTO\PaginatedContactsOutputDTO;
use App\Contact\Domain\Repository\ContactRepositoryInterface;

final class ListContactsUseCase
{
    public function __construct(private readonly ContactRepositoryInterface $contactRepository) {}

    public function execute(ListContactsInputDTO $input, string $companyId): PaginatedContactsOutputDTO
    {
        $filters = array_filter([
            'customer_id' => $input->customerId,
            'name'        => $input->name,
            'email'       => $input->email,
            'phone'       => $input->phone,
        ], fn(?string $v) => null !== $v && '' !== $v);

        $contacts = $this->contactRepository->findPaginated($input->page, $input->limit, $filters, $companyId);
        $total    = $this->contactRepository->countAll($filters, $companyId);

        return new PaginatedContactsOutputDTO(
            contacts: array_map(ContactOutputDTO::fromDomain(...), $contacts),
            total:    $total,
            page:     $input->page,
            limit:    $input->limit,
            pages:    $total > 0 ? (int) ceil($total / $input->limit) : 0,
        );
    }
}
