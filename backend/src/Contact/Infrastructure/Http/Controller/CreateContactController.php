<?php

declare(strict_types=1);

namespace App\Contact\Infrastructure\Http\Controller;

use App\Contact\Application\DTO\ContactOutputDTO;
use App\Contact\Application\DTO\CreateContactInputDTO;
use App\Contact\Application\UseCase\CreateContactUseCase;
use App\Customer\Domain\Exception\CustomerNotFoundException;
use App\User\Infrastructure\Persistence\UserEntity;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateContactController extends AbstractController
{
    public function __construct(private readonly CreateContactUseCase $useCase) {}

    #[Route('/api/contacts', name: 'api_contacts_create', methods: ['POST'])]
    #[OA\Post(
        path: '/api/contacts',
        summary: 'Create a contact',
        description: 'Creates a contact linked to an existing customer. The customer must exist and belong to the same company as the authenticated user. The contact\'s companyId is set automatically from the JWT.',
        security: [['bearerAuth' => []]],
        tags: ['Contacts'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['customerId', 'name'],
                properties: [
                    new OA\Property(property: 'customerId', type: 'string', format: 'uuid',  example: 'b2c3d4e5-f6a7-8901-bcde-f12345678901'),
                    new OA\Property(property: 'name',       type: 'string',                  example: 'Homer Simpson'),
                    new OA\Property(property: 'email',      type: 'string', format: 'email', nullable: true, example: 'homer@globex.com'),
                    new OA\Property(property: 'phone',      type: 'string',                  nullable: true, example: '+1-555-7777'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Contact created',               content: new OA\JsonContent(ref: new Model(type: ContactOutputDTO::class))),
            new OA\Response(response: 400, description: 'Missing required fields',       content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden — requires ROLE_ADMIN'),
            new OA\Response(response: 422, description: 'Customer does not exist or belongs to a different company', content: new OA\JsonContent(properties: [new OA\Property(property: 'error', type: 'string')])),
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

        if (empty($data['customerId']) || empty($data['name'])) {
            return $this->json(
                ['error' => 'customerId and name are required.'],
                Response::HTTP_BAD_REQUEST,
            );
        }

        try {
            $output = $this->useCase->execute(new CreateContactInputDTO(
                customerId: $data['customerId'],
                name:       $data['name'],
                email:      $data['email'] ?? null,
                phone:      $data['phone'] ?? null,
            ), $companyId);

            return $this->json($output, Response::HTTP_CREATED);
        } catch (CustomerNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}
