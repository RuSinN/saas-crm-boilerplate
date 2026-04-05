<?php

declare(strict_types=1);

namespace App\Company\Infrastructure\Http\Controller;

use App\Company\Application\DTO\ListCompaniesInputDTO;
use App\Company\Application\DTO\PaginatedCompaniesOutputDTO;
use App\Company\Application\UseCase\ListCompaniesUseCase;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ListCompaniesController extends AbstractController
{
    public function __construct(private readonly ListCompaniesUseCase $useCase) {}

    #[Route('/api/companies', name: 'api_companies_list', methods: ['GET'])]
    #[OA\Get(
        path: '/api/companies',
        summary: 'List companies',
        description: 'Returns a paginated list of companies. Supports case-insensitive partial filtering by name.',
        security: [['bearerAuth' => []]],
        tags: ['Companies'],
        parameters: [
            new OA\Parameter(name: 'page',  in: 'query', required: false, description: 'Page number (default 1)',              schema: new OA\Schema(type: 'integer', default: 1,  minimum: 1)),
            new OA\Parameter(name: 'limit', in: 'query', required: false, description: 'Items per page (default 20, max 100)', schema: new OA\Schema(type: 'integer', default: 20, minimum: 1, maximum: 100)),
            new OA\Parameter(name: 'name',  in: 'query', required: false, description: 'Partial name filter (ILIKE)',          schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated companies', content: new OA\JsonContent(ref: new Model(type: PaginatedCompaniesOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        $input = new ListCompaniesInputDTO(
            page:  max(1, (int) $request->query->get('page', 1)),
            limit: min(100, max(1, (int) $request->query->get('limit', 20))),
            name:  $request->query->get('name') ?: null,
        );

        return $this->json($this->useCase->execute($input));
    }
}
