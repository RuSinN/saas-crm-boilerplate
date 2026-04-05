<?php

declare(strict_types=1);

namespace App\Contact\Infrastructure\Http\Controller;

use App\Contact\Application\DTO\ListContactsInputDTO;
use App\Contact\Application\DTO\PaginatedContactsOutputDTO;
use App\Contact\Application\UseCase\ListContactsUseCase;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ListContactsController extends AbstractController
{
    public function __construct(private readonly ListContactsUseCase $useCase) {}

    #[Route('/api/contacts', name: 'api_contacts_list', methods: ['GET'])]
    #[OA\Get(
        path: '/api/contacts',
        summary: 'List contacts',
        description: 'Returns a paginated list of contacts. Supports filtering by customerId (exact) and partial matching for name, email, and phone.',
        security: [['bearerAuth' => []]],
        tags: ['Contacts'],
        parameters: [
            new OA\Parameter(name: 'page',       in: 'query', required: false, description: 'Page number (default 1)',             schema: new OA\Schema(type: 'integer', default: 1,  minimum: 1)),
            new OA\Parameter(name: 'limit',      in: 'query', required: false, description: 'Items per page (default 20, max 100)', schema: new OA\Schema(type: 'integer', default: 20, minimum: 1, maximum: 100)),
            new OA\Parameter(name: 'customerId', in: 'query', required: false, description: 'Exact customer UUID filter',           schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'name',       in: 'query', required: false, description: 'Partial name filter (ILIKE)',          schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'email',      in: 'query', required: false, description: 'Partial email filter (ILIKE)',         schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'phone',      in: 'query', required: false, description: 'Partial phone filter (ILIKE)',         schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated contacts', content: new OA\JsonContent(ref: new Model(type: PaginatedContactsOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        $input = new ListContactsInputDTO(
            page:       max(1, (int) $request->query->get('page', 1)),
            limit:      min(100, max(1, (int) $request->query->get('limit', 20))),
            customerId: $request->query->get('customerId') ?: null,
            name:       $request->query->get('name') ?: null,
            email:      $request->query->get('email') ?: null,
            phone:      $request->query->get('phone') ?: null,
        );

        return $this->json($this->useCase->execute($input, $companyId));
    }
}
