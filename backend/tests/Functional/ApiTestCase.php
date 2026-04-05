<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Company\Infrastructure\Persistence\CompanyEntity;
use App\Customer\Infrastructure\Persistence\CustomerEntity;
use App\User\Infrastructure\Persistence\UserEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Base class for functional API tests.
 *
 * Each test gets a clean database: setUp truncates all application tables
 * and rebuilds whatever fixtures the test needs.
 *
 * Prerequisites (run once before the test suite):
 *   php bin/console doctrine:database:create --env=test --if-not-exists
 *   php bin/console doctrine:migrations:migrate --env=test --no-interaction
 */
abstract class ApiTestCase extends WebTestCase
{
    protected KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->clearDatabase();
    }

    // -------------------------------------------------------------------------
    // Database helpers
    // -------------------------------------------------------------------------

    private function clearDatabase(): void
    {
        $conn = $this->em()->getConnection();
        // CASCADE handles FK dependencies (contacts → customers/users → companies).
        $conn->executeStatement('TRUNCATE contacts, customers, users, companies CASCADE');
    }

    protected function em(): EntityManagerInterface
    {
        /** @var EntityManagerInterface */
        return static::getContainer()->get(EntityManagerInterface::class);
    }

    protected function createCompany(string $id, string $name = 'Test Company'): void
    {
        $now    = new \DateTimeImmutable();
        $entity = new CompanyEntity($id, $name, $now, $now);
        $em     = $this->em();
        $em->persist($entity);
        $em->flush();
        $em->clear();
    }

    protected function createUser(
        string $id,
        string $email,
        string $password,
        string $companyId,
        array  $roles = ['ROLE_USER'],
    ): void {
        $em         = $this->em();
        // Bcrypt cost 4 matches the test security config (algorithm: auto, cost: 4)
        // and is verifiable by LoginUseCase via password_verify().
        $hashed     = password_hash($password, PASSWORD_BCRYPT, ['cost' => 4]);
        $userEntity = new UserEntity($id, $email, $hashed, $companyId, $roles);

        $em->persist($userEntity);
        $em->flush();
        $em->clear();
    }

    protected function createCustomer(
        string $id,
        string $name,
        string $email,
        string $companyId,
    ): void {
        $now    = new \DateTimeImmutable();
        $entity = new CustomerEntity($id, $name, $email, null, $companyId, $now, $now);
        $em     = $this->em();
        $em->persist($entity);
        $em->flush();
        $em->clear();
    }

    // -------------------------------------------------------------------------
    // HTTP helpers
    // -------------------------------------------------------------------------

    /**
     * Calls POST /api/login and returns the JWT token for the given user.
     */
    protected function getToken(string $email, string $password): string
    {
        $this->client->request(
            'POST', '/api/login', [], [],
            ['CONTENT_TYPE' => 'application/json'],
            (string) json_encode(['email' => $email, 'password' => $password]),
        );

        $data = json_decode((string) $this->client->getResponse()->getContent(), true);

        return (string) ($data['token'] ?? '');
    }

    /**
     * Makes a JSON API request, optionally with a Bearer token.
     */
    protected function jsonRequest(
        string  $method,
        string  $uri,
        ?string $token = null,
        array   $body  = [],
    ): Response {
        $headers = ['CONTENT_TYPE' => 'application/json'];

        if ($token !== null) {
            $headers['HTTP_AUTHORIZATION'] = 'Bearer ' . $token;
        }

        $this->client->request(
            $method, $uri, [], [], $headers,
            $body !== [] ? (string) json_encode($body) : null,
        );

        return $this->client->getResponse();
    }
}
