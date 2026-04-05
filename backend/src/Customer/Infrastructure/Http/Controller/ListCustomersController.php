<?php

declare(strict_types=1);

namespace App\Customer\Infrastructure\Http\Controller;

use App\Customer\Application\DTO\ListCustomersInputDTO;
use App\Customer\Application\DTO\PaginatedCustomersOutputDTO;
use App\Customer\Application\UseCase\ListCustomersUseCase;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ListCustomersController extends AbstractController
{
    public function __construct(private readonly ListCustomersUseCase $useCase) {}

    #[Route('/api/customers', name: 'api_customers_list', methods: ['GET'])]
    #[OA\Get(
        path: '/api/customers',
        summary: 'List customers',
        description: 'Returns a paginated list of customers. Supports case-insensitive partial filtering by name, email, and phone.',
        security: [['bearerAuth' => []]],
        tags: ['Customers'],
        parameters: [
            new OA\Parameter(name: 'page',  in: 'query', required: false, description: 'Page number (default 1)',             schema: new OA\Schema(type: 'integer', default: 1,  minimum: 1)),
            new OA\Parameter(name: 'limit', in: 'query', required: false, description: 'Items per page (default 20, max 100)', schema: new OA\Schema(type: 'integer', default: 20, minimum: 1, maximum: 100)),
            new OA\Parameter(name: 'name',  in: 'query', required: false, description: 'Partial name filter (ILIKE)',          schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'email', in: 'query', required: false, description: 'Partial email filter (ILIKE)',         schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'phone', in: 'query', required: false, description: 'Partial phone filter (ILIKE)',         schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated customers', content: new OA\JsonContent(ref: new Model(type: PaginatedCustomersOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        $input = new ListCustomersInputDTO(
            page:  max(1, (int) $request->query->get('page', 1)),
            limit: min(100, max(1, (int) $request->query->get('limit', 20))),
            name:  $request->query->get('name') ?: null,
            email: $request->query->get('email') ?: null,
            phone: $request->query->get('phone') ?: null,
        );

        return $this->json($this->useCase->execute($input, $companyId));
    }
}
