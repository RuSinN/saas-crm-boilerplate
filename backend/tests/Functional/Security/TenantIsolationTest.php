<?php

declare(strict_types=1);

namespace App\Tests\Functional\Security;

use App\Tests\Functional\ApiTestCase;

/**
 * Tests that tenant isolation is enforced at the HTTP level.
 *
 * Scenario: two companies (A and B), each with their own admin user,
 * customer, and contact. Company A's admin must never be able to read,
 * modify, or delete resources that belong to company B.
 *
 * Covers:
 *   - GET  /api/users              → only returns own-company users
 *   - GET  /api/users/{id}         → 404 for foreign-company user
 *   - DELETE /api/users/{id}       → 404 for foreign-company user
 *   - GET  /api/customers/{id}     → 404 for foreign-company customer
 *   - DELETE /api/customers/{id}   → 404 for foreign-company customer
 */
final class TenantIsolationTest extends ApiTestCase
{
    // Company A
    private const COMPANY_A   = 'c3000000-0000-0000-0000-000000000001';
    private const ADMIN_A     = 'u3000000-0000-0000-0000-000000000001';
    private const CUSTOMER_A  = 'k3000000-0000-0000-0000-000000000001';

    // Company B
    private const COMPANY_B   = 'c3000000-0000-0000-0000-000000000002';
    private const ADMIN_B     = 'u3000000-0000-0000-0000-000000000002';
    private const CUSTOMER_B  = 'k3000000-0000-0000-0000-000000000002';

    private string $tokenA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCompany(self::COMPANY_A, 'Company A');
        $this->createCompany(self::COMPANY_B, 'Company B');

        $this->createUser(self::ADMIN_A, 'admin-a@example.com', 'pass', self::COMPANY_A, ['ROLE_ADMIN']);
        $this->createUser(self::ADMIN_B, 'admin-b@example.com', 'pass', self::COMPANY_B, ['ROLE_ADMIN']);

        $this->createCustomer(self::CUSTOMER_A, 'Customer A', 'customer-a@example.com', self::COMPANY_A);
        $this->createCustomer(self::CUSTOMER_B, 'Customer B', 'customer-b@example.com', self::COMPANY_B);

        $this->tokenA = $this->getToken('admin-a@example.com', 'pass');
    }

    public function test_list_users_returns_only_own_company(): void
    {
        $response = $this->jsonRequest('GET', '/api/users', $this->tokenA);

        $this->assertSame(200, $response->getStatusCode());
        $data = json_decode((string) $response->getContent(), true);

        $ids = array_column($data['users'], 'id');

        $this->assertContains(self::ADMIN_A, $ids, 'Own user must be in the list');
        $this->assertNotContains(self::ADMIN_B, $ids, 'Foreign company user must not appear');
    }

    public function test_get_foreign_user_returns_404(): void
    {
        $response = $this->jsonRequest('GET', '/api/users/' . self::ADMIN_B, $this->tokenA);

        $this->assertSame(404, $response->getStatusCode());
    }

    public function test_delete_foreign_user_returns_404(): void
    {
        $response = $this->jsonRequest('DELETE', '/api/users/' . self::ADMIN_B, $this->tokenA);

        $this->assertSame(404, $response->getStatusCode());
    }

    public function test_get_foreign_customer_returns_404(): void
    {
        $response = $this->jsonRequest('GET', '/api/customers/' . self::CUSTOMER_B, $this->tokenA);

        $this->assertSame(404, $response->getStatusCode());
    }

    public function test_delete_foreign_customer_returns_404(): void
    {
        $response = $this->jsonRequest('DELETE', '/api/customers/' . self::CUSTOMER_B, $this->tokenA);

        $this->assertSame(404, $response->getStatusCode());
    }
}
