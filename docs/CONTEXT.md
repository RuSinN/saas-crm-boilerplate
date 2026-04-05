# System Context (Snapshot)

## Overview
Multi-tenant CRM SaaS built with Symfony 7 (backend) and Vue 3 + Bootstrap (frontend).

## Core Architecture
- Hexagonal architecture
- API-first
- Domain layer is framework-independent
- Use cases handle business logic
- Infrastructure handles HTTP, DB, and security

## Multi-Tenant Model
- Entity: Company (tenant)
- All data scoped by `companyId`
- User, Customer, Contact belong to a Company
- Tenant isolation enforced at repository level:
  - All queries filtered by `company_id`

## Authentication & Security
- JWT authentication (Lexik)
- JWT payload includes:
  - `companyId`
  - `roles`
- Backend extracts `companyId` from authenticated user (never from request input)

## Authorization (Roles)
- ROLE_ADMIN:
  - Full access (create, update, delete)
- ROLE_USER:
  - Read-only (list, view)
- Enforcement:
  - Backend: controller-level checks
  - Frontend: UI hides write actions

## Modules Implemented
- Auth (JWT login)
- Users (CRUD + tenant isolation)
- Customers (CRUD + tenant isolation)
- Contacts (CRUD + tenant isolation + customer consistency)
- Company (tenant foundation)

## Frontend
- Vue 3 + Vite
- Pinia for state management
- Vue Router with auth guard
- Bootstrap for UI

## Frontend Features
- Auth store (token + roles)
- Role-based UI (write actions hidden for non-admins)
- Dashboard with real metrics:
  - total users
  - total customers
  - total contacts
  - recent customers/contacts

## Data Flow
JWT → User → companyId → UseCase → Repository → DB (filtered by companyId)

## Current State
- Multi-tenant fully working
- Role-based permissions implemented
- Dashboard functional with real data
- CRUD complete for main modules

## Next Focus Areas
- UX improvements (notifications, loading states)
- Hardening (validation, error handling)
- Tests (auth, tenant isolation, permissions)