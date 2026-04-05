<?php

declare(strict_types=1);

namespace App\Company\Infrastructure\Http\Controller;

use App\Company\Application\DTO\CompanyOutputDTO;
use App\Company\Application\UseCase\GetCompanyUseCase;
use App\Company\Domain\Exception\CompanyNotFoundException;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GetCompanyController extends AbstractController
{
    public function __construct(private readonly GetCompanyUseCase $useCase) {}

    #[Route('/api/companies/{id}', name: 'api_companies_get', methods: ['GET'])]
    #[OA\Get(
        path: '/api/companies/{id}',
        summary: 'Get a company by ID',
        security: [['bearerAuth' => []]],
        tags: ['Companies'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Company UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Company found',    content: new OA\JsonContent(ref: new Model(type: CompanyOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Company not found', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        try {
            return $this->json($this->useCase->execute($id));
        } catch (CompanyNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
