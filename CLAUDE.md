# CLAUDE.md

## Project Overview
This project is a modern CRM SaaS built with Symfony 7, PHP 8.2+, PostgreSQL, and Vue 3.
The goal is to build a scalable, maintainable, and production-ready CRM.

---

## Core Principles
- Hexagonal Architecture
- API-first design
- Backend/frontend separation
- Domain must be framework-independent
- Clean, maintainable, scalable code

---

## Testing Rules

- Every new endpoint must include at least one functional test (happy path)
- Critical flows must include:
  - permission checks (ROLE_ADMIN / ROLE_USER)
  - tenant isolation checks (companyId scoping)
- Tests must use real HTTP calls (no mocks unless necessary)
- Tests must run against the test environment database
- Do not overengineer tests — focus on business-critical behavior

---

## Multi-Tenant Rules (High Priority)

- All data access MUST be scoped by `companyId`
- `companyId` must NEVER come from client input
- `companyId` must ALWAYS come from the authenticated user context
- Cross-tenant access must return 404 (not 403)
- Never expose data from another tenant under any circumstance

---

## Frontend Rules

- Components must be presentation-only (no API calls, no business logic)
- All API interaction must go through services
- Stores own all state and side effects
- Pages orchestrate stores and components
- UI must reflect backend permissions:
  - hide write actions for non-admin users
  - do not rely on frontend for security

---

## API Documentation (MANDATORY)

- All API endpoints MUST be documented using OpenAPI (NelmioApiDocBundle)
- Documentation is part of the implementation, not an optional step
- Every new or modified endpoint must update its documentation
- Undocumented endpoints are considered incomplete
- JWT authentication must be reflected in the documentation

---

## API Consistency Rules

- Do not accept `companyId` from client input
- Always derive `companyId` from authenticated user
- Keep request/response structures consistent across modules
- Never expose sensitive or internal fields (e.g. hashedPassword)

---

## Tech Stack

### Backend
- PHP 8.2+
- Symfony 7
- Doctrine ORM
- PostgreSQL
- JWT authentication
- Symfony Messenger
- Redis

### Frontend
- Vue 3 (Composition API)
- Vite
- Pinia
- Vue Router
- Bootstrap 

### Infrastructure
- Docker
- Nginx
- PHP-FPM
- PostgreSQL

---

## Architecture Rules (High Priority)

- Domain layer must not depend on Symfony or Doctrine
- Controllers must not contain business logic
- Use DTOs for input/output
- Repositories must be interfaces in Domain
- Infrastructure implements interfaces
- Never couple modules directly (use IDs or ports)
- Do not introduce cross-module dependencies in Domain layer
- Application layer may depend on other modules only via interfaces

---

## Modules (MVP)
- Auth
- Users
- Customers
- Contacts

---

## Coding Guidelines

- Prefer explicit use cases
- Avoid fat controllers
- Use Value Objects when meaningful
- Keep code readable and extendable
- Avoid duplication across layers (CLI, HTTP, services)

---

## Skills Integration (CRITICAL)

All rules defined in `/skills` MUST be followed.

- `skills/` defines strict development rules
- These rules override default behavior
- Do not ignore or bypass them

---

## Working Instructions

Before implementing anything:

1. Read `PLAN.md`
2. Read the task file
3. Read `/docs` for context
4. Follow `/skills` strictly

During implementation:

- Respect module boundaries
- Do not introduce unrelated changes
- Keep controllers thin
- Keep business logic in UseCases

After implementation:

- Update `DEV_LOG.md`
- Update `docs/CONTEXT.md` ONLY if system structure changed
- Ensure consistency with existing modules

---

## Important

This is not a prototype.

- Code must be scalable
- Code must be maintainable
- Code must follow architecture strictly

Shortcuts are not allowed unless explicitly requested.