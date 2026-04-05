<?php

declare(strict_types=1);

namespace App\Tests\Functional\Contact;

use App\Tests\Functional\ApiTestCase;

/**
 * Tests that a contact cannot be linked to a customer belonging to a different company.
 *
 * Covers:
 *   - POST /api/contacts with a customerId from another company → 422
 *   - POST /api/contacts with a valid (same-company) customerId → 201
 */
final class ContactCustomerConsistencyTest extends ApiTestCase
{
    // Company A — authenticated user
    private const COMPANY_A  = 'c4000000-0000-0000-0000-000000000001';
    private const ADMIN_A    = 'u4000000-0000-0000-0000-000000000001';
    private const CUSTOMER_A = 'k4000000-0000-0000-0000-000000000001';

    // Company B — foreign customer
    private const COMPANY_B  = 'c4000000-0000-0000-0000-000000000002';
    private const CUSTOMER_B = 'k4000000-0000-0000-0000-000000000002';

    private string $tokenA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCompany(self::COMPANY_A, 'Company A');
        $this->createCompany(self::COMPANY_B, 'Company B');

        $this->createUser(self::ADMIN_A, 'admin-a@example.com', 'pass', self::COMPANY_A, ['ROLE_ADMIN']);

        $this->createCustomer(self::CUSTOMER_A, 'Customer A', 'cust-a@example.com', self::COMPANY_A);
        $this->createCustomer(self::CUSTOMER_B, 'Customer B', 'cust-b@example.com', self::COMPANY_B);

        $this->tokenA = $this->getToken('admin-a@example.com', 'pass');
    }

    public function test_contact_linked_to_foreign_customer_is_rejected(): void
    {
        $response = $this->jsonRequest('POST', '/api/contacts', $this->tokenA, [
            'customerId' => self::CUSTOMER_B, // belongs to Company B
            'name'       => 'Homer Simpson',
        ]);

        $this->assertSame(422, $response->getStatusCode());
    }

    public function test_contact_linked_to_own_customer_is_accepted(): void
    {
        $response = $this->jsonRequest('POST', '/api/contacts', $this->tokenA, [
            'customerId' => self::CUSTOMER_A, // belongs to Company A — same as auth user
            'name'       => 'Homer Simpson',
        ]);

        $this->assertSame(201, $response->getStatusCode());
    }
}
