<?php

declare(strict_types=1);

namespace App\Customer\Infrastructure\Http\Controller;

use App\Customer\Application\DTO\CustomerOutputDTO;
use App\Customer\Application\UseCase\GetCustomerUseCase;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GetCustomerController extends AbstractController
{
    public function __construct(private readonly GetCustomerUseCase $useCase) {}

    #[Route('/api/customers/{id}', name: 'api_customers_get', methods: ['GET'])]
    #[OA\Get(
        path: '/api/customers/{id}',
        summary: 'Get a customer by ID',
        security: [['bearerAuth' => []]],
        tags: ['Customers'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Customer UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer found',    content: new OA\JsonContent(ref: new Model(type: CustomerOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Customer not found', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        try {
            return $this->json($this->useCase->execute($id, $companyId));
        } catch (CustomerNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
