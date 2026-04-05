<?php

declare(strict_types=1);

namespace App\Company\Infrastructure\Http\Controller;

use App\Company\Application\UseCase\DeleteCompanyUseCase;
use App\Company\Domain\Exception\CompanyNotFoundException;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteCompanyController extends AbstractController
{
    public function __construct(private readonly DeleteCompanyUseCase $useCase) {}

    #[Route('/api/companies/{id}', name: 'api_companies_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/api/companies/{id}',
        summary: 'Delete a company',
        security: [['bearerAuth' => []]],
        tags: ['Companies'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Company UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Company deleted'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Company not found', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        try {
            $this->useCase->execute($id);

            return $this->json(null, Response::HTTP_NO_CONTENT);
        } catch (CompanyNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
