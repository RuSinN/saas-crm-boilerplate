<?php

declare(strict_types=1);

namespace App\Contact\Infrastructure\Http\Controller;

use App\Contact\Application\DTO\ContactOutputDTO;
use App\Contact\Application\DTO\UpdateContactInputDTO;
use App\Contact\Application\UseCase\UpdateContactUseCase;
use App\Contact\Domain\Exception\ContactNotFoundException;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateContactController extends AbstractController
{
    public function __construct(private readonly UpdateContactUseCase $useCase) {}

    #[Route('/api/contacts/{id}', name: 'api_contacts_update', methods: ['PUT'])]
    #[OA\Put(
        path: '/api/contacts/{id}',
        summary: 'Update a contact',
        description: 'Partially updates a contact. Only provided fields are changed.',
        security: [['bearerAuth' => []]],
        tags: ['Contacts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Contact UUID', schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'customerId', type: 'string', format: 'uuid',  nullable: true, example: 'b2c3d4e5-f6a7-8901-bcde-f12345678901'),
                    new OA\Property(property: 'name',       type: 'string',                  nullable: true, example: 'Homer J. Simpson'),
                    new OA\Property(property: 'email',      type: 'string', format: 'email', nullable: true, example: 'homer@powerplant.com'),
                    new OA\Property(property: 'phone',      type: 'string',                  nullable: true, example: '+1-555-0000'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Contact updated',          content: new OA\JsonContent(ref: new Model(type: ContactOutputDTO::class))),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden — requires ROLE_ADMIN'),
            new OA\Response(response: 404, description: 'Contact not found',        content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
            new OA\Response(response: 422, description: 'Target customer not found or belongs to a different company', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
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
            $output = $this->useCase->execute($id, new UpdateContactInputDTO(
                customerId: $data['customerId'] ?? null,
                name:       $data['name'] ?? null,
                email:      $data['email'] ?? null,
                phone:      $data['phone'] ?? null,
            ), $companyId);

            return $this->json($output);
        } catch (ContactNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        } catch (CustomerNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}
