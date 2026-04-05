# API Design Rules

## General

- Use REST conventions
- Endpoints must be consistent:
  - /api/users
  - /api/customers
  - /api/contacts
- Use proper HTTP methods:
  - GET, POST, PUT, DELETE
- Use pagination for list endpoints:
  - page, limit
- Use filters via query params
- Never expose sensitive data (passwords, internal fields)

## HTTP Responses

- Return proper HTTP status codes:
  - 200 OK
  - 201 Created
  - 204 No Content (for delete when no body is returned)
  - 404 Not Found
  - 409 Conflict
  - 422 Unprocessable Entity

## API Documentation (MANDATORY)

- All API endpoints MUST be documented using OpenAPI (NelmioApiDocBundle)
- Documentation is not optional

Every endpoint must include:
- Summary/description
- Path parameters
- Query parameters (if any)
- Request body (if applicable)
- Response structure
- Status codes

## DTO Usage

- DTOs should be reused for API documentation when possible
- Do not duplicate schemas manually if DTOs already define them

## Authentication

- JWT authentication must be reflected in the documentation
- Protected endpoints must specify Bearer token requirement

## Consistency

- Documentation must be updated whenever an endpoint changes
- Undocumented endpoints are considered incomplete