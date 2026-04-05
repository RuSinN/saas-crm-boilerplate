<?php

declare(strict_types=1);

namespace App\Company\Infrastructure\Http\Controller;

use App\Company\Application\DTO\CompanyOutputDTO;
use App\Company\Application\DTO\CreateCompanyInputDTO;
use App\Company\Application\UseCase\CreateCompanyUseCase;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateCompanyController extends AbstractController
{
    public function __construct(private readonly CreateCompanyUseCase $useCase) {}

    #[Route('/api/companies', name: 'api_companies_create', methods: ['POST'])]
    #[OA\Post(
        path: '/api/companies',
        summary: 'Create a company',
        description: 'Creates a new company. Name does not need to be unique.',
        security: [['bearerAuth' => []]],
        tags: ['Companies'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Globex Corporation'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Company created',        content: new OA\JsonContent(ref: new Model(type: CompanyOutputDTO::class))),
            new OA\Response(response: 400, description: 'Missing required fields', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if (empty($data['name'])) {
            return $this->json(
                ['error' => 'name is required.'],
                Response::HTTP_BAD_REQUEST,
            );
        }

        $output = $this->useCase->execute(new CreateCompanyInputDTO(
            name: $data['name'],
        ));

        return $this->json($output, Response::HTTP_CREATED);
    }
}
