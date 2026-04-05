<?php

declare(strict_types=1);

namespace App\Company\Infrastructure\Http\Controller;

use App\Company\Application\DTO\CompanyOutputDTO;
use App\Company\Application\DTO\UpdateCompanyInputDTO;
use App\Company\Application\UseCase\UpdateCompanyUseCase;
use App\Company\Domain\Exception\CompanyNotFoundException;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateCompanyController extends AbstractController
{
    public function __construct(private readonly UpdateCompanyUseCase $useCase) {}

    #[Route('/api/companies/{id}', name: 'api_companies_update', methods: ['PUT'])]
    #[OA\Put(
        path: '/api/companies/{id}',
        summary: 'Update a company',
        description: 'Partially updates a company. Only provided fields are changed.',
        security: [['bearerAuth' => []]],
        tags: ['Companies'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Company UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Globex Corporation'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Company updated',   content: new OA\JsonContent(ref: new Model(type: CompanyOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Company not found', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(Request $request, string $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $output = $this->useCase->execute($id, new UpdateCompanyInputDTO(
                name: $data['name'] ?? null,
            ));

            return $this->json($output);
        } catch (CompanyNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
