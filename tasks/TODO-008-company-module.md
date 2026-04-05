# TASK

## ID
TODO-008

## Title
Introduce Company module as multi-tenant foundation

## Goal
Create the Company module as the foundation for future multi-tenant support.

## Requirements

### Domain
- Create Company domain model
- Fields:
  - id
  - name
  - createdAt
  - updatedAt
- Create CompanyRepositoryInterface
- Add domain exceptions where needed

### Application
- Create DTOs for:
  - create company
  - update company
  - get company
  - list companies
- Create use cases for:
  - create
  - list
  - get by id
  - update
  - delete

### Infrastructure
- Create Doctrine CompanyEntity
- Create DoctrineCompanyRepository
- Create controllers and routes for CRUD
- Add pagination for list endpoint
- Add filter by name

### Database
- Generate and apply migration for companies table

## API
Create endpoints:
- POST /api/companies
- GET /api/companies
- GET /api/companies/{id}
- PUT /api/companies/{id}
- DELETE /api/companies/{id}

## Constraints
- Keep architecture consistent with Users, Customers, and Contacts modules
- Do not yet modify User, Customer, or Contact to belong to Company
- Do not implement tenant isolation yet
- Keep this as a foundation step only

## Deliverables
- Company module created
- Migration applied
- CRUD working
- DEV_LOG updated

## Acceptance Criteria
- Company CRUD works
- Pagination and name filter work
- Swagger/OpenAPI documentation is included
- No existing module is broken