<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Controller;

use App\User\Application\DTO\ListUsersInputDTO;
use App\User\Application\DTO\PaginatedUsersOutputDTO;
use App\User\Application\UseCase\ListUsersUseCase;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ListUsersController extends AbstractController
{
    public function __construct(private readonly ListUsersUseCase $useCase) {}

    #[Route('/api/users', name: 'api_users_list', methods: ['GET'])]
    #[OA\Get(
        path: '/api/users',
        summary: 'List users',
        description: 'Returns a paginated list of users. Supports filtering by email and role.',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [
            new OA\Parameter(name: 'page',  in: 'query', required: false, description: 'Page number (default 1)',            schema: new OA\Schema(type: 'integer', default: 1,  minimum: 1)),
            new OA\Parameter(name: 'limit', in: 'query', required: false, description: 'Items per page (default 20, max 100)', schema: new OA\Schema(type: 'integer', default: 20, minimum: 1, maximum: 100)),
            new OA\Parameter(name: 'email', in: 'query', required: false, description: 'Partial email filter',               schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'role',  in: 'query', required: false, description: 'Role substring filter (e.g. ROLE_ADMIN)', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Paginated users',
                content: new OA\JsonContent(ref: new Model(type: PaginatedUsersOutputDTO::class))
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        $input = new ListUsersInputDTO(
            page:  max(1, (int) $request->query->get('page', 1)),
            limit: min(100, max(1, (int) $request->query->get('limit', 20))),
            email: $request->query->get('email') ?: null,
            role:  $request->query->get('role') ?: null,
        );

        return $this->json($this->useCase->execute($input, $companyId));
    }
}
