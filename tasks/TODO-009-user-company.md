# TASK

## ID
TODO-009

## Title
Attach Company to User

## Goal
Associate each User with a Company to establish tenant ownership.

## Requirements

### Domain
- Add companyId to User model
- Update constructor and getters
- Ensure User always has a companyId

### Infrastructure
- Update UserEntity:
  - Add company_id column
  - Map it properly (string/uuid)
- Update DoctrineUserRepository mapping

### Application
- Update DTOs to include companyId where needed
- Ensure CreateUserUseCase requires companyId
- Ensure UpdateUserUseCase does not break existing logic

### Auth
- Include companyId in JWT payload
- Ensure LoginUseCase returns it (if needed)

### Database
- Create migration:
  - Add company_id column to users table
  - Make it NOT NULL
  - Add foreign key to companies(id)

## Constraints
- Do not modify Customer or Contact yet
- Do not implement full tenant filtering yet
- Keep architecture intact
- Do not break login

## Deliverables
- User linked to Company
- Migration applied
- Login still working
- DEV_LOG updated

## Acceptance Criteria
- Users always have companyId
- Login returns valid token
- No existing functionality broken
- Swagger updated