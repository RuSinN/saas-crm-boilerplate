<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Controller;

use App\User\Application\DTO\CreateUserInputDTO;
use App\User\Application\DTO\UserOutputDTO;
use App\User\Application\UseCase\CreateUserUseCase;
use App\User\Domain\Exception\UserEmailAlreadyExistsException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateUserController extends AbstractController
{
    public function __construct(private readonly CreateUserUseCase $useCase) {}

    #[Route('/api/users', name: 'api_users_create', methods: ['POST'])]
    #[OA\Post(
        path: '/api/users',
        summary: 'Create a user',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email',    type: 'string', format: 'email',    example: 'jane@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'strongpassword'),
                    new OA\Property(property: 'roles',    type: 'array',  items: new OA\Items(type: 'string'), example: ['ROLE_USER'], nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'User created',           content: new OA\JsonContent(ref: new Model(type: UserOutputDTO::class))),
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

        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        $data = json_decode($request->getContent(), true) ?? [];

        if (empty($data['email']) || empty($data['password'])) {
            return $this->json(
                ['error' => 'email and password are required.'],
                Response::HTTP_BAD_REQUEST,
            );
        }

        try {
            $output = $this->useCase->execute(new CreateUserInputDTO(
                email:     $data['email'],
                password:  $data['password'],
                companyId: $companyId,
                roles:     $data['roles'] ?? [],
            ));

            return $this->json($output, Response::HTTP_CREATED);
        } catch (UserEmailAlreadyExistsException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
    }
}
