<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Http\Controller;

use App\User\Application\DTO\UserOutputDTO;
use App\User\Application\UseCase\GetUserUseCase;
use App\User\Domain\Exception\UserNotFoundException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GetUserController extends AbstractController
{
    public function __construct(private readonly GetUserUseCase $useCase) {}

    #[Route('/api/users/{id}', name: 'api_users_get', methods: ['GET'])]
    #[OA\Get(
        path: '/api/users/{id}',
        summary: 'Get a user by ID',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'User UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User found',
                content: new OA\JsonContent(ref: new Model(type: UserOutputDTO::class))
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(
                response: 404,
                description: 'User not found',
                content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])
            ),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        try {
            return $this->json($this->useCase->execute($id, $companyId));
        } catch (UserNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
