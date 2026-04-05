<?php

declare(strict_types=1);

namespace App\Customer\Infrastructure\Http\Controller;

use App\Customer\Application\DTO\CreateCustomerInputDTO;
use App\Customer\Application\DTO\CustomerOutputDTO;
use App\Customer\Application\UseCase\CreateCustomerUseCase;
use App\Customer\Domain\Exception\CustomerEmailAlreadyExistsException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateCustomerController extends AbstractController
{
    public function __construct(private readonly CreateCustomerUseCase $useCase) {}

    #[Route('/api/customers', name: 'api_customers_create', methods: ['POST'])]
    #[OA\Post(
        path: '/api/customers',
        summary: 'Create a customer',
        security: [['bearerAuth' => []]],
        tags: ['Customers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email'],
                properties: [
                    new OA\Property(property: 'name',  type: 'string', example: 'Acme Corp'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'contact@acme.com'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true,  example: '+1-555-0100'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Customer created',        content: new OA\JsonContent(ref: new Model(type: CustomerOutputDTO::class))),
            new OA\Response(response: 400, description: 'Missing required fields', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden — requires ROLE_ADMIN'),
            new OA\Response(response: 409, description: 'Email already exists',   content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->json(['error' => 'Access denied.'], Response::HTTP_FORBIDDEN);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        if (empty($data['name']) || empty($data['email'])) {
            return $this->json(
                ['error' => 'name and email are required.'],
                Response::HTTP_BAD_REQUEST,
            );
        }

        try {
            $output = $this->useCase->execute(new CreateCustomerInputDTO(
                name:  $data['name'],
                email: $data['email'],
                phone: $data['phone'] ?? null,
            ), $companyId);

            return $this->json($output, Response::HTTP_CREATED);
        } catch (CustomerEmailAlreadyExistsException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
    }
}
