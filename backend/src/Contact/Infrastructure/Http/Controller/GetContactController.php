<?php

declare(strict_types=1);

namespace App\Contact\Infrastructure\Http\Controller;

use App\Contact\Application\DTO\ContactOutputDTO;
use App\Contact\Application\UseCase\GetContactUseCase;
use App\Contact\Domain\Exception\ContactNotFoundException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GetContactController extends AbstractController
{
    public function __construct(private readonly GetContactUseCase $useCase) {}

    #[Route('/api/contacts/{id}', name: 'api_contacts_get', methods: ['GET'])]
    #[OA\Get(
        path: '/api/contacts/{id}',
        summary: 'Get a contact by ID',
        security: [['bearerAuth' => []]],
        tags: ['Contacts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Contact UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Contact found',    content: new OA\JsonContent(ref: new Model(type: ContactOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Contact not found', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        try {
            return $this->json($this->useCase->execute($id, $companyId));
        } catch (ContactNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
