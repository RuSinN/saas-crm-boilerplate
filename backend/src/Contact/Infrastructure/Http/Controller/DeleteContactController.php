<?php

declare(strict_types=1);

namespace App\Contact\Infrastructure\Http\Controller;

use App\Contact\Application\UseCase\DeleteContactUseCase;
use App\Contact\Domain\Exception\ContactNotFoundException;
use App\User\Infrastructure\Persistence\UserEntity;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteContactController extends AbstractController
{
    public function __construct(private readonly DeleteContactUseCase $useCase) {}

    #[Route('/api/contacts/{id}', name: 'api_contacts_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/api/contacts/{id}',
        summary: 'Delete a contact',
        security: [['bearerAuth' => []]],
        tags: ['Contacts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Contact UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Contact deleted'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden — requires ROLE_ADMIN'),
            new OA\Response(response: 404, description: 'Contact not found', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        if (!$this->isGranted('ROLE_ADMIN')) {
            return $this->json(['error' => 'Access denied.'], Response::HTTP_FORBIDDEN);
        }

        /** @var UserEntity $authUser */
        $authUser  = $this->getUser();
        $companyId = $authUser->getCompanyId();

        try {
            $this->useCase->execute($id, $companyId);

            return $this->json(null, Response::HTTP_NO_CONTENT);
        } catch (ContactNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
