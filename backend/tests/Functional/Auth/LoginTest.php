<?php

declare(strict_types=1);

namespace App\Tests\Functional\Auth;

use App\Tests\Functional\ApiTestCase;

/**
 * Tests the JWT login endpoint.
 *
 * Covers:
 *   - valid credentials   → 200 + token
 *   - wrong password      → 401
 *   - missing credentials → 400
 *   - protected route without token → 401
 */
final class LoginTest extends ApiTestCase
{
    private const COMPANY_ID = 'c1000000-0000-0000-0000-000000000001';
    private const USER_ID    = 'u1000000-0000-0000-0000-000000000001';
    private const EMAIL      = 'login-test@example.com';
    private const PASSWORD   = 'secret123';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCompany(self::COMPANY_ID);
        $this->createUser(self::USER_ID, self::EMAIL, self::PASSWORD, self::COMPANY_ID);
    }

    public function test_valid_credentials_return_token(): void
    {
        $response = $this->jsonRequest('POST', '/api/login', body: [
            'email'    => self::EMAIL,
            'password' => self::PASSWORD,
        ]);

        $this->assertSame(200, $response->getStatusCode());
        $data = json_decode((string) $response->getContent(), true);
        $this->assertArrayHasKey('token', $data);
        $this->assertNotEmpty($data['token']);
    }

    public function test_wrong_password_returns_401(): void
    {
        $response = $this->jsonRequest('POST', '/api/login', body: [
            'email'    => self::EMAIL,
            'password' => 'wrongpassword',
        ]);

        $this->assertSame(401, $response->getStatusCode());
    }

    public function test_missing_credentials_returns_400(): void
    {
        $response = $this->jsonRequest('POST', '/api/login', body: []);

        $this->assertSame(400, $response->getStatusCode());
    }

    public function test_protected_route_without_token_returns_401(): void
    {
        $response = $this->jsonRequest('GET', '/api/users');

        $this->assertSame(401, $response->getStatusCode());
    }
}
