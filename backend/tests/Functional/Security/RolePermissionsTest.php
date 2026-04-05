<?php

declare(strict_types=1);

namespace App\Tests\Functional\Security;

use App\Tests\Functional\ApiTestCase;

/**
 * Tests role-based access control on write endpoints.
 *
 * Covers:
 *   - ROLE_ADMIN can create a user    → 201
 *   - ROLE_USER  cannot create a user → 403
 *   - ROLE_USER  cannot update a user → 403
 *   - ROLE_USER  cannot delete a user → 403
 */
final class RolePermissionsTest extends ApiTestCase
{
    private const COMPANY_ID  = 'c2000000-0000-0000-0000-000000000001';
    private const ADMIN_ID    = 'u2000000-0000-0000-0000-000000000001';
    private const READONLY_ID = 'u2000000-0000-0000-0000-000000000002';
    private const TARGET_ID   = 'u2000000-0000-0000-0000-000000000003';

    private string $adminToken;
    private string $userToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCompany(self::COMPANY_ID);
        $this->createUser(self::ADMIN_ID,    'admin@example.com',    'pass', self::COMPANY_ID, ['ROLE_ADMIN']);
        $this->createUser(self::READONLY_ID, 'readonly@example.com', 'pass', self::COMPANY_ID, ['ROLE_USER']);
        $this->createUser(self::TARGET_ID,   'target@example.com',   'pass', self::COMPANY_ID, ['ROLE_USER']);

        $this->adminToken = $this->getToken('admin@example.com', 'pass');
        $this->userToken  = $this->getToken('readonly@example.com', 'pass');
    }

    public function test_admin_can_create_user(): void
    {
        $response = $this->jsonRequest('POST', '/api/users', $this->adminToken, [
            'email'    => 'new@example.com',
            'password' => 'password123',
            'roles'    => ['ROLE_USER'],
        ]);

        $this->assertSame(201, $response->getStatusCode());
    }

    public function test_role_user_cannot_create_user(): void
    {
        $response = $this->jsonRequest('POST', '/api/users', $this->userToken, [
            'email'    => 'blocked@example.com',
            'password' => 'password123',
        ]);

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_role_user_cannot_update_user(): void
    {
        $response = $this->jsonRequest(
            'PUT',
            '/api/users/' . self::TARGET_ID,
            $this->userToken,
            ['email' => 'changed@example.com'],
        );

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_role_user_cannot_delete_user(): void
    {
        $response = $this->jsonRequest(
            'DELETE',
            '/api/users/' . self::TARGET_ID,
            $this->userToken,
        );

        $this->assertSame(403, $response->getStatusCode());
    }
}
