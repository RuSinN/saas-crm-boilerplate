<?php

declare(strict_types=1);

namespace App\Customer\Infrastructure\Http\Controller;

use App\Customer\Application\DTO\CustomerOutputDTO;
use App\Customer\Application\DTO\UpdateCustomerInputDTO;
use App\Customer\Application\UseCase\UpdateCustomerUseCase;
use App\Customer\Domain\Exception\CustomerEmailAlreadyExistsException;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateCustomerController extends AbstractController
{
    public function __construct(private readonly UpdateCustomerUseCase $useCase) {}

    #[Route('/api/customers/{id}', name: 'api_customers_update', methods: ['PUT'])]
    #[OA\Put(
        path: '/api/customers/{id}',
        summary: 'Update a customer',
        description: 'Partially updates a customer. Only provided fields are changed. Null fields are not sent.',
        security: [['bearerAuth' => []]],
        tags: ['Customers'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Customer UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name',  type: 'string', nullable: true, example: 'Acme Corporation'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'new@acme.com'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '+1-555-9999'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Customer updated',        content: new OA\JsonContent(ref: new Model(type: CustomerOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden — requires ROLE_ADMIN'),
            new OA\Response(response: 404, description: 'Customer not found',      content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
            new OA\Response(response: 409, description: 'Email already exists',   content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(Request $request, string $id): JsonResponse
    {
        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->json(['error' => 'Access denied.'], Response::HTTP_FORBIDDEN);
        }

        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $output = $this->useCase->execute($id, new UpdateCustomerInputDTO(
                name:  $data['name'] ?? null,
                email: $data['email'] ?? null,
                phone: $data['phone'] ?? null,
            ), $companyId);

            return $this->json($output);
        } catch (CustomerNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        } catch (CustomerEmailAlreadyExistsException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
    }
}
